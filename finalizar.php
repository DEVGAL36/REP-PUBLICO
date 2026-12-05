<?php
// Finalizar pedido: pede telefone e endereço e grava o pedido no banco.
require 'includes/conexao.php';
exigir_login();

$carrinho = itens_do_carrinho($pdo);

// Sem itens não tem o que finalizar
if (count($carrinho['itens']) == 0) {
    header('Location: carrinho.php');
    exit;
}

$erro = '';
$telefone = '';
$endereco = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if ($telefone == '' || $endereco == '') {
        $erro = 'Preencha o telefone e o endereço de entrega.';
    } else {
        // Grava o pedido e os itens juntos (se der erro no meio, nada fica gravado)
        $pdo->beginTransaction();

        $sql = $pdo->prepare('INSERT INTO pedidos (usuario_id, data, telefone, endereco, total, status) VALUES (?, ?, ?, ?, ?, ?)');
        $sql->execute([$_SESSION['usuario_id'], date('Y-m-d H:i:s'), $telefone, $endereco, $carrinho['total'], 'Recebido']);
        $pedido_id = $pdo->lastInsertId();

        // O preço de cada item é o do banco no momento da compra
        $sql = $pdo->prepare('INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco) VALUES (?, ?, ?, ?)');
        foreach ($carrinho['itens'] as $item) {
            $sql->execute([$pedido_id, $item['id'], $item['quantidade'], $item['preco']]);
        }

        $pdo->commit();

        // Esvazia o carrinho
        $_SESSION['carrinho'] = [];

        header('Location: meus-pedidos.php?novo=' . $pedido_id);
        exit;
    }
}

$titulo = 'Finalizar pedido';
include 'includes/cabecalho.php';
?>

<section class="pagina">
  <div class="container">
    <div class="caixa-form">
      <h1>Finalizar pedido</h1>

      <?php if ($erro != ''): ?>
        <div class="alerta alerta-erro"><?= e($erro) ?></div>
      <?php endif; ?>

      <ul class="lista-itens">
        <?php foreach ($carrinho['itens'] as $item): ?>
          <li><?= $item['quantidade'] ?>x <?= e($item['nome']) ?> — <?= dinheiro($item['subtotal']) ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="total-carrinho">Total: <strong><?= dinheiro($carrinho['total']) ?></strong></p>

      <form method="post" action="finalizar.php">
        <div class="form-group">
          <label for="telefone">Telefone</label>
          <input type="tel" id="telefone" name="telefone" class="form-control" value="<?= e($telefone) ?>" placeholder="(11) 99999-9999" autocomplete="tel" required>
        </div>

        <div class="form-group">
          <label for="endereco">Endereço de entrega</label>
          <textarea id="endereco" name="endereco" class="form-control" rows="3" placeholder="Rua, número, bairro e complemento" autocomplete="street-address" required><?= e($endereco) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Confirmar pedido</button>
      </form>

      <p class="texto-centro"><a href="carrinho.php">Voltar ao carrinho</a></p>
    </div>
  </div>
</section>

<?php include 'includes/rodape.php'; ?>
