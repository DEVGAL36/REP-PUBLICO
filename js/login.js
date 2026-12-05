// Login de cliente e administrador.

var alerta = document.getElementById('alerta');
var formulario = document.getElementById('formLogin');

// Página para onde voltar depois de entrar (ex.: finalizar.html)
var voltar = voltarSeguro(lerParametro('voltar'));

if (voltar == 'finalizar.html') {
  document.getElementById('avisoFinalizar').hidden = false;
}
document.getElementById('linkCadastro').href = 'cadastro.html?voltar=' + encodeURIComponent(voltar);

formulario.addEventListener('submit', async function (evento) {
  evento.preventDefault();

  var email = formulario.email.value.trim();
  var senha = formulario.senha.value;

  if (email == '' || senha == '') {
    mostrarAlerta(alerta, 'Preencha o e-mail e a senha.', 'erro');
    return;
  }

  var botao = formulario.querySelector('button[type=submit]');
  botao.disabled = true;
  try {
    await api('login', { email: email, senha: senha });
    window.location.href = voltar;
  } catch (erro) {
    mostrarAlerta(alerta, erro.message, 'erro');
    botao.disabled = false;
  }
});
