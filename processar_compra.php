<?php
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: index.php?mensagem=cadastro_compra');
    exit;
}
if ($_SESSION['id'] == 1) {
    header('Location: index.php?mensagem=administrador_compra');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produto_id'])) {
    $produto_id = $_POST['produto_id'];
    include 'conexao.php';

    $sql = "SELECT * FROM produtos WHERE id = :produto_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':produto_id', $produto_id, PDO::PARAM_INT);
    $stmt->execute();
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($produto) {
        $_SESSION['produto_nome'] = $produto['nome'];
        header('Location: popup_compra.php');
        exit;
    } else {
        echo "Produto não encontrado.";
    }
}