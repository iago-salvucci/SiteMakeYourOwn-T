<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: index.php?mensagem=cadastro_compra');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produto_nome'], $_POST['descricao'])) {
    include 'conexao.php';

    $usuario_id = $_SESSION['id'];
    $produto_nome = $_POST['produto_nome'];
    $descricao = $_POST['descricao'];

    $sql = "INSERT INTO carrinho (usuario_id, produto_id, descricao) 
            VALUES (:usuario_id, (SELECT id FROM produtos WHERE nome = :produto_nome), :descricao)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario_id', $usuario_id);
    $stmt->bindParam(':produto_nome', $produto_nome);
    $stmt->bindParam(':descricao', $descricao);

    if ($stmt->execute()) {
        header('Location: carrinho.php');
        exit;
    } else {
        echo "Erro ao adicionar ao carrinho.";
    }
}
?>
