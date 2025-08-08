<?php include 'header.php'; ?>
<?php
session_start();

if (!isset($_SESSION['id']) || !isset($_SESSION['produto_nome'])) {
    header('Location: index.php?mensagem=cadastro_compra');
    exit;
}

$produto_nome = $_SESSION['produto_nome'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Descrição do Produto</title>
</head>
<body>
<div class ="apresentacao_conteudo home_section">
    <h2>Adicionar ao Carrinho: <?php echo htmlspecialchars($produto_nome); ?></h2>
    <form action="adicionar_carrinho.php" method="post">
        <label class = "paragrafo"for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao" required></textarea>
        <input type="hidden" name="produto_nome" value="<?php echo htmlspecialchars($produto_nome); ?>"><br>
        <button type="submit">Adicionar ao Carrinho</button>
    </form>
</div>
</body>
</html>
<?php include 'footer.php'; ?>