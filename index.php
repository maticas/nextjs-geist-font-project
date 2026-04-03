<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
$user = current_user();
$cursos = db()->query('SELECT id, titulo, descripcion, modalidad, duracion, precio, imagen_url FROM cursos WHERE activo = 1 ORDER BY precio ASC')->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Instructor Pickleball Argentina</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{colors:{'pb-lime':'#D9FD11','pb-dark':'#121212'}}}}</script>
</head>
<body class="bg-pb-dark text-white">
<header class="border-b border-zinc-800 sticky top-0 bg-pb-dark/90 backdrop-blur z-10"><div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center"><h1 class="font-black text-xl">Instructor Pickleball</h1><nav class="flex gap-3"><?php if($user): ?><a href="dashboard.php" class="text-sm border border-zinc-700 px-3 py-2 rounded-lg">Mi panel</a><a href="logout.php" class="text-sm bg-pb-lime text-black font-bold px-3 py-2 rounded-lg">Salir</a><?php else: ?><a href="login.php" class="text-sm border border-zinc-700 px-3 py-2 rounded-lg">Ingresar</a><a href="register.php" class="text-sm bg-pb-lime text-black font-bold px-3 py-2 rounded-lg">Crear cuenta</a><?php endif; ?></nav></div></header>

<section class="max-w-7xl mx-auto px-4 py-14 grid md:grid-cols-2 gap-8 items-center">
<div><p class="uppercase text-pb-lime font-bold tracking-[0.3em] text-xs">Aval oficial APL</p><h2 class="text-4xl md:text-5xl font-black mt-3">Formate como instructor profesional de Pickleball en Argentina.</h2><p class="text-zinc-300 mt-5">Programa híbrido con teoría online en vivo, prácticas presenciales en Sportium CABA, mentorías y seguimiento individual.</p><div class="mt-7 flex gap-3"><a href="#cursos" class="bg-pb-lime text-black font-bold px-6 py-3 rounded-xl">Ver cursos</a><a href="#staff" class="border border-zinc-700 px-6 py-3 rounded-xl">Conocer staff</a></div></div>
<div class="rounded-2xl overflow-hidden border border-zinc-800"><img src="https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=1600&q=80" class="w-full h-80 object-cover" alt="Entrenamiento pickleball"></div>
</section>

<section class="max-w-7xl mx-auto px-4 py-10"><h3 class="text-2xl font-bold">Sponsors y aliados</h3><div class="mt-4 grid md:grid-cols-3 gap-4"><div class="border border-zinc-800 rounded-xl p-5">Asociación Pickleball Litoral (APL)</div><div class="border border-zinc-800 rounded-xl p-5">Gearbox</div><div class="border border-zinc-800 rounded-xl p-5">Sonder</div></div></section>

<section id="cursos" class="max-w-7xl mx-auto px-4 py-10"><h3 class="text-3xl font-black">Oferta académica 2026</h3><p class="text-zinc-400 mt-2">Elegí el programa ideal para tu nivel y objetivos profesionales.</p><div class="mt-6 grid md:grid-cols-3 gap-5"><?php foreach($cursos as $curso): ?><article class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden flex flex-col"><img src="<?=htmlspecialchars((string)$curso['imagen_url'],ENT_QUOTES,'UTF-8')?>" alt="<?=htmlspecialchars($curso['titulo'],ENT_QUOTES,'UTF-8')?>" class="h-44 w-full object-cover"><div class="p-5 flex-1"><h4 class="font-bold text-xl"><?=htmlspecialchars($curso['titulo'],ENT_QUOTES,'UTF-8')?></h4><p class="text-zinc-300 mt-2 text-sm"><?=htmlspecialchars($curso['descripcion'],ENT_QUOTES,'UTF-8')?></p><p class="text-zinc-400 mt-3 text-sm">Modalidad: <?=htmlspecialchars($curso['modalidad'],ENT_QUOTES,'UTF-8')?> · Duración: <?=htmlspecialchars($curso['duracion'],ENT_QUOTES,'UTF-8')?></p><p class="text-pb-lime font-black text-2xl mt-3">$<?=number_format((float)$curso['precio'],2,',','.')?></p></div><div class="p-5 pt-0"><a class="block text-center bg-pb-lime text-black font-bold px-4 py-3 rounded-lg" href="checkout.php?curso_id=<?= (int)$curso['id'] ?>">Inscribirme</a></div></article><?php endforeach; ?></div></section>

<section id="staff" class="max-w-7xl mx-auto px-4 py-10"><h3 class="text-2xl font-bold">Staff de profesores</h3><div class="mt-4 grid md:grid-cols-3 gap-4"><div class="rounded-xl bg-zinc-900 border border-zinc-800 p-5"><p class="font-semibold">Camila Ríos</p><p class="text-zinc-400 text-sm">Metodología y diseño de clase.</p></div><div class="rounded-xl bg-zinc-900 border border-zinc-800 p-5"><p class="font-semibold">Nicolás Salvatierra</p><p class="text-zinc-400 text-sm">Biomecánica y corrección técnica.</p></div><div class="rounded-xl bg-zinc-900 border border-zinc-800 p-5"><p class="font-semibold">Julieta Mena</p><p class="text-zinc-400 text-sm">Estrategia y evaluación del jugador.</p></div></div></section>
<footer class="max-w-7xl mx-auto px-4 py-10 text-zinc-500 text-sm">© <?=date('Y')?> Instructor Pickleball Argentina</footer>
</body></html>
