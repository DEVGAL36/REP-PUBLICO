<?php
// Model das tentativas de login: depois de 5 senhas erradas seguidas (mesmo e-mail e
// mesmo computador), o login fica bloqueado por 15 minutos.

class TentativaLogin
{
    const LIMITE = 5;
    const MINUTOS_BLOQUEIO = 15;

    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        // Bancos instalados antes desta tabela existir também ganham a proteção
        self::criarTabela($pdo);
    }

    public static function criarTabela(PDO $pdo): void
    {
        $pdo->exec('CREATE TABLE IF NOT EXISTS tentativas_login (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT NOT NULL,
            ip TEXT NOT NULL,
            data TEXT NOT NULL
        )');
    }

    // Verdadeiro se este e-mail, deste IP, errou a senha 5 vezes nos últimos 15 minutos.
    // $agora pode ser informado nos testes (timestamp); o padrão é o horário atual.
    public function bloqueado(string $email, string $ip, ?int $agora = null): bool
    {
        $agora = $agora ?? time();
        $desde = date('Y-m-d H:i:s', $agora - self::MINUTOS_BLOQUEIO * 60);
        $sql = $this->pdo->prepare('SELECT COUNT(*) FROM tentativas_login WHERE email = ? AND ip = ? AND data >= ?');
        $sql->execute([$email, $ip, $desde]);
        return (int) $sql->fetchColumn() >= self::LIMITE;
    }

    // Anota uma senha errada
    public function anotar(string $email, string $ip, ?int $agora = null): void
    {
        $sql = $this->pdo->prepare('INSERT INTO tentativas_login (email, ip, data) VALUES (?, ?, ?)');
        $sql->execute([$email, $ip, date('Y-m-d H:i:s', $agora ?? time())]);
    }

    // Login certo: zera as tentativas deste e-mail neste IP
    public function limpar(string $email, string $ip): void
    {
        $sql = $this->pdo->prepare('DELETE FROM tentativas_login WHERE email = ? AND ip = ?');
        $sql->execute([$email, $ip]);
    }
}
