<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

try {
    $payload = json_decode(file_get_contents('php://input') ?: '{}', true, 512, JSON_THROW_ON_ERROR);

    $topic = $_GET['topic'] ?? ($payload['type'] ?? null);
    $paymentId = $_GET['id'] ?? ($payload['data']['id'] ?? null);

    if ($topic !== 'payment' && $topic !== 'payment.created') {
        echo json_encode(['ok' => true, 'ignored' => 'topic_not_supported']);
        exit;
    }

    if (!$paymentId) {
        throw new InvalidArgumentException('payment_id_missing');
    }

    $ch = curl_init('https://api.mercadopago.com/v1/payments/' . urlencode((string) $paymentId));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . (getenv('MP_ACCESS_TOKEN') ?: MP_ACCESS_TOKEN),
            'Content-Type: application/json',
        ],
        CURLOPT_TIMEOUT => 20,
    ]);

    $response = curl_exec($ch);
    if ($response === false) {
        throw new RuntimeException('curl_error: ' . curl_error($ch));
    }

    $statusCode = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($statusCode >= 400) {
        throw new RuntimeException('MP API status: ' . $statusCode);
    }

    $payment = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
    $status = $payment['status'] ?? null;
    $externalReference = $payment['external_reference'] ?? null;
    $transactionAmount = $payment['transaction_amount'] ?? null;

    if (!$externalReference) {
        throw new RuntimeException('external_reference_missing');
    }

    $estado = match ($status) {
        'approved' => 'APROBADO',
        'rejected', 'cancelled' => 'RECHAZADO',
        default => 'PENDIENTE',
    };

    $pdo = db();
    $stmt = $pdo->prepare(
        'UPDATE inscripciones
         SET estado_pago = :estado,
             mp_payment_id = :mp_payment_id,
             monto_pagado = :monto_pagado,
             updated_at = NOW()
         WHERE id = :id'
    );
    $stmt->execute([
        'estado' => $estado,
        'mp_payment_id' => (int) $paymentId,
        'monto_pagado' => $transactionAmount,
        'id' => (int) $externalReference,
    ]);

    echo json_encode(['ok' => true, 'estado' => $estado]);
} catch (Throwable $e) {
    error_log('Webhook error: ' . $e->getMessage());
    http_response_code(400);
    echo json_encode(['ok' => false]);
}
