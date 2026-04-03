<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

ensure_session_started();
if (current_user()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;
$emailInput = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = trim((string) ($_POST['email'] ?? ''));
    $email = filter_var($emailInput, FILTER_VALIDATE_EMAIL);
    $password = (string) ($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Ingresá email y contraseña válidos.';
    } else {
        try {
            $stmt = db()->prepare('SELECT id, password_hash FROM usuarios WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user && !empty($user['password_hash']) && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = (int) $user['id'];
                session_regenerate_id(true);
                $next = isset($_GET['next']) ? (string) $_GET['next'] : 'dashboard.php';
                if ($next === '' || str_contains($next, 'http://') || str_contains($next, 'https://')) {
                    $next = 'dashboard.php';
                }
                header('Location: ' . $next);
                exit;
            }

            $error = 'Credenciales inválidas. Revisá email/contraseña.';
        } catch (Throwable $e) {
            error_log('Login error: ' . $e->getMessage());
            $error = 'No se pudo iniciar sesión por un error del servidor.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{colors:{'pb-lime':'#D9FD11','pb-dark':'#121212'}}}}</script>
</head>
<body class="bg-pb-dark text-white min-h-screen grid place-content-center px-4">
<form method="post" class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8 w-full max-w-md space-y-4">
    <h1 class="text-2xl font-black">Ingresar</h1>

    <?php if ($error): ?>
        <p class="text-red-400 text-sm bg-red-500/10 border border-red-500/30 rounded-lg p-2">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <input type="email" name="email" value="<?= htmlspecialchars($emailInput, ENT_QUOTES, 'UTF-8') ?>" placeholder="Email" class="w-full bg-zinc-800 rounded-lg p-3" required>
    <input type="password" name="password" placeholder="Contraseña" class="w-full bg-zinc-800 rounded-lg p-3" required>
    <button class="w-full bg-pb-lime text-black font-bold py-3 rounded-lg" type="submit">Entrar</button>
    <p class="text-sm text-zinc-400">¿No tenés cuenta? <a href="register.php" class="text-pb-lime underline">Registrate</a></p>
</form>
</body>
</html>
