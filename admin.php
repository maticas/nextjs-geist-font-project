<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
$admin = require_admin();

$pdo = db();
$total = $pdo->query("SELECT COALESCE(SUM(monto_pagado), 0) AS total FROM inscripciones WHERE estado_pago = 'APROBADO'")->fetch();
$listado = $pdo->query(
    'SELECT i.estado_pago, i.monto_pagado, i.created_at, u.nombre, u.apellido, u.email, u.telefono, c.titulo
     FROM inscripciones i
     INNER JOIN usuarios u ON u.id = i.usuario_id
     INNER JOIN cursos c ON c.id = i.curso_id
     ORDER BY i.created_at DESC'
)->fetchAll();
?>
<!doctype html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin</title><script src="https://cdn.tailwindcss.com"></script><script>tailwind.config={theme:{extend:{colors:{'pb-lime':'#D9FD11','pb-dark':'#121212'}}}}</script></head>
<body class="bg-pb-dark text-white min-h-screen"><div class="max-w-7xl mx-auto px-4 py-10"><div class="flex justify-between"><div><h1 class="text-3xl font-black">Admin · Instructor Pickleball</h1><p class="text-zinc-400">Sesión: <?=htmlspecialchars($admin['email'],ENT_QUOTES,'UTF-8')?></p></div><a href="dashboard.php" class="border border-zinc-700 px-4 py-2 rounded-lg">Volver</a></div>
<div class="mt-6 rounded-2xl p-6 bg-zinc-900 border border-zinc-800"><p class="text-zinc-400">Ingresos APROBADOS</p><p class="text-4xl font-black text-pb-lime mt-2">$<?=number_format((float)($total['total']??0),2,',','.')?></p></div>
<div class="mt-8 overflow-x-auto"><table class="w-full text-left border border-zinc-800"><thead class="bg-zinc-900"><tr><th class="p-3 border-b border-zinc-800">Alumno</th><th class="p-3 border-b border-zinc-800">Contacto</th><th class="p-3 border-b border-zinc-800">Curso</th><th class="p-3 border-b border-zinc-800">Estado</th><th class="p-3 border-b border-zinc-800">Monto</th></tr></thead><tbody><?php foreach($listado as $f):?><tr class="odd:bg-zinc-950 even:bg-zinc-900/50"><td class="p-3 border-b border-zinc-800"><?=htmlspecialchars($f['nombre'].' '.$f['apellido'],ENT_QUOTES,'UTF-8')?></td><td class="p-3 border-b border-zinc-800"><div><?=htmlspecialchars($f['email'],ENT_QUOTES,'UTF-8')?></div><div class="text-zinc-400 text-sm"><?=htmlspecialchars((string)$f['telefono'],ENT_QUOTES,'UTF-8')?></div></td><td class="p-3 border-b border-zinc-800"><?=htmlspecialchars($f['titulo'],ENT_QUOTES,'UTF-8')?></td><td class="p-3 border-b border-zinc-800"><?=htmlspecialchars($f['estado_pago'],ENT_QUOTES,'UTF-8')?></td><td class="p-3 border-b border-zinc-800">$<?=number_format((float)($f['monto_pagado']??0),2,',','.')?></td></tr><?php endforeach;?></tbody></table></div></div></body></html>
