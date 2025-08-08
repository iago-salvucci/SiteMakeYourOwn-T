<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario_id'])) {
    $usuario_id = $_POST['usuario_id'];

    $pdo->exec("DELETE FROM historico_compras WHERE usuario_id = $usuario_id");
    $pdo->exec("DELETE FROM carrinho WHERE usuario_id = $usuario_id");

    $sql = "DELETE FROM usuario WHERE id = :usuario_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        header('Location: minhaconta.php');
        exit;
    } else {
        echo "Erro ao excluir o usuário.";
    }
}
