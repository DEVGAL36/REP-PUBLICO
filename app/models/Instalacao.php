<?php
// Model da instalação: cria as tabelas, os cupcakes iniciais e a conta do administrador.
// Pode rodar mais de uma vez sem duplicar nada.

class Instalacao
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Cria tudo e devolve quantos cupcakes há no cardápio
    public function executar(): int
    {
        $this->criarTabelas();
        $this->cadastrarCupcakes();
        $this->cadastrarAdmin();
        return (int) $this->pdo->query('SELECT COUNT(*) FROM produtos')->fetchColumn();
    }

    private function criarTabelas(): void
    {
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS usuarios (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            senha TEXT NOT NULL,
            admin INTEGER NOT NULL DEFAULT 0 CHECK (admin IN (0, 1))
        )');

        $this->pdo->exec('CREATE TABLE IF NOT EXISTS produtos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL,
            descricao TEXT,
            preco REAL NOT NULL CHECK (preco > 0),
            imagem TEXT,
            ativo INTEGER NOT NULL DEFAULT 1 CHECK (ativo IN (0, 1))
        )');

        $this->pdo->exec('CREATE TABLE IF NOT EXISTS pedidos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            usuario_id INTEGER NOT NULL REFERENCES usuarios(id),
            data TEXT NOT NULL,
            telefone TEXT NOT NULL,
            endereco TEXT NOT NULL,
            total REAL NOT NULL,
            status TEXT NOT NULL
        )');

        $this->pdo->exec('CREATE TABLE IF NOT EXISTS itens_pedido (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            pedido_id INTEGER NOT NULL REFERENCES pedidos(id),
            produto_id INTEGER NOT NULL REFERENCES produtos(id),
            quantidade INTEGER NOT NULL CHECK (quantidade BETWEEN 1 AND 20),
            preco REAL NOT NULL
        )');

        TentativaLogin::criarTabela($this->pdo);
    }

    // Os 5 cupcakes do cardápio (só se o cardápio estiver vazio)
    private function cadastrarCupcakes(): void
    {
        $quantidade = (int) $this->pdo->query('SELECT COUNT(*) FROM produtos')->fetchColumn();
        if ($quantidade > 0) {
            return;
        }

        $cupcakes = [
            ['Red Velvet Imperial', 'Massa red velvet com toque de cacau, geleia de framboesa e cobertura de cream cheese.', 14.90, 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=800&q=80'],
            ['Belga 70% Trufado', 'Massa de chocolate, recheio de ganache meio amargo e raspas de chocolate belga.', 15.90, 'https://images.unsplash.com/photo-1550617931-e17a7b70dce2?auto=format&fit=crop&w=800&q=80'],
            ['Ouro & Caramelo Salgado', 'Massa de baunilha, recheio de caramelo com flor de sal e buttercream de caramelo.', 13.90, 'https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=800&q=80'],
            ['Pistache Siciliano', 'Massa amanteigada, recheio crocante de pistache e cobertura cremosa de pistache.', 15.90, 'https://images.unsplash.com/photo-1587668178277-295251f900ce?auto=format&fit=crop&w=800&q=80'],
            ['Bosque Rubi & Chantilly', 'Massa de amêndoas, compota de frutas vermelhas e chantilly de baunilha.', 12.50, 'https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=800&q=80'],
        ];

        $sql = $this->pdo->prepare('INSERT INTO produtos (nome, descricao, preco, imagem) VALUES (?, ?, ?, ?)');
        foreach ($cupcakes as $cupcake) {
            $sql->execute($cupcake);
        }
    }

    // Conta do administrador (só se ainda não existir). Senha só para teste: admin123
    private function cadastrarAdmin(): void
    {
        $sql = $this->pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $sql->execute(['admin@seucupcake.com']);
        if ($sql->fetch()) {
            return;
        }
        $sql = $this->pdo->prepare('INSERT INTO usuarios (nome, email, senha, admin) VALUES (?, ?, ?, 1)');
        $sql->execute(['Administrador', 'admin@seucupcake.com', password_hash('admin123', PASSWORD_DEFAULT)]);
    }
}
