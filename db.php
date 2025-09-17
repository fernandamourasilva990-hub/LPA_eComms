<?php
// db.php - conexão PDO para MySQL/MariaDB com XAMPP

$host = 'localhost';
$dbname = 'LPA_eComms';  // seu banco de dados
$user = 'root';          // padrão do XAMPP
$pass = '';              // padrão do XAMPP é senha vazia

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // ativa erros como exceções
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // fetch como array associativo
    PDO::ATTR_EMULATE_PREPARES => false, // usa prepared statements reais
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, $options);
} catch (PDOException $e) {
    // Se não conseguir conectar, termina o script e mostra mensagem
    exit('Erro ao conectar ao banco de dados: ' . $e->getMessage());
}
