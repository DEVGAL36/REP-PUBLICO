<?php
// Model do usuário (cliente ou administrador): cadastro e login.

class Usuario
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // E-mail sempre em minúsculas, para "Ana@x.com" e "ana@x.com" serem a mesma conta
    public static function normalizarEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    // Regras do cadastro. Devolve a mensagem de erro, ou '' se estiver tudo certo.
    public static function validarCadastro(string $nome, string $email, string $senha, string $confirmar): string
    {
        if ($nome == '' || $email == '' || $senha == '') {
            return 'Preencha todos os campos.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Digite um e-mail válido.';
        }
        if (strlen($senha) < 6) {
            return 'A senha precisa ter pelo menos 6 caracteres.';
        }
        if ($senha !== $confirmar) {
            return 'As senhas não são iguais.';
        }
        return '';
    }

    public function buscarPorEmail(string $email): ?array
    {
        $sql = $this->pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
        $sql->execute([self::normalizarEmail($email)]);
        $usuario = $sql->fetch();
        return $usuario ?: null;
    }

    // Cria a conta de cliente (senha criptografada) e devolve o usuário criado
    public function cadastrar(string $nome, string $email, string $senha, string $confirmar): array
    {
        $nome = trim($nome);
        $email = self::normalizarEmail($email);

        $erro = self::validarCadastro($nome, $email, $senha, $confirmar);
        if ($erro != '') {
            throw new ErroApi($erro);
        }
        if ($this->buscarPorEmail($email)) {
            throw new ErroApi('Este e-mail já está cadastrado.', 409);
        }

        $sql = $this->pdo->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
        $sql->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);

        return ['id' => (int) $this->pdo->lastInsertId(), 'nome' => $nome, 'email' => $email, 'admin' => 0];
    }

    // Confere e-mail e senha. Devolve o usuário ou null se estiver errado.
    public function autenticar(string $email, string $senha): ?array
    {
        $usuario = $this->buscarPorEmail($email);
        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            return null;
        }
        return $usuario;
    }
}
