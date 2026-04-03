<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
$user = require_auth();

$stmt = db()->prepare(
    'SELECT i.id, i.estado_pago, c.titulo, c.zoom_url, c.sede_practica, c.mapa_url
     FROM inscripciones i
     INNER JOIN cursos c ON c.id = i.curso_id
     WHERE i.usuario_id = :uid
     ORDER BY i.created_at DESC'
);
$stmt->execute(['uid' => $user['id']]);
$inscripciones = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Dashboard</title><script src="https://cdn.tailwindcss.com"></script><script>tailwind.config={theme:{extend:{colors:{'pb-lime':'#D9FD11','pb-dark':'#121212'}}}}</script></head>
<body class="bg-pb-dark text-white min-h-screen"><div class="max-w-6xl mx-auto px-4 py-10"><div class="flex justify-between items-center"><div><h1 class="text-3xl font-black">Hola, <?=htmlspecialchars($user['nombre'].' '.$user['apellido'],ENT_QUOTES,'UTF-8')?></h1><p class="text-zinc-400"><?=htmlspecialchars($user['email'],ENT_QUOTES,'UTF-8')?></p></div><div class="flex gap-2"><a href="index.php" class="border border-zinc-700 px-4 py-2 rounded-lg">Inicio</a><?php if(($user['rol']??'ALUMNO')==='ADMIN'):?><a href="admin.php" class="border border-zinc-700 px-4 py-2 rounded-lg">Admin</a><?php endif;?><a href="logout.php" class="bg-pb-lime text-black font-bold px-4 py-2 rounded-lg">Salir</a></div></div>
<h2 class="text-xl font-bold mt-8">Tus inscripciones</h2>
<div class="mt-4 grid gap-4"><?php if(!$inscripciones):?><div class="border border-zinc-800 rounded-xl p-5 bg-zinc-900"><p>Aún no tenés cursos. <a class="text-pb-lime underline" href="index.php#cursos">Ver oferta</a></p></div><?php endif; ?><?php foreach($inscripciones as $r):?><article class="border border-zinc-800 rounded-xl p-5 bg-zinc-900"><h3 class="font-bold text-lg"><?=htmlspecialchars($r['titulo'],ENT_QUOTES,'UTF-8')?></h3><p class="text-sm mt-1">Estado del pago: <span class="font-bold <?= $r['estado_pago']==='APROBADO'?'text-emerald-300':($r['estado_pago']==='RECHAZADO'?'text-red-300':'text-amber-300') ?>"><?=htmlspecialchars($r['estado_pago'],ENT_QUOTES,'UTF-8')?></span></p><?php if($r['estado_pago']==='APROBADO'):?><div class="mt-3 text-sm space-y-1"><p>Zoom teoría: <a class="text-pb-lime underline" target="_blank" rel="noopener" href="<?=htmlspecialchars((string)$r['zoom_url'],ENT_QUOTES,'UTF-8')?>">Ingresar</a></p><p>Sede práctica: <?=htmlspecialchars((string)$r['sede_practica'],ENT_QUOTES,'UTF-8')?></p><p>Mapa: <a class="text-pb-lime underline" target="_blank" rel="noopener" href="<?=htmlspecialchars((string)$r['mapa_url'],ENT_QUOTES,'UTF-8')?>">Ver ubicación</a></p></div><?php elseif($r['estado_pago']==='PENDIENTE'):?><p class="text-zinc-300 text-sm mt-3">Pago en proceso, te avisaremos cuando se acredite.</p><?php else:?><p class="text-zinc-300 text-sm mt-3">Pago rechazado. Podés reintentar en checkout.</p><?php endif;?></article><?php endforeach;?></div></div></body></html>
