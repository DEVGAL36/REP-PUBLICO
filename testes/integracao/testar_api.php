<?php
// Testes automáticos do site Seu Cupcake (API em PHP + páginas HTML).
// Como usar (não precisa ligar o servidor antes), na pasta seu-cupcake:
//   php -d extension=pdo_sqlite testes/integracao/testar_api.php
// O teste sobe o próprio servidor na porta 8001, com um banco temporário,
// então o banco real (banco/cupcake.db) não é alterado.
// Cada teste mostra OK ou FALHOU. No final aparece o resumo.

$porta = 8001;
$site = 'http://localhost:' . $porta . '/';
$cookies = '';
$acertos = 0;
$falhas = 0;

// Pasta do site (dois níveis acima: seu-cupcake/testes/integracao)
$projeto = dirname(__DIR__, 2);

// Banco temporário só para este teste
$banco_teste = sys_get_temp_dir() . '/cupcake_teste_' . getmypid() . '.db';
$log_servidor = sys_get_temp_dir() . '/cupcake_teste_' . getmypid() . '.log';
$servidor = null;

// Desliga o servidor e apaga os arquivos temporários (roda sempre, até se der erro)
function limpar() {
    global $servidor, $banco_teste, $log_servidor;

    if (is_resource($servidor)) {
        $info = proc_get_status($servidor);
        if ($info['running']) {
            // No Windows o proc_terminate pode deixar o processo vivo; taskkill encerra tudo
            if (PHP_OS_FAMILY == 'Windows') {
                exec('taskkill /F /T /PID ' . (int) $info['pid'] . ' 2>&1');
            } else {
                proc_terminate($servidor);
            }
        }
        proc_close($servidor);
        $servidor = null;
    }

    foreach ([$banco_teste, $banco_teste . '-journal', $log_servidor] as $arquivo) {
        if (file_exists($arquivo)) {
            @unlink($arquivo);
        }
    }
}
register_shutdown_function('limpar');

if (!is_dir($projeto)) {
    echo "Não achei a pasta do site em $projeto\n";
    exit(1);
}

// Se já tem algo na porta, não segue (o teste usaria o servidor errado)
$ocupada = @fsockopen('localhost', $porta, $erro_numero, $erro_texto, 1);
if ($ocupada) {
    fclose($ocupada);
    echo "A porta $porta já está em uso. Feche o que está nela e rode de novo.\n";
    exit(1);
}

// Opções do PHP para o servidor de teste: usa a mesma pasta de extensões deste PHP
// e só liga o SQLite se o php.ini ainda não ligar (ligar duas vezes gera aviso no log).
$opcoes_php = ['-d', 'extension_dir=' . ini_get('extension_dir')];
$sqlite_no_ini = trim((string) shell_exec(escapeshellarg(PHP_BINARY) . ' -d ' . escapeshellarg('extension_dir=' . ini_get('extension_dir')) . ' -r "echo extension_loaded(\'pdo_sqlite\') ? 1 : 0;"'));
if ($sqlite_no_ini !== '1') {
    $opcoes_php[] = '-d';
    $opcoes_php[] = 'extension=pdo_sqlite';
}

// Sobe o servidor do PHP com o banco temporário (herda o resto do ambiente do Windows)
$ambiente = getenv();
$ambiente['CUPCAKE_BANCO'] = $banco_teste;
$servidor = proc_open(
    array_merge([PHP_BINARY], $opcoes_php, ['-S', 'localhost:' . $porta, '-t', $projeto, $projeto . DIRECTORY_SEPARATOR . 'servidor.php']),
    [0 => ['pipe', 'r'], 1 => ['file', $log_servidor, 'w'], 2 => ['file', $log_servidor, 'a']],
    $pipes,
    $projeto,
    $ambiente
);
if (!is_resource($servidor)) {
    echo "Não consegui ligar o servidor de teste.\n";
    exit(1);
}

// Espera o servidor responder (até uns 5 segundos)
$no_ar = false;
for ($i = 0; $i < 50; $i++) {
    $conexao = @fsockopen('localhost', $porta, $erro_numero, $erro_texto, 1);
    if ($conexao) {
        fclose($conexao);
        $no_ar = true;
        break;
    }
    usleep(100000);
}
if (!$no_ar) {
    echo "O servidor de teste não respondeu na porta $porta.\n";
    exit(1);
}

// Faz uma requisição e devolve o código HTTP, o texto da resposta e o JSON já lido.
// Com $dados, faz POST em JSON (igual ao fetch do js/comum.js).
// $tipo permite mandar outro Content-Type (para testar a proteção contra CSRF).
function pedir($caminho, $dados = null, $tipo = 'application/json') {
    global $site, $cookies;

    $opcoes = ['method' => 'GET', 'header' => "Cookie: $cookies\r\n", 'ignore_errors' => true];
    if ($dados !== null) {
        $opcoes['method'] = 'POST';
        $opcoes['header'] .= "Content-Type: $tipo\r\n";
        $opcoes['content'] = is_string($dados) ? $dados : json_encode($dados);
    }

    $texto = (string) file_get_contents($site . $caminho, false, stream_context_create(['http' => $opcoes]));
    $resposta = ['status' => 0, 'texto' => $texto, 'json' => json_decode($texto, true)];

    foreach ($http_response_header as $linha) {
        if (preg_match('#^HTTP/\S+ (\d+)#', $linha, $m)) {
            $resposta['status'] = (int) $m[1];
        }
        if (stripos($linha, 'Set-Cookie:') === 0) {
            // Guarda só o cookie da sessão (PHPSESSID=...)
            $cookies = explode(';', trim(substr($linha, 11)))[0];
        }
    }

    return $resposta;
}

// Atalho: api('produtos') faz GET; api('carrinho', [...]) faz POST em JSON (pelo roteador)
function api($rota, $dados = null) {
    return pedir('api/index.php?rota=' . $rota, $dados);
}

// Mostra OK ou FALHOU e conta o resultado
function confere($descricao, $condicao) {
    global $acertos, $falhas;
    if ($condicao) {
        $acertos++;
        echo "OK      - $descricao\n";
    } else {
        $falhas++;
        echo "FALHOU  - $descricao\n";
    }
}

// Troca de "navegador": cada visitante tem o próprio cookie de sessão
$sessoes = [];
$atual = null;
function visitante($nome) {
    global $cookies, $sessoes, $atual;
    if ($atual !== null) {
        $sessoes[$atual] = $cookies;
    }
    $atual = $nome;
    $cookies = $sessoes[$nome] ?? '';
}

// ===== PÁGINAS HTML =====
visitante('cliente');
foreach (['index.html', 'carrinho.html', 'finalizar.html', 'meus-pedidos.html', 'login.html', 'cadastro.html', 'instalar.html', 'admin/index.html', 'admin/produtos.html'] as $pagina) {
    $r = pedir($pagina);
    confere("$pagina abre", $r['status'] == 200 && str_contains($r['texto'], '<!DOCTYPE html>'));
}
$r = pedir('index.html');
confere('index.html carrega o js/comum.js e o js/inicio.js', str_contains($r['texto'], 'js/comum.js') && str_contains($r['texto'], 'js/inicio.js'));
confere('páginas HTML não têm código PHP', !str_contains($r['texto'], '<?'));
confere('textos de pizzaria foram removidos', !str_contains(strtolower($r['texto']), 'forno a lenha') && !str_contains($r['texto'], '48h'));
foreach (['js/comum.js', 'css/style.css'] as $arquivo) {
    confere("$arquivo existe", pedir($arquivo)['status'] == 200);
}

// ===== INSTALAÇÃO =====
$r = api('produtos');
confere('sem instalar, a API avisa (503 com instalar=true)', $r['status'] == 503 && !empty($r['json']['instalar']));
confere('instalar por GET é recusado', api('instalar')['status'] == 405);
$r1 = api('instalar', []);
confere('instalar cria 5 cupcakes', $r1['status'] == 200 && $r1['json']['produtos'] == 5);
$r2 = api('instalar', []);
confere('rodar o instalador de novo não duplica nada', $r2['json']['produtos'] == 5);

// ===== CARDÁPIO E SESSÃO =====
$r = api('produtos');
confere('cardápio tem 5 cupcakes', $r['status'] == 200 && count($r['json']) == 5);
confere('cardápio tem o Red Velvet Imperial', $r['json'][0]['nome'] == 'Red Velvet Imperial');
confere('preço sai como número no JSON', $r['json'][0]['preco'] === 14.9);
$r = api('sessao');
confere('visitante novo: sem login e carrinho 0', $r['json']['logado'] === false && $r['json']['carrinho'] === 0);

// ===== CARRINHO =====
confere('POST sem JSON é recusado (proteção contra CSRF)', pedir('api/index.php?rota=carrinho', 'acao=adicionar&id=1', 'application/x-www-form-urlencoded')['status'] == 415);
api('carrinho', ['acao' => 'adicionar', 'id' => 1]);
api('carrinho', ['acao' => 'adicionar', 'id' => 1]);
$r = api('carrinho', ['acao' => 'adicionar', 'id' => 2]);
confere('2 iguais + 1 diferente = 3 itens', $r['json']['quantidade'] == 3);
confere('total = 2 x 14,90 + 15,90', abs($r['json']['total'] - 45.70) < 0.001);
confere('cupcake inexistente não entra', api('carrinho', ['acao' => 'adicionar', 'id' => 999])['status'] == 404);
confere('ação desconhecida é recusada', api('carrinho', ['acao' => 'roubar', 'id' => 1])['status'] == 400);
$r = api('carrinho', ['acao' => 'atualizar', 'id' => 2, 'quantidade' => 99]);
confere('quantidade máxima é 20', $r['json']['itens'][1]['quantidade'] == 20);
$r = api('carrinho', ['acao' => 'atualizar', 'id' => 2, 'quantidade' => -3]);
confere('quantidade mínima é 1', $r['json']['itens'][1]['quantidade'] == 1);
$r = api('carrinho', ['acao' => 'remover', 'id' => 2]);
confere('remover tira o item', count($r['json']['itens']) == 1 && abs($r['json']['total'] - 29.80) < 0.001);
confere('sessão mostra 2 na sacola', api('sessao')['json']['carrinho'] == 2);

// ===== CADASTRO =====
confere('finalizar sem login dá 401', api('pedidos', ['telefone' => '1', 'endereco' => 'x'])['status'] == 401);
confere('meus pedidos sem login dá 401', api('pedidos')['status'] == 401);
$base = ['nome' => 'Ana', 'email' => 'ana@teste.com', 'senha' => '123456', 'confirmar' => '123456'];
confere('cadastro sem nome é recusado', api('cadastro', array_merge($base, ['nome' => '']))['json']['erro'] == 'Preencha todos os campos.');
confere('cadastro com e-mail inválido é recusado', api('cadastro', array_merge($base, ['email' => 'ana']))['status'] == 400);
confere('cadastro com senha curta é recusado', str_contains(api('cadastro', array_merge($base, ['senha' => '123', 'confirmar' => '123']))['json']['erro'], '6 caracteres'));
confere('cadastro com senhas diferentes é recusado', str_contains(api('cadastro', array_merge($base, ['confirmar' => '000000']))['json']['erro'], 'não são iguais'));
$r = api('cadastro', array_merge($base, ['nome' => 'Ana <b>Teste</b>', 'email' => 'Ana@Teste.com']));
confere('cadastro certo cria a conta e já entra', $r['status'] == 201 && $r['json']['logado'] === true && $r['json']['admin'] === false);
confere('carrinho continua depois do cadastro', api('sessao')['json']['carrinho'] == 2);
confere('e-mail repetido (maiúsculas diferentes) é recusado', api('cadastro', $base)['status'] == 409);

// ===== PEDIDO =====
confere('pedido sem endereço é recusado', api('pedidos', ['telefone' => '11 99999-0000', 'endereco' => ''])['status'] == 400);
$r = api('pedidos', ['telefone' => '11 99999-0000', 'endereco' => 'Rua A, 10']);
confere('pedido gravado (201 com o número)', $r['status'] == 201 && $r['json']['id'] == 1);
confere('carrinho esvazia depois do pedido', api('sessao')['json']['carrinho'] == 0);
confere('pedido com carrinho vazio é recusado', api('pedidos', ['telefone' => '1', 'endereco' => 'x'])['status'] == 400);
$r = api('pedidos');
confere('meus pedidos mostra o pedido como Recebido', count($r['json']) == 1 && $r['json'][0]['status'] == 'Recebido');
confere('total e itens do pedido certos', abs($r['json'][0]['total'] - 29.80) < 0.001 && $r['json'][0]['itens'][0]['quantidade'] == 2);
confere('cliente não acessa a API do admin (403)', api('admin/pedidos')['status'] == 403);
confere('cliente não altera cupcakes (403)', api('admin/produtos', ['acao' => 'alternar', 'id' => 1])['status'] == 403);

// ===== LOGIN E LIMITE DE TENTATIVAS =====
visitante('admin');
confere('API do admin sem login dá 401', api('admin/pedidos')['status'] == 401);
confere('senha errada é recusada', api('login', ['email' => 'admin@seucupcake.com', 'senha' => 'errada'])['status'] == 401);
confere('login por GET é recusado', api('login')['status'] == 405);
$r = api('login', ['email' => 'ADMIN@seucupcake.com', 'senha' => 'admin123']);
confere('admin entra (e-mail com maiúsculas)', $r['status'] == 200 && $r['json']['admin'] === true);

visitante('atacante');
for ($i = 1; $i <= 5; $i++) {
    $r = api('login', ['email' => 'ana@teste.com', 'senha' => 'chute' . $i]);
}
confere('5 senhas erradas: todas recusadas com 401', $r['status'] == 401);
$r = api('login', ['email' => 'ana@teste.com', 'senha' => '123456']);
confere('6ª tentativa fica bloqueada (429), mesmo com a senha certa', $r['status'] == 429 && str_contains($r['json']['erro'], 'Muitas tentativas'));
confere('bloqueio de um e-mail não afeta outro', api('login', ['email' => 'admin@seucupcake.com', 'senha' => 'admin123'])['status'] == 200);

// O admin já errou 1 vez acima. Se o login certo não zerasse as tentativas,
// mais 4 erros somariam 5 e o próximo login certo seria bloqueado.
visitante('admin2');
for ($i = 1; $i <= 4; $i++) {
    api('login', ['email' => 'admin@seucupcake.com', 'senha' => 'x' . $i]);
}
confere('depois de um login certo, as tentativas começam do zero', api('login', ['email' => 'admin@seucupcake.com', 'senha' => 'admin123'])['status'] == 200);

// ===== ADMIN: PEDIDOS =====
visitante('admin');
$r = api('admin/pedidos');
confere('admin vê o pedido com o nome do cliente', $r['status'] == 200 && $r['json']['pedidos'][0]['cliente'] == 'Ana <b>Teste</b>');
confere('admin recebe a lista de status', count($r['json']['status']) == 5);
confere('status inválido é recusado', api('admin/pedidos', ['id' => 1, 'status' => 'Voando'])['status'] == 400);
confere('pedido inexistente dá 404', api('admin/pedidos', ['id' => 999, 'status' => 'Entregue'])['status'] == 404);
confere('admin muda para Em preparo', api('admin/pedidos', ['id' => 1, 'status' => 'Em preparo'])['json']['ok'] === true);

// ===== ADMIN: PRODUTOS =====
$novo = ['acao' => 'salvar', 'id' => 0, 'nome' => 'Cupcake Teste', 'descricao' => 'feito pelo teste', 'preco' => '1.234,50', 'imagem' => ''];
confere('cupcake sem nome é recusado', api('admin/produtos', array_merge($novo, ['nome' => '']))['status'] == 400);
confere('preço zero é recusado', api('admin/produtos', array_merge($novo, ['preco' => '0']))['status'] == 400);
confere('preço em texto é recusado', api('admin/produtos', array_merge($novo, ['preco' => 'abc']))['status'] == 400);
confere('foto com javascript: é recusada', api('admin/produtos', array_merge($novo, ['imagem' => 'javascript:alert(1)']))['status'] == 400);
confere('admin cadastra cupcake', api('admin/produtos', $novo)['status'] == 201);
$lista = api('admin/produtos')['json'];
$criado = end($lista);
confere('preço "1.234,50" é gravado como 1234.5', $criado['preco'] === 1234.5);
confere('foto padrão quando o admin não informa', str_starts_with($criado['imagem'], 'https://'));
confere('editar cupcake inexistente dá 404', api('admin/produtos', array_merge($novo, ['id' => 999]))['status'] == 404);
confere('admin edita o cupcake', api('admin/produtos', array_merge($novo, ['id' => $criado['id'], 'nome' => 'Cupcake Editado', 'preco' => '9,90']))['status'] == 200);

visitante('cliente');
$cardapio = api('produtos')['json'];
confere('cupcake editado aparece no cardápio', in_array('Cupcake Editado', array_column($cardapio, 'nome')));
api('carrinho', ['acao' => 'adicionar', 'id' => $criado['id']]);
confere('cliente coloca o cupcake novo no carrinho', api('sessao')['json']['carrinho'] == 1);

visitante('admin');
confere('admin desativa o cupcake', api('admin/produtos', ['acao' => 'alternar', 'id' => $criado['id']])['status'] == 200);

visitante('cliente');
confere('cupcake desativado some do cardápio', !in_array('Cupcake Editado', array_column(api('produtos')['json'], 'nome')));
confere('cupcake desativado sai do carrinho', api('sessao')['json']['carrinho'] == 0);
confere('cupcake desativado não pode ser adicionado', api('carrinho', ['acao' => 'adicionar', 'id' => $criado['id']])['status'] == 404);
confere('cliente vê o status Em preparo', api('pedidos')['json'][0]['status'] == 'Em preparo');

// ===== SAIR =====
confere('sair por GET é recusado', api('sair')['status'] == 405);
confere('sair funciona', api('sair', [])['json']['ok'] === true);
confere('depois de sair, sem login', api('sessao')['json']['logado'] === false);

// ===== ROTEADOR E PASTAS PROTEGIDAS =====
$r = api('nada-disso');
confere('rota que não existe dá 404 em JSON', $r['status'] == 404 && $r['json']['erro'] == 'Rota não encontrada.');
foreach (['banco/cupcake.db', 'app/core/Banco.php', 'app/models/Usuario.php', 'testes/integracao/testar_api.php', 'servidor.php', '.gitignore'] as $arquivo) {
    confere("$arquivo não abre pelo navegador (403)", pedir($arquivo)['status'] == 403);
}

// ===== LOG DO SERVIDOR =====
$log = (string) @file_get_contents($log_servidor);
confere('nenhum erro do PHP no log do servidor', !preg_match('/(Fatal error|Parse error|Warning|Notice|Deprecated)/', $log));

echo "\nResultado: $acertos OK, $falhas falhas\n";
exit($falhas > 0 ? 1 : 0);
