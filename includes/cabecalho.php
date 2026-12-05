<?php
// Cabeçalho de todas as páginas.
// Antes de incluir, a página pode definir $titulo e $raiz ('' na raiz, '../' na pasta admin).
$titulo = $titulo ?? 'Seu Cupcake';
$raiz = $raiz ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Seu Cupcake: confeitaria artesanal com cupcakes feitos todos os dias. Peça pelo site.">
  <title><?= e($titulo) ?> | Seu Cupcake</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@300;400;500;600;700&family=Yellowtail&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= $raiz ?>css/style.css">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Ctext y=%27.9em%27 font-size=%2790%27%3E%F0%9F%A7%81%3C/text%3E%3C/svg%3E">
</head>
<body>

  <header class="header">
    <div class="container header-inner">
      <a href="<?= $raiz ?>index.php" class="logo">
        <div class="logo-icon"><i class="fa-solid fa-cake-candles"></i></div>
        <div class="logo-text">
          <strong>SEU CUPCAKE</strong>
          <span>Dark Gourmet</span>
        </div>
      </a>

      <nav class="nav-menu" id="navMenu">
        <a href="<?= $raiz ?>index.php" class="nav-link">Início</a>
        <a href="<?= $raiz ?>index.php#cardapio" class="nav-link">Cardápio</a>
        <a href="<?= $raiz ?>index.php#sobre" class="nav-link">Sobre</a>
        <a href="<?= $raiz ?>index.php#contato" class="nav-link">Contato</a>
        <?php if (usuario_logado()): ?>
          <a href="<?= $raiz ?>meus-pedidos.php" class="nav-link">Meus pedidos</a>
          <?php if (usuario_admin()): ?>
            <a href="<?= $raiz ?>admin/index.php" class="nav-link">Admin</a>
          <?php endif; ?>
          <a href="<?= $raiz ?>sair.php" class="nav-link">Sair</a>
        <?php else: ?>
          <a href="<?= $raiz ?>login.php" class="nav-link">Entrar</a>
        <?php endif; ?>
      </nav>

      <div class="header-actions">
        <a href="<?= $raiz ?>carrinho.php" class="cart-pill" aria-label="Carrinho com <?= quantidade_no_carrinho() ?> itens">
          <i class="fa-solid fa-bag-shopping"></i>
          <span><?= quantidade_no_carrinho() ?></span>
        </a>
        <button class="mobile-toggle" id="mobileToggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="navMenu">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <main>
