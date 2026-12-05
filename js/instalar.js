// Instalação: pede para a API criar o banco, os cupcakes e a conta do administrador.

var alerta = document.getElementById('alerta');
var botao = document.getElementById('botaoInstalar');

botao.addEventListener('click', async function () {
  botao.disabled = true;
  try {
    var resultado = await api('instalar', {});
    mostrarAlerta(alerta, 'Instalação concluída: ' + resultado.produtos + ' cupcakes no cardápio.', 'sucesso');
    document.getElementById('instalado').hidden = false;
    botao.hidden = true;
  } catch (erro) {
    mostrarAlerta(alerta, erro.message, 'erro');
    botao.disabled = false;
  }
});
