// Cadastro de cliente: valida no navegador, cria a conta pela API e já entra nela.

var alerta = document.getElementById('alerta');
var formulario = document.getElementById('formCadastro');

// Página para onde voltar depois de criar a conta (ex.: finalizar.html)
var voltar = voltarSeguro(lerParametro('voltar'));
document.getElementById('linkLogin').href = 'login.html?voltar=' + encodeURIComponent(voltar);

formulario.addEventListener('submit', async function (evento) {
  evento.preventDefault();

  var dados = {
    nome: formulario.nome.value.trim(),
    email: formulario.email.value.trim(),
    senha: formulario.senha.value,
    confirmar: formulario.confirmar.value
  };

  var problema = validarCadastro(dados); // função do comum.js
  if (problema != '') {
    mostrarAlerta(alerta, problema, 'erro');
    return;
  }

  var botao = formulario.querySelector('button[type=submit]');
  botao.disabled = true;
  try {
    await api('cadastro', dados);
    window.location.href = voltar;
  } catch (erro) {
    mostrarAlerta(alerta, erro.message, 'erro');
    botao.disabled = false;
  }
});
