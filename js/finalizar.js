// Finalizar pedido: pede telefone e endereço e envia o pedido para a API.
// Só para quem está logado e tem itens no carrinho.

var alerta = document.getElementById('alerta');
var formulario = document.getElementById('formPedido');

async function iniciar() {
  // Sem login: vai para o login e depois volta para cá
  var sessao = await SESSAO;
  if (!sessao.logado) {
    irParaLogin();
    return;
  }

  try {
    var carrinho = await api('carrinho');

    // Sem itens não tem o que finalizar
    if (carrinho.itens.length == 0) {
      window.location.href = 'carrinho.html';
      return;
    }

    document.getElementById('resumoItens').innerHTML = carrinho.itens.map(function (item) {
      return '<li>' + item.quantidade + 'x ' + esc(item.nome) + ' — ' + dinheiro(item.subtotal) + '</li>';
    }).join('');
    document.getElementById('totalPedido').textContent = dinheiro(carrinho.total);
  } catch (erro) {
    tratarErro(erro, alerta);
  }
}

formulario.addEventListener('submit', async function (evento) {
  evento.preventDefault();

  var telefone = formulario.telefone.value.trim();
  var endereco = formulario.endereco.value.trim();

  // Validação no navegador (o servidor valida de novo)
  if (telefone == '' || endereco == '') {
    mostrarAlerta(alerta, 'Preencha o telefone e o endereço de entrega.', 'erro');
    return;
  }

  var botao = formulario.querySelector('button[type=submit]');
  botao.disabled = true;
  try {
    var pedido = await api('pedidos', { telefone: telefone, endereco: endereco });
    window.location.href = 'meus-pedidos.html?novo=' + pedido.id;
  } catch (erro) {
    tratarErro(erro, alerta);
    botao.disabled = false;
  }
});

iniciar();
