<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=projeto;port=3307', 'root', '',);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
}
?>