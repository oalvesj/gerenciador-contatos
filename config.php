<?php 

// Inicia a sessão
session_start();

// Chave usada opara criptografar telefone e e-mail (em projeto real: fora do código)
define("APP_KEY", "cm_chave_secreta_troque_isto_2026");

// Conexão SQLite (o arquivo é criado sozinho na primeira vez)
$pdo = new PDO("sqlite:" . __DIR__ . "/database.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$pdo->exec("
    CREATE TABLE IF NOT EXISTS usuarios (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nome        TEXT NOT NULL,
    email       TEXT NOT NULL UNIQUE,
    senha       TEXT NOT NULL
    );
");

$pdo->exec(" 
    CREATE TABLE IF NOT EXISTS contatos (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        usuario_id INTEGER NOT NULL,
        nome       TEXT NOT NULL,
        telefone   TEXT NOT NULL,
        email      TEXT NOT NULL,
        foto       TEXT,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
    );
");