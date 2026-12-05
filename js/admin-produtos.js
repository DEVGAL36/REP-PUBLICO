// Painel do administrador: cadastrar, editar e ativar/desativar cupcakes.

var alerta = document.getElementById('alerta');
var formulario = document.getElementById('formProduto');
var linhas = document.getElementById('linhasProdutos');

// Guarda a lista para preencher o formulário ao clicar em "Editar"
var produtos = [];

// Monta a linha de um cupcake na tabela
function linhaProduto(produto) {
  return '' +
    '<tr class="' + (produto.ativo ? '' : 'inativo') + '">' +
    '  <td><img class="mini-foto" src="' + esc(produto.imagem) + '" alt=""></td>' +
    '  <td>' + esc(produto.nome) + '</td>' +
    '  <td>' + dinheiro(produto.preco) + '</td>' +
    '  <td>' + (produto.ativo ? 'Ativo' : 'Inativo') + '</td>' +
    '  <td><div class="form-linha">' +
    '    <button type="button" class="btn btn-outline btn-pequeno" data-editar="' + produto.id + '">Editar</button>' +
    '    <button type="button" class="btn-link" data-alternar="' + produto.id + '">' + (produto.ativo ? 'Desativar' : 'Ativar') + '</button>' +
    '  </div></td>' +
    '</tr>';
}

async function carregarProdutos() {
  try {
    produtos = await api('admin/produtos');
    linhas.innerHTML = produtos.map(linhaProduto).join('');
  } catch (erro) {
    tratarErro(erro, alerta); // cliente comum ou sem login vai para o login
  }
}

// Volta o formulário para "Novo cupcake"
function limparFormulario() {
  formulario.reset();
  formulario.id.value = '0';
  document.getElementById('tituloForm').textContent = 'Novo cupcake';
  document.getElementById('cancelarEdicao').hidden = true;
}

// Coloca os dados do cupcake no formulário para editar
function editar(id) {
  var produto = produtos.find(function (item) {
    return item.id == id;
  });
  if (!produto) {
    return;
  }
  formulario.id.value = produto.id;
  formulario.nome.value = produto.nome;
  formulario.descricao.value = produto.descricao || '';
  formulario.preco.value = produto.preco.toFixed(2).replace('.', ',');
  formulario.imagem.value = produto.imagem || '';
  document.getElementById('tituloForm').textContent = 'Editar cupcake';
  document.getElementById('cancelarEdicao').hidden = false;
  formulario.nome.focus();
}

// Botões "Editar" e "Ativar/Desativar" da tabela
linhas.addEventListener('click', async function (evento) {
  var botaoEditar = evento.target.closest('button[data-editar]');
  if (botaoEditar) {
    editar(Number(botaoEditar.dataset.editar));
    return;
  }

  var botaoAlternar = evento.target.closest('button[data-alternar]');
  if (botaoAlternar) {
    try {
      var resposta = await api('admin/produtos', { acao: 'alternar', id: Number(botaoAlternar.dataset.alternar) });
      mostrarAlerta(alerta, resposta.mensagem, 'sucesso');
      carregarProdutos();
    } catch (erro) {
      tratarErro(erro, alerta);
    }
  }
});

document.getElementById('linkCancelar').addEventListener('click', function (evento) {
  evento.preventDefault();
  limparFormulario();
});

// Salvar (novo ou edição)
formulario.addEventListener('submit', async function (evento) {
  evento.preventDefault();

  var dados = {
    acao: 'salvar',
    id: Number(formulario.id.value),
    nome: formulario.nome.value.trim(),
    descricao: formulario.descricao.value.trim(),
    preco: formulario.preco.value.trim(),
    imagem: formulario.imagem.value.trim()
  };

  if (dados.nome == '' || dados.preco == '') {
    mostrarAlerta(alerta, 'Preencha o nome e o preço.', 'erro');
    return;
  }

  var botao = formulario.querySelector('button[type=submit]');
  botao.disabled = true;
  try {
    var resposta = await api('admin/produtos', dados);
    mostrarAlerta(alerta, resposta.mensagem, 'sucesso');
    limparFormulario();
    carregarProdutos();
  } catch (erro) {
    tratarErro(erro, alerta);
  } finally {
    botao.disabled = false;
  }
});

carregarProdutos();
