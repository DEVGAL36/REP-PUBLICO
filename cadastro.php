<?php
// Cadastro de cliente: cria a conta e já entra nela.
require 'includes/conexao.php';

$voltar = voltar_seguro($_POST['voltar'] ?? $_GET['voltar'] ?? 'index.php');
$erro = '';
$nome = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    // E-mail em minúsculas, para "Ana@x.com" e "ana@x.com" serem a mesma conta
    $email = strtolower(trim($_POST['email'] ?? ''));
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    // Validações
    if ($nome == '' || $email == '' || $senha == '') {
        $erro = 'Preencha todos os campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Digite um e-mail válido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha precisa ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirmar) {
        $erro = 'As senhas não são iguais.';
    } else {
        // Confere se o e-mail já tem conta
        $sql = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $sql->execute([$email]);
        if ($sql->fetch()) {
            $erro = 'Este e-mail já está cadastrado.';
        } else {
            // Grava a conta com a senha criptografada
            $sql = $pdo->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
            $sql->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);

            // Já entra na conta nova
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $pdo->lastInsertId();
            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['usuario_admin'] = 0;

            header('Location: ' . $voltar);
            exit;
        }
    }
}

$titulo = 'Criar conta';
include 'includes/cabecalho.php';
?>

<section class="pagina">
  <div class="container">
    <div class="caixa-form">
      <h1>Criar conta</h1>

      <?php if ($erro != ''): ?>
        <div class="alerta alerta-erro"><?= e($erro) ?></div>
      <?php endif; ?>

      <form method="post" action="cadastro.php">
        <input type="hidden" name="voltar" value="<?= e($voltar) ?>">

        <div class="form-group">
          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" class="form-control" value="<?= e($nome) ?>" autocomplete="name" required>
        </div>

        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" class="form-control" value="<?= e($email) ?>" autocomplete="email" required>
        </div>

        <div class="form-group">
          <label for="senha">Senha (mínimo 6 caracteres)</label>
          <input type="password" id="senha" name="senha" class="form-control" autocomplete="new-password" required>
        </div>

        <div class="form-group">
          <label for="confirmar">Confirmar senha</label>
          <input type="password" id="confirmar" name="confirmar" class="form-control" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn btn-primary">Criar conta</button>
      </form>

      <p class="texto-centro">
        Já tem conta? <a href="login.php?voltar=<?= urlencode($voltar) ?>">Entrar</a>
      </p>
    </div>
  </div>
</section>

<?php include 'includes/rodape.php'; ?>
