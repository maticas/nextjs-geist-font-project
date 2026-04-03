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
    $nombre = trim((string) ($_POST['nombre'] ?? ''));
    $apellido = trim((string) ($_POST['apellido'] ?? ''));
    $email = filter_var((string) ($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $telefono = trim((string) ($_POST['telefono'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!$nombre || !$apellido || !$email || strlen($password) < 8) {
        $error = 'Completá todos los campos y usá una contraseña de al menos 8 caracteres.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = db()->prepare(
                'INSERT INTO usuarios (nombre, apellido, email, telefono, password_hash, rol) VALUES (:nombre, :apellido, :email, :telefono, :password_hash, "ALUMNO")'
            );
            $stmt->execute([
                'nombre' => $nombre,
                'apellido' => $apellido,
                'email' => $email,
                'telefono' => $telefono ?: null,
                'password_hash' => $hash,
            ]);
            $_SESSION['user_id'] = (int) db()->lastInsertId();
            session_regenerate_id(true);
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $e) {
            $error = 'El email ya está registrado.';
        }
    }
}
?>
<!doctype html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Registro</title><script src="https://cdn.tailwindcss.com"></script><script>tailwind.config={theme:{extend:{colors:{'pb-lime':'#D9FD11','pb-dark':'#121212'}}}}</script></head>
<body class="bg-pb-dark text-white min-h-screen grid place-content-center px-4"><form method="post" class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8 w-full max-w-md space-y-4"><h1 class="text-2xl font-black">Crear cuenta</h1><?php if($error):?><p class="text-red-400 text-sm"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></p><?php endif;?><input name="nombre" placeholder="Nombre" class="w-full bg-zinc-800 rounded-lg p-3" required><input name="apellido" placeholder="Apellido" class="w-full bg-zinc-800 rounded-lg p-3" required><input type="email" name="email" placeholder="Email" class="w-full bg-zinc-800 rounded-lg p-3" required><input name="telefono" placeholder="Teléfono" class="w-full bg-zinc-800 rounded-lg p-3"><input type="password" name="password" placeholder="Contraseña" class="w-full bg-zinc-800 rounded-lg p-3" required><button class="w-full bg-pb-lime text-black font-bold py-3 rounded-lg">Registrarme</button><p class="text-sm text-zinc-400">¿Ya tenés cuenta? <a href="login.php" class="text-pb-lime underline">Ingresar</a></p></form></body></html>
