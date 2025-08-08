<?php 
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: index.php?mensagem=nao_logado');
    exit;
}

include 'header.php'; 
include 'conexao.php';
$sql = "SELECT * FROM usuario WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $_SESSION['id']);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

$id_perfil = $usuario['id_perfil'];
$is_admin = ($id_perfil == 1);

$sql = "SELECT produto_nome, descricao, data_compra 
        FROM historico_compras 
        WHERE usuario_id = :usuario_id 
        ORDER BY data_compra DESC";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':usuario_id', $_SESSION['id']);
$stmt->execute();
$compras = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'topbar.php' ?>

<section id="minha_conta">
<div class ="apresentacao_conteudo home_section">
 <?php if ($is_admin): 
    $sql = "SELECT u.id, u.nome, u.email, h.produto_nome, h.descricao, h.data_compra 
            FROM usuario u
            LEFT JOIN historico_compras h ON u.id = h.usuario_id
            ORDER BY u.id, h.data_compra";
    $stmt = $pdo->query($sql);
    $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <h3>Informações de Clientes</h3>
    <?php if (empty($dados)): ?>
        <p>Nenhum dado encontrado.</p>
    <?php else: ?>
        
        <table border="1">
            <tr>
                <th>ID Usuário</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Produto</th>
                <th>Descrição</th>
                <th>Data da Compra</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($dados as $dado): ?>
                <tr>
                    <td><?php echo htmlspecialchars($dado['id']); ?></td>
                    <td><?php echo htmlspecialchars($dado['nome']); ?></td>
                    <td><?php echo htmlspecialchars($dado['email']); ?></td>
                    <td><?php echo htmlspecialchars($dado['produto_nome'] ?? '---'); ?></td>
                    <td><?php echo htmlspecialchars($dado['descricao'] ?? '---'); ?></td>
                    <td><?php echo htmlspecialchars($dado['data_compra'] ?? '---'); ?></td>
                    <td>
                        <form style="display:inline;" action="editar_usuario.php" method="post">
                            <input type="hidden" name="usuario_id" value="<?php echo $dado['id']; ?>">
                            <button type="submit">Editar</button>
                        </form>
                        <form style="display:inline;" action="excluir_usuario.php" method="post">
                            <input type="hidden" name="usuario_id" value="<?php echo $dado['id']; ?>">
                            <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este usuário?');">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <a style="background-color: #000000 ; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;" href="relatorio_compras.php" target="_blank">Gerar Relatório de Compras</a>
    <?php endif; ?>

<?php else: ?>
    <h2>Minha Conta</h2>
    <h3>Histórico de Compras</h3>
    <?php
    $sql = "SELECT produto_nome, descricao, data_compra 
            FROM historico_compras 
            WHERE usuario_id = :usuario_id 
            ORDER BY data_compra DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario_id', $_SESSION['id']);
    $stmt->execute();
    $compras = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <?php if (empty($compras)): ?>
        <p>Sem compras realizadas.</p>
    <?php else: ?>
        <?php foreach ($compras as $compra): ?>
            <p><b>Produto:</b> <?php echo htmlspecialchars($compra['produto_nome']); ?></p>
            <p><b>Descrição:</b> <?php echo htmlspecialchars($compra['descricao']); ?></p>
            <p><b>Data:</b> <?php echo htmlspecialchars($compra['data_compra']); ?></p>
        <?php endforeach; ?>
    <?php endif; ?>
<?php endif; ?>

    <form action="sair.php" method="post" style="margin-top: 20px;">
        <button type="submit" style="background-color: #ff4d4d; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Sair</button>
    </form>
</section>
</div>
<?php include 'footer.php'; ?>
