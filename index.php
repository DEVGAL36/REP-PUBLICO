<?php
// Página inicial: banner, diferenciais, cardápio (vindo do banco), sobre e contato.
require 'includes/conexao.php';

// Busca os cupcakes ativos para montar o cardápio
$produtos = $pdo->query('SELECT * FROM produtos WHERE ativo = 1 ORDER BY id')->fetchAll();

// Tira do carrinho os cupcakes que o admin desativou (para o número no topo ficar certo)
itens_do_carrinho($pdo);

$titulo = 'Confeitaria Artesanal';
include 'includes/cabecalho.php';
?>

<!-- BANNER -->
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <div class="hero-badge">
        <i class="fa-solid fa-crown"></i> Confeitaria Artesanal
      </div>
      <h1>O Pecado Mais <span>Irresistível</span> em Cada Mordida</h1>
      <p>
        Cupcakes feitos todos os dias, com massa fofinha, recheio generoso e coberturas cremosas.
        Escolha os seus sabores e receba em casa.
      </p>
      <div class="hero-buttons">
        <a href="#cardapio" class="btn btn-primary"><i class="fa-solid fa-utensils"></i> Ver Cardápio</a>
        <a href="carrinho.php" class="btn btn-outline"><i class="fa-solid fa-bag-shopping"></i> Meu Carrinho</a>
      </div>
    </div>
  </div>
</section>

<!-- DIFERENCIAIS -->
<section class="differentials">
  <div class="container">
    <div class="section-header">
      <span class="script-accent">Capricho em cada detalhe</span>
      <h2>Por que o Seu Cupcake?</h2>
    </div>

    <div class="diff-grid">
      <div class="diff-card">
        <div class="diff-icon"><i class="fa-solid fa-clock"></i></div>
        <h3>Feito na Hora</h3>
        <p>Assamos pequenas fornadas ao longo do dia para o cupcake chegar sempre fresquinho.</p>
      </div>

      <div class="diff-card">
        <div class="diff-icon"><i class="fa-solid fa-book-open"></i></div>
        <h3>Receitas da Casa</h3>
        <p>Massas e recheios criados pela nossa confeitaria e testados até ficarem do jeito certo.</p>
      </div>

      <div class="diff-card">
        <div class="diff-icon"><i class="fa-solid fa-leaf"></i></div>
        <h3>Ingredientes Selecionados</h3>
        <p>Chocolate de verdade, manteiga, frutas frescas e baunilha natural. Nada de atalhos.</p>
      </div>
    </div>
  </div>
</section>

<!-- CARDÁPIO -->
<section id="cardapio" class="menu-section">
  <div class="container">
    <div class="section-header">
      <span class="script-accent">Coleção da Casa</span>
      <h2>Nosso Cardápio</h2>
      <p>Escolha seus sabores e adicione ao carrinho.</p>
    </div>

    <?php if (isset($_GET['adicionado'])): ?>
      <div class="alerta alerta-sucesso">
        Cupcake adicionado ao carrinho! <a href="carrinho.php">Ver carrinho</a>
      </div>
    <?php endif; ?>

    <?php if (count($produtos) == 0): ?>
      <p class="vazio">Nenhum cupcake disponível no momento.</p>
    <?php endif; ?>

    <div class="menu-grid">
      <?php foreach ($produtos as $produto): ?>
        <article class="cupcake-card">
          <div class="card-img-wrap">
            <span class="price-badge"><?= dinheiro($produto['preco']) ?></span>
            <img src="<?= e($produto['imagem']) ?>" alt="<?= e($produto['nome']) ?>" loading="lazy">
          </div>
          <div class="card-body">
            <h3><?= e($produto['nome']) ?></h3>
            <p><?= e($produto['descricao']) ?></p>
            <form method="post" action="carrinho.php">
              <input type="hidden" name="acao" value="adicionar">
              <input type="hidden" name="id" value="<?= $produto['id'] ?>">
              <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Adicionar
              </button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SOBRE -->
<section id="sobre" class="about-section">
  <div class="container">
    <div class="about-split">
      <div class="chef-frame">
        <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=900&q=80" alt="Confeiteira preparando cupcakes" loading="lazy">
        <div class="since-badge">
          <span>Tradição</span>
          <strong>Desde 1985</strong>
        </div>
      </div>

      <div class="about-text">
        <span class="script-accent">Nossa História</span>
        <h2>Quatro Décadas de Confeitaria</h2>
        <p>
          Fundada em 1985 como uma pequena confeitaria de família, a <strong>SEU CUPCAKE</strong>
          transformou o bolinho individual em um doce especial para qualquer momento do dia.
        </p>
        <p>
          Cada sabor nasce na nossa cozinha: testamos massa, recheio e cobertura até chegar
          no equilíbrio certo entre doçura e sabor.
        </p>

        <div class="stats-grid">
          <div class="stat-item">
            <strong>+50k</strong>
            <span>Cupcakes vendidos</span>
          </div>
          <div class="stat-item">
            <strong>4.9 <i class="fa-solid fa-star" style="font-size: 1.4rem;"></i></strong>
            <span>Avaliação média</span>
          </div>
          <div class="stat-item">
            <strong>40 anos</strong>
            <span>De história</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTATO -->
<section id="contato" class="contact-section">
  <div class="container">
    <div class="section-header">
      <span class="script-accent">Visite nossa loja</span>
      <h2>Contato</h2>
    </div>

    <div class="contact-grid">
      <div class="contact-card">
        <i class="fa-solid fa-location-dot"></i>
        <h3>Endereço</h3>
        <p>Alameda Lorena, 1420 — Jardins<br>São Paulo, SP</p>
      </div>

      <div class="contact-card">
        <i class="fa-solid fa-phone-volume"></i>
        <h3>Telefone</h3>
        <p>(11) 3088-1985</p>
      </div>

      <div class="contact-card">
        <i class="fa-solid fa-clock"></i>
        <h3>Horários</h3>
        <p>Terça a domingo: 12h às 22h<br>Segunda-feira: fechado</p>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/rodape.php'; ?>
