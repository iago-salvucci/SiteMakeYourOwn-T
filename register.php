<?php include 'header.php'; ?>
<section id="register" class="apresentacao_conteudo home_section">
<div class="card-container">
<div class="card">
<div class="card-body">
<h5 class="card-title">Registrar-se</h5>
<form action="inserir.php" method="post">
    <div class="form-group">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" placeholder="Nome" required>
    </div>
    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Email" required>
    </div>
    <div class="form-group">
        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" placeholder="Senha" required>
    </div>
    <button type="submit">Registrar</button>
</form>
    <p class="card-text">Já possui uma conta ? </p>
    <a href="index.php">Login</a>
</div>
</div>
</div>
</section>
<?php include 'footer.php'; ?>