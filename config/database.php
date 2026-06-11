<?php
// config/database.php — Conexão PDO isolada

try {
    return new PDO(
        'mysql:host=localhost;dbname=agenda;charset=utf8mb4',
        'root',
        '', // Caso seu MySQL possua senha, adicione-a aqui
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Erro crítico ao conectar ao banco de dados: " . $e->getMessage());
}