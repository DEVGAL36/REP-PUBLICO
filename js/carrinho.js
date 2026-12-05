// Carrinho: mostra os itens e muda quantidade / remove sem recarregar a página.

var alerta = document.getElementById('alerta');
var linhas = document.getElementById('linhasCarrinho');

// Monta a tabela com os dados que a API devolveu
function mostrarCarrinho(carrinho) {
  document.getElementById('carregando').hidden = true;
  document.getElementById('carrinhoVazio').hidden = carrinho.itens.length > 0;
  document.getElementById('carrinhoCheio').hidden = carrinho.itens.length == 0;

  linhas.innerHTML = carrinho.itens.map(function (item) {
    return '' +
      '<tr>' +
      '  <td><div class="form-linha">' +
      '    <img class="mini-foto" src="' + esc(item.imagem) + '" alt=""> ' + esc(item.nome) +
      '  </div></td>' +
      '  <td>' + dinheiro(item.preco) + '</td>' +
      '  <td>' +
      '    <input type="number" min="1" max="20" value="' + item.quantidade + '" data-id="' + item.id + '"' +
      '           class="form-control campo-qtd" aria-label="Quantidade de ' + esc(item.nome) + '">' +
      '  </td>' +
      '  <td>' + dinheiro(item.subtotal) + '</td>' +
      '  <td><button type="button" class="btn-link" data-remover="' + item.id + '">Remover</button></td>' +
      '</tr>';
  }).join('');

  document.getElementById('totalCarrinho').textContent = dinheiro(carrinho.total);
  atualizarSacola(carrinho.quantidade);
}

// Envia uma ação para a API e redesenha o carrinho com a resposta
async function mudarCarrinho(dados) {
  try {
    mostrarCarrinho(await api('carrinho', dados));
    mostrarAlerta(alerta, '');
  } catch (erro) {
    tratarErro(erro, alerta);
  }
}

// Mudou a quantidade: atualiza na hora (subtotal e total recalculados pelo servidor)
linhas.addEventListener('change', function (evento) {
  var campo = evento.target.closest('input[data-id]');
  if (campo) {
    mudarCarrinho({ acao: 'atualizar', id: Number(campo.dataset.id), quantidade: Number(campo.value) });
  }
});

// Clicou em "Remover"
linhas.addEventListener('click', function (evento) {
  var botao = evento.target.closest('button[data-remover]');
  if (botao) {
    mudarCarrinho({ acao: 'remover', id: Number(botao.dataset.remover) });
  }
});

// Carrega o carrinho ao abrir a página
api('carrinho')
  .then(mostrarCarrinho)
  .catch(function (erro) {
    document.getElementById('carregando').hidden = true;
    tratarErro(erro, alerta);
  });
