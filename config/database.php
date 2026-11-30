<?php
// Conexão PDO com SQLite. O banco é criado automaticamente na primeira execução.
$dbDir = __DIR__ . '/../data';
if (!is_dir($dbDir)) { mkdir($dbDir, 0775, true); }
$dbFile = $dbDir . '/ph_livraria.sqlite';
try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec("CREATE TABLE IF NOT EXISTS livros (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT NOT NULL,
        autor TEXT NOT NULL,
        categoria TEXT NOT NULL,
        isbn TEXT,
        quantidade INTEGER NOT NULL DEFAULT 0 CHECK(quantidade >= 0),
        preco REAL NOT NULL DEFAULT 0 CHECK(preco >= 0),
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    http_response_code(500);
    die('Erro ao conectar ao banco de dados. Verifique se o PHP possui PDO SQLite habilitado.');
}
