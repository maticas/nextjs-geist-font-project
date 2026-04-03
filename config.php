<?php
declare(strict_types=1);

const SITE_URL = 'https://www.instructorpickleball.com/argentina';
const MP_ACCESS_TOKEN = '';
const MP_PUBLIC_KEY = '';

const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'instructor_pickleball';
const DB_USER = 'root';
const DB_PASS = '';

function env_or_default(string $envKey, string $default): string
{
    $value = getenv($envKey);
    return ($value === false || $value === '') ? $default : $value;
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        env_or_default('DB_HOST', DB_HOST),
        env_or_default('DB_PORT', DB_PORT),
        env_or_default('DB_NAME', DB_NAME)
    );

    try {
        $pdo = new PDO($dsn, env_or_default('DB_USER', DB_USER), env_or_default('DB_PASS', DB_PASS), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        error_log('DB Connection error: ' . $e->getMessage());
        http_response_code(500);
        exit('No se pudo establecer conexión con la base de datos.');
    }

    return $pdo;
}
