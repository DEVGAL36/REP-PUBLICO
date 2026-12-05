<?php
// Carrinho: adicionar, mudar quantidade e remover cupcakes.
// O carrinho fica na sessão: [id do produto => quantidade]
require 'includes/conexao.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Ações enviadas pelos botões
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $acao = $_POST['acao'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($acao == 'adicionar') {
        // Só adiciona se o cupcake existe e está ativo
        $sql = $pdo->prepare('SELECT id FROM produtos WHERE id = ? AND ativo = 1');
        $sql->execute([$id]);
        if ($sql->fetch()) {
            $atual = $_SESSION['carrinho'][$id] ?? 0;
            $_SESSION['carrinho'][$id] = min($atual + 1, 20);
        }
        header('Location: index.php?adicionado=1#cardapio');
        exit;
    }

    if ($acao == 'atualizar' && isset($_SESSION['carrinho'][$id])) {
        // Quantidade sempre entre 1 e 20
        $quantidade = (int) ($_POST['quantidade'] ?? 1);
        if ($quantidade < 1) {
            $quantidade = 1;
        }
        if ($quantidade > 20) {
            $quantidade = 20;
        }
        $_SESSION['carrinho'][$id] = $quantidade;
    }

    if ($acao == 'remover') {
        unset($_SESSION['carrinho'][$id]);
    }

    header('Location: carrinho.php');
    exit;
}

// Monta a lista antes do cabeçalho (o menu mostra a quantidade)
$carrinho = itens_do_carrinho($pdo);

$titulo = 'Carrinho';
include 'includes/cabecalho.php';
?>

<section class="pagina">
  <div class="container">
    <h1>Meu Carrinho</h1>

    <?php if (count($carrinho['itens']) == 0): ?>
      <div class="vazio">
        <p>Seu carrinho está vazio.</p>
        <a href="index.php#cardapio" class="btn btn-primary">Ver cardápio</a>
      </div>
    <?php else: ?>
      <div class="tabela-rolagem">
        <table class="tabela tabela-carrinho">
          <thead>
            <tr>
              <th>Cupcake</th>
              <th>Preço</th>
              <th>Quantidade</th>
              <th>Subtotal</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($carrinho['itens'] as $item): ?>
              <tr>
                <td>
                  <div class="form-linha">
                    <img class="mini-foto" src="<?= e($item['imagem']) ?>" alt="">
                    <?= e($item['nome']) ?>
                  </div>
                </td>
                <td><?= dinheiro($item['preco']) ?></td>
                <td>
                  <form method="post" class="form-linha">
                    <input type="hidden" name="acao" value="atualizar">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <input type="number" name="quantidade" min="1" max="20" value="<?= $item['quantidade'] ?>"
                           class="form-control campo-qtd" aria-label="Quantidade de <?= e($item['nome']) ?>">
                    <button type="submit" class="btn btn-outline btn-pequeno">Atualizar</button>
                  </form>
                </td>
                <td><?= dinheiro($item['subtotal']) ?></td>
                <td>
                  <form method="post">
                    <input type="hidden" name="acao" value="remover">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <button type="submit" class="btn-link">Remover</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="total-carrinho">
        <span>Total: <strong><?= dinheiro($carrinho['total']) ?></strong></span>
        <div class="form-linha">
          <a href="index.php#cardapio" class="btn btn-outline">Continuar comprando</a>
          <a href="finalizar.php" class="btn btn-primary">Finalizar pedido</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/rodape.php'; ?>
