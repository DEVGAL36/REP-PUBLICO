// Painel do administrador: lista os pedidos e muda o status.

var alerta = document.getElementById('alerta');
var linhas = document.getElementById('linhasPedidos');

// Monta a linha de um pedido, com a caixa de seleção do status
function linhaPedido(pedido, listaStatus) {
  var itens = pedido.itens.map(function (item) {
    return item.quantidade + 'x ' + esc(item.nome);
  }).join('<br>');

  var opcoes = listaStatus.map(function (opcao) {
    var marcado = opcao == pedido.status ? ' selected' : '';
    return '<option value="' + esc(opcao) + '"' + marcado + '>' + esc(opcao) + '</option>';
  }).join('');

  return '' +
    '<tr>' +
    '  <td>' + pedido.id + '</td>' +
    '  <td>' + esc(pedido.cliente) + '</td>' +
    '  <td>' + esc(dataBr(pedido.data)) + '</td>' +
    '  <td>' + itens + '</td>' +
    '  <td>' + dinheiro(pedido.total) + '</td>' +
    '  <td>' + esc(pedido.endereco) + '<br>' + esc(pedido.telefone) + '</td>' +
    '  <td><div class="form-linha">' +
    '    <select class="form-control" data-id="' + pedido.id + '" aria-label="Status do pedido ' + pedido.id + '">' + opcoes + '</select>' +
    '    <button type="button" class="btn btn-outline btn-pequeno" data-salvar="' + pedido.id + '">Salvar</button>' +
    '  </div></td>' +
    '</tr>';
}

async function carregarPedidos() {
  try {
    var resposta = await api('admin/pedidos');
    document.getElementById('carregando').hidden = resposta.pedidos.length > 0;
    document.getElementById('carregando').textContent = 'Nenhum pedido ainda.';
    document.getElementById('tabelaPedidos').hidden = resposta.pedidos.length == 0;
    linhas.innerHTML = resposta.pedidos.map(function (pedido) {
      return linhaPedido(pedido, resposta.status);
    }).join('');
  } catch (erro) {
    document.getElementById('carregando').hidden = true;
    tratarErro(erro, alerta); // cliente comum ou sem login vai para o login
  }
}

// Clicou em "Salvar" numa linha
linhas.addEventListener('click', async function (evento) {
  var botao = evento.target.closest('button[data-salvar]');
  if (!botao) {
    return;
  }

  var id = Number(botao.dataset.salvar);
  var status = linhas.querySelector('select[data-id="' + id + '"]').value;

  botao.disabled = true;
  try {
    var resposta = await api('admin/pedidos', { id: id, status: status });
    mostrarAlerta(alerta, resposta.mensagem, 'sucesso');
  } catch (erro) {
    tratarErro(erro, alerta);
  } finally {
    botao.disabled = false;
  }
});

carregarPedidos();
