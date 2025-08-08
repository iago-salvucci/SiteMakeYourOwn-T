<?php include 'header.php'; ?>
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: index.php?mensagem=cadastro_compra');
    exit;
}

include 'conexao.php';
$usuario_id = $_SESSION['id'];

$sql = "SELECT p.nome, c.descricao 
        FROM carrinho c 
        JOIN produtos p ON c.produto_id = p.id 
        WHERE c.usuario_id = :usuario_id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':usuario_id', $usuario_id);
$stmt->execute();
$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<section id="carrinho">
<div class ="apresentacao_conteudo home_section">
<h2>Carrinho</h2>
<?php if (empty($itens)): ?>
    <p>Carrinho vazio.</p>
<?php else: ?>
    <?php foreach ($itens as $item): ?>
        <p><b>Produto:</b> <?php echo htmlspecialchars($item['nome']); ?></p>
        <p><b>Descrição:</b> <?php echo htmlspecialchars($item['descricao']); ?></p>
    <?php endforeach; ?>
    <form action="finalizar_compra.php" method="post">
        <button type="submit">Finalizar Compra</button>
    </form>
    </div>
    </section>  
<?php endif; ?>
<?php include 'footer.php'; ?>
