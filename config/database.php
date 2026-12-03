<?php

function carregarEnv(string $caminho): void
{
    if (!is_file($caminho)) {
        return;
    }
    foreach (file($caminho, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
        if (!str_contains($linha, '=')) {
            continue;
        }
        [$chave, $valor] = explode('=', $linha, 2);
        $_ENV[trim($chave)] = trim($valor);
    }
}

function conectar(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    carregarEnv(__DIR__ . '/../.env');
    $driver = $_ENV['DB_DRIVER'] ?? 'pgsql';
    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $nome = $_ENV['DB_NAME'] ?? 'postgres';
    if ($driver === 'mysql') {
        $porta = $_ENV['DB_PORT'] ?? '3306';
        $dsn = "mysql:host=$host;port=$porta;dbname=$nome;charset=utf8mb4";
    } else {
        $porta = $_ENV['DB_PORT'] ?? '5432';
        $dsn = "pgsql:host=$host;port=$porta;dbname=$nome;sslmode=require";
    }
    $pdo = new PDO($dsn, $_ENV['DB_USER'] ?? '', $_ENV['DB_PASS'] ?? '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
