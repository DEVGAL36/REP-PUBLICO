<?php
// Funções pequenas usadas em várias páginas do site.

// Escapa o texto antes de mostrar na tela (evita XSS)
function e($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Formata um número como dinheiro: 12.5 vira "R$ 12,50"
function dinheiro($valor) {
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

// Data do banco (2026-12-04 15:30:00) no formato brasileiro (04/12/2026 15:30)
function data_br($data) {
    return date('d/m/Y H:i', strtotime($data));
}

// Verdadeiro se o visitante entrou na conta
function usuario_logado() {
    return isset($_SESSION['usuario_id']);
}

// Verdadeiro se quem entrou é o administrador
function usuario_admin() {
    return !empty($_SESSION['usuario_admin']);
}

// Manda para o login quem ainda não entrou na conta
function exigir_login() {
    if (!usuario_logado()) {
        $pagina = basename($_SERVER['PHP_SELF']);
        header('Location: login.php?voltar=' . urlencode($pagina));
        exit;
    }
}

// Só o administrador pode abrir as páginas da pasta admin
function exigir_admin() {
    if (!usuario_admin()) {
        header('Location: ../login.php');
        exit;
    }
}

// Só deixa voltar para páginas do próprio site (ex.: finalizar.php)
function voltar_seguro($pagina) {
    if (preg_match('/^[a-z0-9-]+\.php$/', (string) $pagina)) {
        return $pagina;
    }
    return 'index.php';
}

// Situações possíveis de um pedido
function lista_status() {
    return ['Recebido', 'Em preparo', 'Saiu para entrega', 'Entregue', 'Cancelado'];
}

// Quantos cupcakes estão no carrinho (aparece no menu)
function quantidade_no_carrinho() {
    return array_sum($_SESSION['carrinho'] ?? []);
}

// Monta a lista do carrinho com nome, preço e subtotal de cada cupcake.
// Os preços vêm sempre do banco, nunca do formulário.
function itens_do_carrinho($pdo) {
    $itens = [];
    $total = 0;
    $carrinho = $_SESSION['carrinho'] ?? [];

    foreach ($carrinho as $id => $quantidade) {
        $sql = $pdo->prepare('SELECT id, nome, preco, imagem FROM produtos WHERE id = ? AND ativo = 1');
        $sql->execute([$id]);
        $produto = $sql->fetch();

        // Produto apagado ou desativado sai do carrinho
        if (!$produto) {
            unset($_SESSION['carrinho'][$id]);
            continue;
        }

        $produto['quantidade'] = $quantidade;
        $produto['subtotal'] = $produto['preco'] * $quantidade;
        $total += $produto['subtotal'];
        $itens[] = $produto;
    }

    return ['itens' => $itens, 'total' => $total];
}
