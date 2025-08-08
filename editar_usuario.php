<?php

include 'conexao.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario_id'])) {
    $usuario_id = $_POST['usuario_id'];
    $sql = "SELECT nome, email FROM usuario WHERE id = :usuario_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$usuario) {
    echo "Usuário não encontrado.";
    exit;
}
?>

<div class ="apresentacao_conteudo home_section">
<form action="atualizar_usuario.php" method="post">
    <h2>Atualizar Usuário <h2>
    <input type="hidden" name="usuario_id" value="<?php echo htmlspecialchars($usuario_id); ?>">
    <label for="nome">Nome:</label>
    <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
    <br>
    <label for="email">Email:</label>
    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
    <br>
    <button type="submit">Atualizar</button>
</form>
</div>
<?php include 'footer.php' ?>