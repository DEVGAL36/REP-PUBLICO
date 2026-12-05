<?php
// Login de cliente e administrador.
require 'includes/conexao.php';

$voltar = voltar_seguro($_POST['voltar'] ?? $_GET['voltar'] ?? 'index.php');
$erro = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Minúsculas, igual ao cadastro (o e-mail é gravado em minúsculas)
    $email = strtolower(trim($_POST['email'] ?? ''));
    $senha = $_POST['senha'] ?? '';

    // Procura a conta pelo e-mail
    $sql = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
    $sql->execute([$email]);
    $usuario = $sql->fetch();

    // Confere a senha criptografada
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_admin'] = $usuario['admin'];

        header('Location: ' . $voltar);
        exit;
    }

    $erro = 'E-mail ou senha incorretos.';
}

$titulo = 'Entrar';
include 'includes/cabecalho.php';
?>

<section class="pagina">
  <div class="container">
    <div class="caixa-form">
      <h1>Entrar</h1>

      <?php if ($voltar == 'finalizar.php'): ?>
        <div class="alerta alerta-sucesso">Entre na sua conta para finalizar o pedido.</div>
      <?php endif; ?>

      <?php if ($erro != ''): ?>
        <div class="alerta alerta-erro"><?= e($erro) ?></div>
      <?php endif; ?>

      <form method="post" action="login.php">
        <input type="hidden" name="voltar" value="<?= e($voltar) ?>">

        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" class="form-control" value="<?= e($email) ?>" autocomplete="email" required>
        </div>

        <div class="form-group">
          <label for="senha">Senha</label>
          <input type="password" id="senha" name="senha" class="form-control" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn btn-primary">Entrar</button>
      </form>

      <p class="texto-centro">
        Ainda não tem conta? <a href="cadastro.php?voltar=<?= urlencode($voltar) ?>">Criar conta</a>
      </p>
    </div>
  </div>
</section>

<?php include 'includes/rodape.php'; ?>
