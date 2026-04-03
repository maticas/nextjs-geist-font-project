<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

ensure_session_started();
if (current_user()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var((string) ($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = (string) ($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Ingresá email y contraseña.';
    } else {
        $stmt = db()->prepare('SELECT id, password_hash FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && $user['password_hash'] && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = (int) $user['id'];
            session_regenerate_id(true);
            header('Location: dashboard.php');
            exit;
        }

        $error = 'Credenciales inválidas.';
    }
}
?>
<!doctype html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login</title><script src="https://cdn.tailwindcss.com"></script><script>tailwind.config={theme:{extend:{colors:{'pb-lime':'#D9FD11','pb-dark':'#121212'}}}}</script></head>
<body class="bg-pb-dark text-white min-h-screen grid place-content-center px-4"><form method="post" class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8 w-full max-w-md space-y-4"><h1 class="text-2xl font-black">Ingresar</h1><?php if($error):?><p class="text-red-400 text-sm"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></p><?php endif;?><input type="email" name="email" placeholder="Email" class="w-full bg-zinc-800 rounded-lg p-3" required><input type="password" name="password" placeholder="Contraseña" class="w-full bg-zinc-800 rounded-lg p-3" required><button class="w-full bg-pb-lime text-black font-bold py-3 rounded-lg">Entrar</button><p class="text-sm text-zinc-400">¿No tenés cuenta? <a href="register.php" class="text-pb-lime underline">Registrate</a></p></form></body></html>
