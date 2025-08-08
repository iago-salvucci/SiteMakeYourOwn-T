<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=projeto', 'root', '');
    echo 'Conexão bem-sucedida!';
} catch (PDOException $e) {
    die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
}
?>