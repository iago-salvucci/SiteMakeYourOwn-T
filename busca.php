<?php include 'header.php'; ?>

<section id="busca" class="apresentacao_conteudo home_section">
        <h2>Buscar no Site</h2>
            <div class="campo-busca">
            <input type="text" id="searchInput" placeholder="Digite sua busca...">
            <button onclick="search()">Buscar</button>
        </div>
        <div id="searchResults"></div>
    </section>

<script src="scripts.js"></script>
<?php include 'footer.php'; ?>
