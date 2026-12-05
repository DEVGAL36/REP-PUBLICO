<?php
// Painel do administrador: lista os pedidos e muda o status.
require '../includes/conexao.php';
exigir_admin();

$erro = '';
$sucesso = '';

// Mudança de status enviada pelo formulário de uma linha
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (!in_array($status, lista_status(), true)) {
        $erro = 'Status inválido.';
    } else {
        $sql = $pdo->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
        $sql->execute([$status, $id]);
        // Nenhuma linha mudou: o pedido não existe
        if ($sql->rowCount() == 0) {
            $erro = 'Pedido não encontrado.';
        } else {
            $sucesso = 'Pedido nº ' . $id . ' atualizado para "' . $status . '".';
        }
    }
}

// Todos os pedidos com o nome do cliente
$pedidos = $pdo->query('SELECT pedidos.*, usuarios.nome AS cliente
                        FROM pedidos
                        JOIN usuarios ON usuarios.id = pedidos.usuario_id
                        ORDER BY pedidos.id DESC')->fetchAll();

// Consulta dos itens de um pedido (usada dentro do laço)
$sql_itens = $pdo->prepare('SELECT itens_pedido.quantidade, produtos.nome
                            FROM itens_pedido
                            JOIN produtos ON produtos.id = itens_pedido.produto_id
                            WHERE itens_pedido.pedido_id = ?');

$titulo = 'Admin - Pedidos';
$raiz = '../';
include '../includes/cabecalho.php';
?>

<section class="pagina">
  <div class="container">
    <h1>Painel do administrador</h1>

    <div class="admin-menu">
      <a href="index.php" class="btn btn-primary btn-pequeno">Pedidos</a>
      <a href="produtos.php" class="btn btn-outline btn-pequeno">Produtos</a>
    </div>

    <?php if ($erro != ''): ?>
      <div class="alerta alerta-erro"><?= e($erro) ?></div>
    <?php endif; ?>
    <?php if ($sucesso != ''): ?>
      <div class="alerta alerta-sucesso"><?= e($sucesso) ?></div>
    <?php endif; ?>

    <?php if (count($pedidos) == 0): ?>
      <p class="vazio">Nenhum pedido ainda.</p>
    <?php else: ?>
      <div class="tabela-rolagem">
        <table class="tabela">
          <thead>
            <tr>
              <th>Nº</th>
              <th>Cliente</th>
              <th>Data</th>
              <th>Itens</th>
              <th>Total</th>
              <th>Entrega</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($pedidos as $pedido): ?>
              <?php
                $sql_itens->execute([$pedido['id']]);
                $itens = $sql_itens->fetchAll();
              ?>
              <tr>
                <td><?= $pedido['id'] ?></td>
                <td><?= e($pedido['cliente']) ?></td>
                <td><?= data_br($pedido['data']) ?></td>
                <td>
                  <?php foreach ($itens as $item): ?>
                    <?= $item['quantidade'] ?>x <?= e($item['nome']) ?><br>
                  <?php endforeach; ?>
                </td>
                <td><?= dinheiro($pedido['total']) ?></td>
                <td><?= e($pedido['endereco']) ?><br><?= e($pedido['telefone']) ?></td>
                <td>
                  <form method="post" class="form-linha">
                    <input type="hidden" name="id" value="<?= $pedido['id'] ?>">
                    <select name="status" class="form-control" aria-label="Status do pedido <?= $pedido['id'] ?>">
                      <?php foreach (lista_status() as $opcao): ?>
                        <option value="<?= e($opcao) ?>" <?= $opcao == $pedido['status'] ? 'selected' : '' ?>><?= e($opcao) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-outline btn-pequeno">Salvar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include '../includes/rodape.php'; ?>
