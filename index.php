<?php include 'header.php'; include 'mensagens.php';?>

<section id="index" class="apresentacao_conteudo home_section">
<div class="card-container">
	  <div class="card">
            <div class="card-body">
                <h5 class="card-title">Login</h5>
                <?php exibirMensagem(); ?>
                <form action="login.php" method="get">
                    <div class="form-group">
                        <label for="email">E-mail:</label>
                        <input type="email" id="email" name="email" placeholder="Email" required>
                   </div>
                    <div class="form-group">
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha" placeholder="Senha" required>
                    </div>
                    
                    <button type="submit">Login</button>
        <p class="card-text">Não possui uma conta ? </p>
        <a href="register.php">Criar uma Conta!</a>
        </form>
    </div>
</div>
</div>
</section>
<?php include 'footer.php'; ?>
