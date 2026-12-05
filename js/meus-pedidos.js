// Meus pedidos: lista os pedidos do cliente logado com o status de cada um.

var alerta = document.getElementById('alerta');

// Monta o cartão de um pedido
function cartaoPedido(pedido) {
  var itens = pedido.itens.map(function (item) {
    return '<li>' + item.quantidade + 'x ' + esc(item.nome) + ' — ' + dinheiro(item.preco * item.quantidade) + '</li>';
  }).join('');

  return '' +
    '<div class="cartao-pedido">' +
    '  <div class="cartao-pedido-topo">' +
    '    <h2>Pedido nº ' + pedido.id + '</h2>' +
    '    <span class="status">' + esc(pedido.status) + '</span>' +
    '  </div>' +
    '  <p class="lista-itens">Feito em ' + esc(dataBr(pedido.data)) + '</p>' +
    '  <ul class="lista-itens">' + itens + '</ul>' +
    '  <p class="lista-itens">Entrega: ' + esc(pedido.endereco) + '</p>' +
    '  <p>Total: <strong>' + dinheiro(pedido.total) + '</strong></p>' +
    '</div>';
}

async function carregarPedidos() {
  // Pedido que acabou de ser feito (vem do finalizar.html)
  var novo = parseInt(lerParametro('novo'), 10);
  if (novo > 0) {
    mostrarAlerta(alerta, 'Pedido nº ' + novo + ' recebido! Acompanhe o status por aqui.', 'sucesso');
  }

  try {
    var pedidos = await api('pedidos');
    document.getElementById('carregando').hidden = true;
    document.getElementById('semPedidos').hidden = pedidos.length > 0;
    document.getElementById('listaPedidos').innerHTML = pedidos.map(cartaoPedido).join('');
  } catch (erro) {
    document.getElementById('carregando').hidden = true;
    tratarErro(erro, alerta); // sem login (401) vai para o login
  }
}

carregarPedidos();
