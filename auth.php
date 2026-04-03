<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function ensure_session_started(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_secure' => isset($_SERVER['HTTPS']),
            'cookie_samesite' => 'Lax',
        ]);
    }
}

function current_user(): ?array
{
    ensure_session_started();

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, nombre, apellido, email, telefono, rol FROM usuarios WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => (int) $_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function require_auth(): array
{
    $user = current_user();
    if (!$user) {
        header('Location: login.php');
        exit;
    }

    return $user;
}

function require_admin(): array
{
    $user = require_auth();
    if (($user['rol'] ?? 'ALUMNO') !== 'ADMIN') {
        http_response_code(403);
        exit('No tenés permisos para acceder a esta sección.');
    }

    return $user;
}
