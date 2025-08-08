function search() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const resultsContainer = document.getElementById('searchResults');
    resultsContainer.innerHTML = '';

    const sections = [
        { page: 'produto.php', title: 'Produtos', content: 'Camisas, Casacos, Estampas' },
        { page: 'sobre.php', title: 'Sobre', content: 'Informações sobre a loja' },
        { page: 'contato.php', title: 'Contato', content: 'Informações de contato' }
    ];

    let found = false;

    sections.forEach(section => {
        if (section.title.toLowerCase().includes(query)) {
            resultsContainer.innerHTML += `<p><a href="${section.page}">${section.title}</a></p>`;
            found = true;
        }
    });

    sections.forEach(section => {
        if (section.content.toLowerCase().includes(query)) {
            resultsContainer.innerHTML += `<p><a href="${section.page}">${section.content}</a></p>`;
            found = true;
        }
    });

    if (!found) {
        resultsContainer.innerHTML = '<p>Busca não encontrada</p>';
    }
}

