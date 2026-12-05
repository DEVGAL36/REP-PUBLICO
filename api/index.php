<?php
// Roteador da API: toda chamada do JavaScript chega aqui e é entregue ao controller certo.
// Exemplo: fetch('api/index.php?rota=produtos') -> ProdutoController::cardapio()
//
// Fluxo MVC: navegador (View) -> roteador -> Controller -> Model -> banco
//            e a resposta volta em JSON para a View montar a tela.

require __DIR__ . '/../app/inicio.php';

// Liga a sessão (guarda o login e o carrinho do visitante).
// SameSite=Lax: o cookie não vai junto em pedidos feitos por outros sites.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// Tabela de rotas: "MÉTODO rota" => [Controller, método do controller]
$rotas = [
    'GET sessao'          => [ContaController::class, 'sessao'],
    'POST cadastro'       => [ContaController::class, 'cadastrar'],
    'POST login'          => [ContaController::class, 'entrarNaConta'],
    'POST sair'           => [ContaController::class, 'sair'],
    'GET produtos'        => [ProdutoController::class, 'cardapio'],
    'GET carrinho'        => [CarrinhoController::class, 'ver'],
    'POST carrinho'       => [CarrinhoController::class, 'alterar'],
    'GET pedidos'         => [PedidoController::class, 'meusPedidos'],
    'POST pedidos'        => [PedidoController::class, 'finalizar'],
    'GET admin/pedidos'   => [PedidoController::class, 'listarTodos'],
    'POST admin/pedidos'  => [PedidoController::class, 'mudarStatus'],
    'GET admin/produtos'  => [ProdutoController::class, 'listarTodos'],
    'POST admin/produtos' => [ProdutoController::class, 'alterar'],
    'POST instalar'       => [InstalacaoController::class, 'instalar'],
];

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$rota = trim((string) ($_GET['rota'] ?? ''), '/');

try {
    $pdo = Banco::conectar();

    // Banco ainda não criado: avisa (o JavaScript mostra o link do instalador)
    if (!Banco::instalado($pdo) && $rota != 'instalar') {
        $resposta = new Resposta(['erro' => 'O banco ainda não foi criado.', 'instalar' => true], 503);
    } else {
        // Pedidos que mudam dados (POST) só são aceitos em JSON. Um formulário comum de
        // outro site não consegue enviar JSON, então isso protege contra CSRF.
        if ($metodo == 'POST' && stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
            throw new ErroApi('Envie os dados em JSON.', 415);
        }

        $chave = $metodo . ' ' . $rota;
        if (!isset($rotas[$chave])) {
            // A rota existe, mas com outro método (ex.: GET em vez de POST)?
            $existe = isset($rotas['GET ' . $rota]) || isset($rotas['POST ' . $rota]);
            throw new ErroApi($existe ? 'Método não permitido.' : 'Rota não encontrada.', $existe ? 405 : 404);
        }

        [$classe, $acao] = $rotas[$chave];
        $controller = new $classe($pdo, Requisicao::atual());
        $resposta = $controller->$acao();
    }
} catch (ErroApi $erro) {
    // Erro previsto (validação, sem login, não encontrado...): a mensagem vai para o usuário
    $resposta = new Resposta(['erro' => $erro->getMessage()], $erro->getCode());
} catch (Throwable $erro) {
    // Erro inesperado: grava o detalhe no log do servidor e mostra uma mensagem amigável
    error_log('Seu Cupcake: ' . $erro);
    $resposta = new Resposta(['erro' => 'Erro interno no servidor. Tente de novo.'], 500);
}

$resposta->enviar();
