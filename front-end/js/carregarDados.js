const criarCard = function (livro, container) {

    const divCard = document.createElement('div');
    const divImagem = document.createElement('figure');
    const img = document.createElement('img');
    const divInfo = document.createElement('div');
    const h2Titulo = document.createElement('h2');
    const pSubtitulo = document.createElement('p');
    const pPreco = document.createElement('p');

    divCard.setAttribute('class', 'caixa_livro');
    divImagem.setAttribute('class', 'caixa_imagem');
    img.setAttribute('src', livro.image);
    img.setAttribute('alt', livro.title);
    divInfo.setAttribute('class', 'caixa_info');
    h2Titulo.setAttribute('class', 'caixa_titulo');
    pSubtitulo.setAttribute('class', 'caixa_subtitulo');
    pPreco.setAttribute('class', 'caixa_preco');

    h2Titulo.innerText = livro.title;
    pSubtitulo.innerText = livro.subtitle;
    pPreco.innerText = 'R$ ' + livro.price;

    divImagem.appendChild(img);
    divInfo.appendChild(h2Titulo);
    divInfo.appendChild(pSubtitulo);
    divInfo.appendChild(pPreco);
    divCard.appendChild(divImagem);
    divCard.appendChild(divInfo);

    container.appendChild(divCard);

};

const getLivrosDaAPI = async function () {

    const response = await fetch('http://localhost:8000/livros');
    const dados = await response.json();
    return dados;

};

document.addEventListener('DOMContentLoaded', async function () {

    const dados = await getLivrosDaAPI();
    const container = document.getElementById('cardLivros');

    dados.books.forEach(function (livro) {
        criarCard(livro, container);
    });

});