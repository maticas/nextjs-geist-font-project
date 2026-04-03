<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
$user = require_auth();

$error = null;
$checkoutUrl = null;

try {
    $pdo = db();
    $cursoId = filter_input(INPUT_GET, 'curso_id', FILTER_VALIDATE_INT) ?: 1;

    $stmtCurso = $pdo->prepare('SELECT id, titulo, precio FROM cursos WHERE id = :id AND activo = 1 LIMIT 1');
    $stmtCurso->execute(['id' => $cursoId]);
    $curso = $stmtCurso->fetch();
    if (!$curso) {
        throw new RuntimeException('Curso no disponible.');
    }

    $stmtInscripcion = $pdo->prepare(
        'INSERT INTO inscripciones (usuario_id, curso_id, estado_pago) VALUES (:usuario_id, :curso_id, "PENDIENTE")
         ON DUPLICATE KEY UPDATE estado_pago = "PENDIENTE", updated_at = NOW()'
    );
    $stmtInscripcion->execute(['usuario_id' => $user['id'], 'curso_id' => $curso['id']]);

    $stmtGetInscripcion = $pdo->prepare('SELECT id FROM inscripciones WHERE usuario_id = :usuario_id AND curso_id = :curso_id LIMIT 1');
    $stmtGetInscripcion->execute(['usuario_id' => $user['id'], 'curso_id' => $curso['id']]);
    $inscripcion = $stmtGetInscripcion->fetch();
    if (!$inscripcion) {
        throw new RuntimeException('No se pudo generar la inscripción.');
    }

    require_once __DIR__ . '/vendor/autoload.php';

    MercadoPago\MercadoPagoConfig::setAccessToken(getenv('MP_ACCESS_TOKEN') ?: MP_ACCESS_TOKEN);
    $client = new MercadoPago\Client\Preference\PreferenceClient();

    $preference = $client->create([
        'items' => [[
            'id' => 'curso-' . $curso['id'],
            'title' => $curso['titulo'],
            'quantity' => 1,
            'currency_id' => 'ARS',
            'unit_price' => (float) $curso['precio'],
        ]],
        'payer' => ['email' => $user['email']],
        'external_reference' => (string) $inscripcion['id'],
        'back_urls' => [
            'success' => SITE_URL . '/dashboard.php',
            'failure' => SITE_URL . '/checkout.php?curso_id=' . $curso['id'] . '&status=failure',
            'pending' => SITE_URL . '/dashboard.php',
        ],
        'notification_url' => SITE_URL . '/webhook_mp.php',
        'auto_return' => 'approved',
    ]);

    $stmtSavePref = $pdo->prepare('UPDATE inscripciones SET mp_preference_id = :pref WHERE id = :id');
    $stmtSavePref->execute(['pref' => $preference->id, 'id' => $inscripcion['id']]);

    $checkoutUrl = $preference->init_point;
} catch (Throwable $e) {
    error_log('Checkout error: ' . $e->getMessage());
    $error = 'No pudimos iniciar el checkout. Verificá credenciales de MP y reintentá.';
}
?>
<!doctype html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Checkout</title><script src="https://cdn.tailwindcss.com"></script><script>tailwind.config={theme:{extend:{colors:{'pb-lime':'#D9FD11','pb-dark':'#121212'}}}}</script></head>
<body class="bg-pb-dark text-white min-h-screen grid place-content-center px-4"><div class="max-w-xl w-full bg-zinc-900 border border-zinc-800 rounded-2xl p-8"><h1 class="text-2xl font-black">Checkout Mercado Pago</h1><?php if($error):?><p class="mt-4 text-red-400"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></p><?php else:?><p class="mt-4 text-zinc-300">Continuá al checkout seguro de Mercado Pago.</p><a href="<?=htmlspecialchars((string)$checkoutUrl,ENT_QUOTES,'UTF-8')?>" class="mt-6 inline-block bg-pb-lime text-black font-bold px-6 py-3 rounded-xl">Pagar ahora</a><?php endif;?><div class="mt-6"><a href="dashboard.php" class="text-zinc-400 underline">Volver al panel</a></div></div></body></html>
