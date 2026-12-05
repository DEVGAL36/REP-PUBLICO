<?php
// Model do produto (cupcake): cardápio, cadastro, edição e ativar/desativar.
// Cupcakes não são apagados, só desativados, para não quebrar os pedidos antigos.

class Produto
{
    // Foto usada quando o admin não informa uma
    const IMAGEM_PADRAO = 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=800&q=80';

    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Converte o preço digitado em número. Aceita "12,90", "1.234,50" e "12.90".
    // Devolve 0 se o texto não for um número.
    public static function converterPreco(string $texto): float
    {
        $texto = trim($texto);
        if (strpos($texto, ',') !== false) {
            $texto = str_replace(['.', ','], ['', '.'], $texto);
        }
        return is_numeric($texto) ? (float) $texto : 0.0;
    }

    // Regras do cadastro de cupcake. Devolve a mensagem de erro, ou '' se estiver tudo certo.
    public static function validar(string $nome, float $preco, string $imagem): string
    {
        if ($nome == '') {
            return 'O nome é obrigatório.';
        }
        if ($preco <= 0) {
            return 'O preço precisa ser maior que zero.';
        }
        // Só aceita link de foto que comece com http:// ou https://
        if ($imagem != '' && !preg_match('#^https?://#i', $imagem)) {
            return 'O link da foto precisa começar com http:// ou https://';
        }
        return '';
    }

    // Cupcakes ativos, para o cardápio
    public function listarAtivos(): array
    {
        $lista = $this->pdo->query('SELECT id, nome, descricao, preco, imagem FROM produtos WHERE ativo = 1 ORDER BY id')->fetchAll();
        return array_map([self::class, 'paraNumeros'], $lista);
    }

    // Todos os cupcakes, para o painel do admin
    public function listarTodos(): array
    {
        $lista = $this->pdo->query('SELECT * FROM produtos ORDER BY id')->fetchAll();
        return array_map([self::class, 'paraNumeros'], $lista);
    }

    // Um cupcake ativo pelo id (ou null se não existir ou estiver desativado)
    public function buscarAtivo(int $id): ?array
    {
        $sql = $this->pdo->prepare('SELECT id, nome, preco, imagem FROM produtos WHERE id = ? AND ativo = 1');
        $sql->execute([$id]);
        $produto = $sql->fetch();
        return $produto ? self::paraNumeros($produto) : null;
    }

    // Cadastra (id 0) ou edita um cupcake. Devolve a mensagem de sucesso.
    public function salvar(int $id, string $nome, string $descricao, string $textoPreco, string $imagem): string
    {
        $nome = trim($nome);
        $imagem = trim($imagem);
        $preco = self::converterPreco($textoPreco);

        $erro = self::validar($nome, $preco, $imagem);
        if ($erro != '') {
            throw new ErroApi($erro);
        }
        if ($imagem == '') {
            $imagem = self::IMAGEM_PADRAO;
        }

        if ($id == 0) {
            $sql = $this->pdo->prepare('INSERT INTO produtos (nome, descricao, preco, imagem) VALUES (?, ?, ?, ?)');
            $sql->execute([$nome, trim($descricao), $preco, $imagem]);
            return 'Cupcake cadastrado!';
        }

        $sql = $this->pdo->prepare('UPDATE produtos SET nome = ?, descricao = ?, preco = ?, imagem = ? WHERE id = ?');
        $sql->execute([$nome, trim($descricao), $preco, $imagem, $id]);
        if ($sql->rowCount() == 0) {
            throw new ErroApi('Cupcake não encontrado.', 404);
        }
        return 'Cupcake atualizado!';
    }

    // Ativo vira inativo e vice-versa
    public function alternar(int $id): void
    {
        $sql = $this->pdo->prepare('UPDATE produtos SET ativo = 1 - ativo WHERE id = ?');
        $sql->execute([$id]);
        if ($sql->rowCount() == 0) {
            throw new ErroApi('Cupcake não encontrado.', 404);
        }
    }

    // O SQLite devolve tudo como texto; aqui os números voltam a ser números
    private static function paraNumeros(array $produto): array
    {
        $produto['id'] = (int) $produto['id'];
        $produto['preco'] = (float) $produto['preco'];
        if (isset($produto['ativo'])) {
            $produto['ativo'] = (int) $produto['ativo'];
        }
        return $produto;
    }
}
