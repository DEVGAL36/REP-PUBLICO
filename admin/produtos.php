<?php
// Painel do administrador: cadastrar, editar e ativar/desativar cupcakes.
// Cupcakes não são apagados, só desativados, para não quebrar os pedidos antigos.
require '../includes/conexao.php';
exigir_admin();

// Foto usada quando o admin não informa uma
$imagem_padrao = 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=800&q=80';

$erro = '';
$sucesso = '';

// Dados do formulário (id 0 = cupcake novo)
$produto = ['id' => 0, 'nome' => '', 'descricao' => '', 'preco' => '', 'imagem' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao == 'salvar') {
        $produto['id'] = (int) ($_POST['id'] ?? 0);
        $produto['nome'] = trim($_POST['nome'] ?? '');
        $produto['descricao'] = trim($_POST['descricao'] ?? '');
        $produto['preco'] = trim($_POST['preco'] ?? '');
        $produto['imagem'] = trim($_POST['imagem'] ?? '');

        // Aceita preço com vírgula (9,90) ou ponto (9.90)
        $preco = (float) str_replace(',', '.', $produto['preco']);

        if ($produto['nome'] == '') {
            $erro = 'O nome é obrigatório.';
        } elseif ($preco <= 0) {
            $erro = 'O preço precisa ser maior que zero.';
        } else {
            $imagem = $produto['imagem'] != '' ? $produto['imagem'] : $imagem_padrao;

            if ($produto['id'] == 0) {
                $sql = $pdo->prepare('INSERT INTO produtos (nome, descricao, preco, imagem) VALUES (?, ?, ?, ?)');
                $sql->execute([$produto['nome'], $produto['descricao'], $preco, $imagem]);
                $ok = 'cadastrado';
            } else {
                $sql = $pdo->prepare('UPDATE produtos SET nome = ?, descricao = ?, preco = ?, imagem = ? WHERE id = ?');
                $sql->execute([$produto['nome'], $produto['descricao'], $preco, $imagem, $produto['id']]);
                $ok = 'atualizado';
            }

            // Redireciona para a lista: assim apertar F5 não salva o cupcake de novo
            header('Location: produtos.php?ok=' . $ok);
            exit;
        }
    }

    if ($acao == 'alternar') {
        // Ativo vira inativo e vice-versa
        $sql = $pdo->prepare('UPDATE produtos SET ativo = 1 - ativo WHERE id = ?');
        $sql->execute([(int) ($_POST['id'] ?? 0)]);
        header('Location: produtos.php?ok=alterado');
        exit;
    }
} elseif (isset($_GET['editar'])) {
    // Carrega o cupcake escolhido no formulário
    $sql = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
    $sql->execute([(int) $_GET['editar']]);
    $encontrado = $sql->fetch();
    if ($encontrado) {
        $produto = $encontrado;
        $produto['preco'] = number_format($encontrado['preco'], 2, ',', '');
    }
}

// Mensagem depois do redirecionamento (só aceita as mensagens desta lista)
$mensagens = [
    'cadastrado' => 'Cupcake cadastrado!',
    'atualizado' => 'Cupcake atualizado!',
    'alterado' => 'Situação do cupcake alterada.',
];
$ok = $_GET['ok'] ?? '';
if (is_string($ok) && isset($mensagens[$ok])) {
    $sucesso = $mensagens[$ok];
}

// Lista de todos os cupcakes
$produtos =$pdo->query('SELECT * FROM produtos ORDER BY id')->fetchAll();

$titulo = 'Admin - Produtos';
$raiz = '../';
include '../includes/cabecalho.php';
?>

<section class="pagina">
  <div class="container">
    <h1>Painel do administrador</h1>

    <div class="admin-menu">
      <a href="index.php" class="btn btn-outline btn-pequeno">Pedidos</a>
      <a href="produtos.php" class="btn btn-primary btn-pequeno">Produtos</a>
    </div>

    <?php if ($erro != ''): ?>
      <div class="alerta alerta-erro"><?= e($erro) ?></div>
    <?php endif; ?>
    <?php if ($sucesso != ''): ?>
      <div class="alerta alerta-sucesso"><?= e($sucesso) ?></div>
    <?php endif; ?>

    <div class="grade-admin">
      <!-- Formulário de novo cupcake / edição -->
      <div class="caixa-form">
        <h2><?= $produto['id'] == 0 ? 'Novo cupcake' : 'Editar cupcake' ?></h2>

        <form method="post" action="produtos.php">
          <input type="hidden" name="acao" value="salvar">
          <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">

          <div class="form-group">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" class="form-control" value="<?= e($produto['nome']) ?>" required>
          </div>

          <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" class="form-control" rows="3"><?= e($produto['descricao']) ?></textarea>
          </div>

          <div class="form-group">
            <label for="preco">Preço (ex.: 12,90)</label>
            <input type="text" id="preco" name="preco" class="form-control" value="<?= e($produto['preco']) ?>" inputmode="decimal" required>
          </div>

          <div class="form-group">
            <label for="imagem">Link da foto (opcional)</label>
            <input type="url" id="imagem" name="imagem" class="form-control" value="<?= e($produto['imagem']) ?>">
          </div>

          <button type="submit" class="btn btn-primary">Salvar</button>
        </form>

        <?php if ($produto['id'] != 0): ?>
          <p class="texto-centro"><a href="produtos.php">Cancelar edição</a></p>
        <?php endif; ?>
      </div>

      <!-- Lista de cupcakes -->
      <div class="tabela-rolagem">
        <table class="tabela">
          <thead>
            <tr>
              <th>Foto</th>
              <th>Nome</th>
              <th>Preço</th>
              <th>Situação</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($produtos as $item): ?>
              <tr class="<?= $item['ativo'] ? '' : 'inativo' ?>">
                <td><img class="mini-foto" src="<?= e($item['imagem']) ?>" alt=""></td>
                <td><?= e($item['nome']) ?></td>
                <td><?= dinheiro($item['preco']) ?></td>
                <td><?= $item['ativo'] ? 'Ativo' : 'Inativo' ?></td>
                <td>
                  <div class="form-linha">
                    <a href="produtos.php?editar=<?= $item['id'] ?>" class="btn btn-outline btn-pequeno">Editar</a>
                    <form method="post" action="produtos.php">
                      <input type="hidden" name="acao" value="alternar">
                      <input type="hidden" name="id" value="<?= $item['id'] ?>">
                      <button type="submit" class="btn-link"><?= $item['ativo'] ? 'Desativar' : 'Ativar' ?></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<?php include '../includes/rodape.php'; ?>
