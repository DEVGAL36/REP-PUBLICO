<?php
// Controller da conta: sessão, cadastro, login (com limite de tentativas) e sair.

class ContaController extends Controller
{
    // GET sessao -> quem está logado e quantos itens há no carrinho
    public function sessao(): Resposta
    {
        return new Resposta($this->dadosDaSessao());
    }

    // POST cadastro { nome, email, senha, confirmar } -> cria a conta e já entra
    public function cadastrar(): Resposta
    {
        $usuario = (new Usuario($this->pdo))->cadastrar(
            $this->requisicao->texto('nome'),
            $this->requisicao->texto('email'),
            (string) ($this->requisicao->dados['senha'] ?? ''),
            (string) ($this->requisicao->dados['confirmar'] ?? '')
        );
        $this->entrar($usuario);
        return new Resposta($this->dadosDaSessao(), 201);
    }

    // POST login { email, senha }
    public function entrarNaConta(): Resposta
    {
        $email = Usuario::normalizarEmail($this->requisicao->texto('email'));
        $senha = (string) ($this->requisicao->dados['senha'] ?? '');
        $ip = $this->requisicao->ip;

        $tentativas = new TentativaLogin($this->pdo);
        if ($tentativas->bloqueado($email, $ip)) {
            throw new ErroApi('Muitas tentativas erradas. Espere ' . TentativaLogin::MINUTOS_BLOQUEIO . ' minutos e tente de novo.', 429);
        }

        $usuario = (new Usuario($this->pdo))->autenticar($email, $senha);
        if (!$usuario) {
            $tentativas->anotar($email, $ip);
            throw new ErroApi('E-mail ou senha incorretos.', 401);
        }

        $tentativas->limpar($email, $ip);
        $this->entrar($usuario);
        return new Resposta($this->dadosDaSessao());
    }

    // POST sair -> apaga os dados da sessão (login e carrinho)
    public function sair(): Resposta
    {
        $_SESSION = [];
        session_destroy();
        return new Resposta(['ok' => true]);
    }

    // Troca o id da sessão (evita roubo de sessão) e guarda o usuário
    private function entrar(array $usuario): void
    {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_admin'] = (int) $usuario['admin'];
    }
}
