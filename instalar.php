<?php
// Instalador: cria as tabelas, os cupcakes e a conta do administrador.
// Pode rodar mais de uma vez sem duplicar nada.
require 'includes/conexao.php';

// Tabelas
$pdo->exec('CREATE TABLE IF NOT EXISTS usuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    senha TEXT NOT NULL,
    admin INTEGER NOT NULL DEFAULT 0
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS produtos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    descricao TEXT,
    preco REAL NOT NULL,
    imagem TEXT,
    ativo INTEGER NOT NULL DEFAULT 1
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS pedidos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario_id INTEGER NOT NULL REFERENCES usuarios(id),
    data TEXT NOT NULL,
    telefone TEXT NOT NULL,
    endereco TEXT NOT NULL,
    total REAL NOT NULL,
    status TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS itens_pedido (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pedido_id INTEGER NOT NULL REFERENCES pedidos(id),
    produto_id INTEGER NOT NULL REFERENCES produtos(id),
    quantidade INTEGER NOT NULL,
    preco REAL NOT NULL
)');

// Cupcakes iniciais (só se o cardápio estiver vazio)
$quantidade = $pdo->query('SELECT COUNT(*) FROM produtos')->fetchColumn();
if ($quantidade == 0) {
    $cupcakes = [
        ['Red Velvet Imperial', 'Massa red velvet com toque de cacau, geleia de framboesa e cobertura de cream cheese.', 14.90, 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=800&q=80'],
        ['Belga 70% Trufado', 'Massa de chocolate, recheio de ganache meio amargo e raspas de chocolate belga.', 15.90, 'https://images.unsplash.com/photo-1550617931-e17a7b70dce2?auto=format&fit=crop&w=800&q=80'],
        ['Ouro & Caramelo Salgado', 'Massa de baunilha, recheio de caramelo com flor de sal e buttercream de caramelo.', 13.90, 'https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=800&q=80'],
        ['Pistache Siciliano', 'Massa amanteigada, recheio crocante de pistache e cobertura cremosa de pistache.', 15.90, 'https://images.unsplash.com/photo-1587668178277-295251f900ce?auto=format&fit=crop&w=800&q=80'],
        ['Bosque Rubi & Chantilly', 'Massa de amêndoas, compota de frutas vermelhas e chantilly de baunilha.', 12.50, 'https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=800&q=80'],
    ];

    $sql = $pdo->prepare('INSERT INTO produtos (nome, descricao, preco, imagem) VALUES (?, ?, ?, ?)');
    foreach ($cupcakes as $cupcake) {
        $sql->execute($cupcake);
    }
}

// Conta do administrador (só se ainda não existir)
$sql = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
$sql->execute(['admin@seucupcake.com']);
if (!$sql->fetch()) {
    $sql = $pdo->prepare('INSERT INTO usuarios (nome, email, senha, admin) VALUES (?, ?, ?, 1)');
    $sql->execute(['Administrador', 'admin@seucupcake.com', password_hash('admin123', PASSWORD_DEFAULT)]);
}

$total_produtos = $pdo->query('SELECT COUNT(*) FROM produtos')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Instalação | Seu Cupcake</title>
</head>
<body style="font-family: sans-serif; background: #0A0A0A; color: #fff; padding: 40px;">
  <h1>Instalação concluída</h1>
  <p><?= $total_produtos ?> cupcakes no cardápio.</p>
  <p>Conta do administrador: <strong>admin@seucupcake.com</strong> / senha <strong>admin123</strong></p>
  <p><a href="index.php" style="color: #FFD700;">Ir para o site</a></p>
</body>
</html>
