<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
ensure_session_started();
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
