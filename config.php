<?php
// config.php — configurações do banco de dados

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Se o seu MySQL tiver senha (como no MAMP), coloque aqui
define('DB_NAME', 'agenda');

try {
    
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    
   
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

} catch (PDOException $e) {
 
    die('Erro de conexão: ' . $e->getMessage());
}

/* ===================================================================================
TAREFA 11
Qual a diferença entre PDO::ERRMODE_EXCEPTION e PDO::ERRMODE_SILENT?

1. PDO::ERRMODE_SILENT (Modo Silencioso): 
   É o modo padrão do PDO. Se acontecer algum erro (ex: você errar o nome de uma tabela), 
   o PHP simplesmente fica em silêncio. Ele não mostra erro na tela e continua executando 
   o código como se nada tivesse acontecido. Isso dificulta muito descobrir onde o código quebrou.

2. PDO::ERRMODE_EXCEPTION (Modo de Exceção): 
   Se acontecer qualquer erro no banco, o PDO "grita" imediatamente, lançando um erro fatal 
   (uma exceção). Isso interrompe o código e nos obriga a tratar o erro (que é o que fazemos 
   dentro do "catch"). É a melhor prática porque deixa o sistema muito mais seguro e fácil de debugar.
===================================================================================
*/