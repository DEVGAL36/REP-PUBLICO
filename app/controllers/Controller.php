<?php
// Base de todos os controllers: guarda a conexão e a requisição
// e tem as conferências de login usadas em vários lugares.

class Controller
{
    protected $pdo;
    protected $requisicao;

    public function __construct(PDO $pdo, Requisicao $requisicao)
    {
        $this->pdo = $pdo;
        $this->requisicao = $requisicao;
    }

    // Carrinho guardado na sessão do visitante
    protected function carrinho(): Carrinho
    {
        if (!isset($_SESSION['carrinho']) || !is_array($_SESSION['carrinho'])) {
            $_SESSION['carrinho'] = [];
        }
        return new Carrinho($this->pdo, $_SESSION['carrinho']);
    }

    protected function usuarioLogado(): bool
    {
        return isset($_SESSION['usuario_id']);
    }

    protected function usuarioAdmin(): bool
    {
        return !empty($_SESSION['usuario_admin']);
    }

    // Recusa quem ainda não entrou na conta (o JavaScript manda para o login)
    protected function exigirLogin(): void
    {
        if (!$this->usuarioLogado()) {
            throw new ErroApi('Entre na sua conta para continuar.', 401);
        }
    }

    // Só o administrador passa
    protected function exigirAdmin(): void
    {
        $this->exigirLogin();
        if (!$this->usuarioAdmin()) {
            throw new ErroApi('Área só para o administrador.', 403);
        }
    }

    // Dados que o cabeçalho do site precisa (nome, se é admin, número na sacola)
    protected function dadosDaSessao(): array
    {
        return [
            'logado' => $this->usuarioLogado(),
            'nome' => $_SESSION['usuario_nome'] ?? '',
            'admin' => $this->usuarioAdmin(),
            'carrinho' => $this->carrinho()->conteudo()['quantidade'],
        ];
    }
}
