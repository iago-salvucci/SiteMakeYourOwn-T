<?php include 'header.php'; ?>
<?php include 'conexao.php'; ?>
<main class="apresentacao">
<section id="produto" class="apresentacao_conteudo home_section">
         <div class="card-container">
        <div class="card">
            <img class="card-img-top" src="Camisa Branca.png" alt="Imagem de capa do card">
            <div class="card-body">
                <h5 class="card-title">Camisas</h5>
                <p class="card-text">Aqui podemos ver as cores e tamanhos da sua camisa para você começar a criar a sua! </p>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><b>Tamanhos: PP , P , M , G </b></li>
                <li class="list-group-item"><b>Cores: Preto, Branco, Off-White </b></li>
                <li class="list-group-item"><b>Preço: R$100,00 </b></li>
                <form action="processar_compra.php" method="post">
    <input type="hidden" name="produto_id" value="1"> 
    <button type="submit" style="background-color: #4CAF50; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Comprar</button>
     </form>
            </ul>
        </div>
        <div class="card">
            <img class="card-img-top" src="Casaco Branco.png" alt="Imagem de capa do card">
            <div class="card-body">
                <h5 class="card-title">Casacos</h5>
                <p class="card-text">Aqui podemos ver as cores e tamanhos do seu casaco para você começar a criar o seu! </p>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><b>Tamanhos: P , M , G </b></li>
                <li class="list-group-item"><b>Cores: Preto, Branco, Marrom </b></li>
                <li class="list-group-item"><b>Preço: R$120,00</b></li>
                <form action="processar_compra.php" method="post">
    <input type="hidden" name="produto_id" value="2">
    <button type="submit" style="background-color: #4CAF50; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Comprar</button>
</form>
            </ul>
        </div>
        <div class="card">
            <img class="card-img-top" src="Logo Branca Sem Fundo.png" alt="Imagem de capa do card">
            <div class="card-body">
                <h5 class="card-title">Estampas</h5>
                <p class="card-text">Para personalizar as camisas do site ou alguma sua, temos como adicionar a sua própria estampa!</p>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><b>Logo: R$25,00</b></li>
                <form action="processar_compra.php" method="post">
    <input type="hidden" name="produto_id" value="3">
    <button type="submit" style="background-color: #4CAF50; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Comprar</button>
</form>
            </ul>
        </div>
    </div>
    </section>
<?php include 'footer.php'; ?>
