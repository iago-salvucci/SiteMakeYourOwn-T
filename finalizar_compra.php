<?php
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: index.php?mensagem=cadastro_compra');
    exit;
}

include 'conexao.php';
$usuario_id = $_SESSION['id'];

$sql = "INSERT INTO historico_compras (usuario_id, produto_nome, descricao)
        SELECT usuario_id, (SELECT nome FROM produtos WHERE id = c.produto_id), descricao 
        FROM carrinho c WHERE c.usuario_id = :usuario_id";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':usuario_id', $usuario_id);

if ($stmt->execute()) {
    $pdo->exec("DELETE FROM carrinho WHERE usuario_id = $usuario_id");
    header('Location: minhaconta.php');
    exit;
} else {
    echo "Erro ao finalizar a compra.";
}
