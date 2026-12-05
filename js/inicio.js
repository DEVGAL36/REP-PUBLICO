// Página inicial: busca o cardápio na API e adiciona cupcakes ao carrinho sem recarregar a página.

var lista = document.getElementById('listaCupcakes');
var carregando = document.getElementById('carregando');
var alerta = document.getElementById('alerta');

// Monta o cartão de um cupcake
function cartaoCupcake(produto) {
  return '' +
    '<article class="cupcake-card">' +
    '  <div class="card-img-wrap">' +
    '    <span class="price-badge">' + dinheiro(produto.preco) + '</span>' +
    '    <img src="' + esc(produto.imagem) + '" alt="' + esc(produto.nome) + '" loading="lazy">' +
    '  </div>' +
    '  <div class="card-body">' +
    '    <h3>' + esc(produto.nome) + '</h3>' +
    '    <p>' + esc(produto.descricao) + '</p>' +
    '    <button type="button" class="btn btn-primary" data-id="' + produto.id + '">' +
    '      <i class="fa-solid fa-plus"></i> Adicionar' +
    '    </button>' +
    '  </div>' +
    '</article>';
}

async function carregarCardapio() {
  try {
    var produtos = await api('produtos');
    lista.innerHTML = produtos.map(cartaoCupcake).join('');
    carregando.hidden = produtos.length > 0;
    carregando.textContent = 'Nenhum cupcake disponível no momento.';
  } catch (erro) {
    carregando.hidden = true;
    tratarErro(erro, alerta);
  }
}

// Um único ouvinte para todos os botões "Adicionar" (delegação de eventos)
lista.addEventListener('click', async function (evento) {
  var botao = evento.target.closest('button[data-id]');
  if (!botao) {
    return;
  }

  botao.disabled = true;
  try {
    var carrinho = await api('carrinho', { acao: 'adicionar', id: Number(botao.dataset.id) });
    atualizarSacola(carrinho.quantidade);
    alerta.innerHTML = 'Cupcake adicionado ao carrinho! <a href="carrinho.html">Ver carrinho</a>';
    alerta.className = 'alerta alerta-sucesso';
    alerta.hidden = false;
  } catch (erro) {
    tratarErro(erro, alerta);
  } finally {
    botao.disabled = false;
  }
});

carregarCardapio();
