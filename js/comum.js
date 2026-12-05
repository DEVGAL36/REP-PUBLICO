// Funções usadas por todas as páginas do site.
// Cada página carrega este arquivo primeiro e depois o seu próprio arquivo .js.

// Caminho até a raiz do site: '' nas páginas da raiz, '../' nas páginas da pasta admin.
// A página informa no <body data-raiz="../">.
var RAIZ = document.body.dataset.raiz || '';

// ---------- Conversa com a API (back-end em PHP) ----------

// Chama uma rota da API (api/index.php?rota=...), que entrega ao controller certo.
//   api('produtos')                          -> GET
//   api('carrinho', { acao: 'adicionar' })   -> POST com os dados em JSON
// Devolve os dados da resposta. Se a API responder com erro, lança um Error
// com a mensagem da API (erro.message) e o código HTTP (erro.status).
async function api(caminho, dados) {
  var opcoes = { credentials: 'same-origin', headers: { 'Accept': 'application/json' } };

  if (dados !== undefined) {
    opcoes.method = 'POST';
    opcoes.headers['Content-Type'] = 'application/json';
    opcoes.body = JSON.stringify(dados);
  }

  var resposta;
  try {
    resposta = await fetch(RAIZ + 'api/index.php?rota=' + caminho, opcoes);
  } catch (e) {
    var semRede = new Error('Não foi possível falar com o servidor. Ele está ligado?');
    semRede.status = 0;
    throw semRede;
  }

  var corpo = {};
  try {
    corpo = await resposta.json();
  } catch (e) {
    corpo = { erro: 'Resposta inválida do servidor.' };
  }

  if (!resposta.ok) {
    // Banco ainda não criado: mostra o aviso com o link do instalador
    if (corpo.instalar) {
      avisarInstalacao();
    }
    var erro = new Error(corpo.erro || 'Algo deu errado. Tente de novo.');
    erro.status = resposta.status;
    throw erro;
  }

  return corpo;
}

// ---------- Ajudantes de tela ----------

// Escapa o texto antes de colocar no HTML (evita XSS).
// Todo texto que vem do banco passa por aqui antes de ir para o innerHTML.
function esc(texto) {
  return String(texto == null ? '' : texto)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

// 12.5 vira "R$ 12,50"
function dinheiro(valor) {
  return Number(valor).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

// "2026-12-04 15:30:00" vira "04/12/2026 15:30"
function dataBr(data) {
  var partes = String(data).split(/[- :]/);
  return partes[2] + '/' + partes[1] + '/' + partes[0] + ' ' + partes[3] + ':' + partes[4];
}

// Mostra uma mensagem na caixa de alerta da página.
// tipo: 'erro' ou 'sucesso'. Texto vazio esconde a caixa.
function mostrarAlerta(caixa, texto, tipo) {
  if (!caixa) {
    return;
  }
  caixa.textContent = texto;
  caixa.className = 'alerta alerta-' + (tipo || 'erro');
  caixa.hidden = (texto === '');
}

// Lê um parâmetro do endereço: em "login.html?voltar=carrinho.html", lerParametro('voltar') = 'carrinho.html'
function lerParametro(nome) {
  return new URLSearchParams(window.location.search).get(nome);
}

// Só deixa voltar para páginas do próprio site (ex.: finalizar.html ou admin/index.html)
function voltarSeguro(pagina) {
  if (/^(admin\/)?[a-z0-9-]+\.html$/.test(pagina || '')) {
    return pagina;
  }
  return 'index.html';
}

// Confere o formulário de cadastro com as mesmas regras do servidor (app/models/Usuario.php).
// Devolve a mensagem de erro, ou '' se estiver tudo certo.
function validarCadastro(dados) {
  if (dados.nome == '' || dados.email == '' || dados.senha == '') {
    return 'Preencha todos os campos.';
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(dados.email)) {
    return 'Digite um e-mail válido.';
  }
  if (dados.senha.length < 6) {
    return 'A senha precisa ter pelo menos 6 caracteres.';
  }
  if (dados.senha !== dados.confirmar) {
    return 'As senhas não são iguais.';
  }
  return '';
}

// Manda para o login e, depois de entrar, volta para a página atual
function irParaLogin() {
  var pagina = window.location.pathname.split('/').pop() || 'index.html';
  if (RAIZ == '../') {
    pagina = 'admin/' + pagina; // página da pasta admin
  }
  window.location.href = RAIZ + 'login.html?voltar=' + encodeURIComponent(pagina);
}

// Trata o erro de uma chamada à API: sem login vai para o login, sem permissão
// vai para o login também, e qualquer outro erro aparece na caixa de alerta.
function tratarErro(erro, caixa) {
  if (erro.status === 401) {
    irParaLogin();
    return;
  }
  if (erro.status === 403) {
    window.location.href = RAIZ + 'login.html';
    return;
  }
  if (erro.status === 503) {
    return; // o aviso de instalação já está na tela
  }
  mostrarAlerta(caixa, erro.message, 'erro');
}

// Aviso de banco não criado, no topo da página
function avisarInstalacao() {
  if (document.getElementById('avisoInstalar')) {
    return;
  }
  var aviso = document.createElement('div');
  aviso.id = 'avisoInstalar';
  aviso.className = 'alerta alerta-erro';
  aviso.innerHTML = 'O banco ainda não foi criado. Abra primeiro o <a href="' + RAIZ + 'instalar.html">instalar.html</a>.';
  var principal = document.querySelector('main');
  principal.insertBefore(aviso, principal.firstChild);
}

// ---------- Cabeçalho ----------

// Atualiza o número da sacola no topo
function atualizarSacola(quantidade) {
  var sacola = document.getElementById('sacola');
  if (!sacola) {
    return;
  }
  sacola.querySelector('span').textContent = quantidade;
  sacola.setAttribute('aria-label', 'Carrinho com ' + quantidade + ' itens');
}

// Cria um link do menu
function linkDoMenu(texto, endereco) {
  var link = document.createElement('a');
  link.href = endereco;
  link.className = 'nav-link';
  link.dataset.conta = '1';
  link.textContent = texto;
  return link;
}

// Monta os links de conta do menu conforme quem está logado
function montarMenu(sessao) {
  var menu = document.getElementById('navMenu');
  if (!menu) {
    return; // página sem cabeçalho (ex.: página de testes do front)
  }
  menu.querySelectorAll('[data-conta]').forEach(function (link) {
    link.remove();
  });

  if (sessao.logado) {
    menu.appendChild(linkDoMenu('Meus pedidos', RAIZ + 'meus-pedidos.html'));
    if (sessao.admin) {
      menu.appendChild(linkDoMenu('Admin', RAIZ + 'admin/index.html'));
    }
    var sair = linkDoMenu('Sair', RAIZ + 'index.html');
    sair.addEventListener('click', async function (evento) {
      evento.preventDefault();
      try {
        await api('sair', {});
      } finally {
        window.location.href = RAIZ + 'index.html';
      }
    });
    menu.appendChild(sair);
  } else {
    menu.appendChild(linkDoMenu('Entrar', RAIZ + 'login.html'));
  }

  atualizarSacola(sessao.carrinho);
}

// Abre e fecha o menu no celular
function ligarMenuCelular() {
  var botaoMenu = document.getElementById('mobileToggle');
  var menu = document.getElementById('navMenu');
  if (!botaoMenu || !menu) {
    return;
  }
  botaoMenu.addEventListener('click', function () {
    menu.classList.toggle('open');
    botaoMenu.setAttribute('aria-expanded', menu.classList.contains('open'));
  });
}

// ---------- Início de toda página ----------

ligarMenuCelular();

// Busca a sessão uma vez. As páginas podem esperar por ela: var sessao = await SESSAO;
// Páginas com <body data-sem-api> (a página de testes do front) não falam com o servidor.
var SESSAO = (document.body.dataset.semApi !== undefined ? Promise.reject() : api('sessao'))
  .then(function (sessao) {
    montarMenu(sessao);
    return sessao;
  })
  .catch(function () {
    var vazio = { logado: false, nome: '', admin: false, carrinho: 0 };
    montarMenu(vazio);
    return vazio;
  });
