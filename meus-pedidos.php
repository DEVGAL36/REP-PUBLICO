<?php
// Meus pedidos: lista os pedidos do cliente logado com o status de cada um.
require 'includes/conexao.php';
exigir_login();

// Pedidos do cliente, do mais novo para o mais antigo
$sql = $pdo->prepare('SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY id DESC');
$sql->execute([$_SESSION['usuario_id']]);
$pedidos = $sql->fetchAll();

// Consulta dos itens de um pedido (usada dentro do laço)
$sql_itens = $pdo->prepare('SELECT itens_pedido.quantidade, itens_pedido.preco, produtos.nome
                            FROM itens_pedido
                            JOIN produtos ON produtos.id = itens_pedido.produto_id
                            WHERE itens_pedido.pedido_id = ?');

$titulo = 'Meus pedidos';
include 'includes/cabecalho.php';
?>

<section class="pagina">
  <div class="container">
    <h1>Meus pedidos</h1>

    <?php if (isset($_GET['novo'])): ?>
      <div class="alerta alerta-sucesso">
        Pedido nº <?= (int) $_GET['novo'] ?> recebido! Acompanhe o status por aqui.
      </div>
    <?php endif; ?>

    <?php if (count($pedidos) == 0): ?>
      <div class="vazio">
        <p>Você ainda não fez nenhum pedido.</p>
        <a href="index.php#cardapio" class="btn btn-primary">Ver cardápio</a>
      </div>
    <?php endif; ?>

    <?php foreach ($pedidos as $pedido): ?>
      <?php
        $sql_itens->execute([$pedido['id']]);
        $itens = $sql_itens->fetchAll();
      ?>
      <div class="cartao-pedido">
        <div class="cartao-pedido-topo">
          <h2>Pedido nº <?= $pedido['id'] ?></h2>
          <span class="status"><?= e($pedido['status']) ?></span>
        </div>
        <p class="lista-itens">Feito em <?= data_br($pedido['data']) ?></p>
        <ul class="lista-itens">
          <?php foreach ($itens as $item): ?>
            <li><?= $item['quantidade'] ?>x <?= e($item['nome']) ?> — <?= dinheiro($item['preco'] * $item['quantidade']) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="lista-itens">Entrega: <?= e($pedido['endereco']) ?></p>
        <p>Total: <strong><?= dinheiro($pedido['total']) ?></strong></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include 'includes/rodape.php'; ?>
