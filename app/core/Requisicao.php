<?php
// Requisição recebida: o método (GET/POST), os dados enviados em JSON e o IP de quem pediu.

class Requisicao
{
    public $metodo;
    public $dados;
    public $ip;

    public function __construct(string $metodo, array $dados = [], string $ip = '')
    {
        $this->metodo = $metodo;
        $this->dados = $dados;
        $this->ip = $ip;
    }

    // Monta a requisição atual a partir do que o PHP recebeu
    public static function atual(): Requisicao
    {
        $dados = json_decode((string) file_get_contents('php://input'), true);
        return new Requisicao(
            $_SERVER['REQUEST_METHOD'] ?? 'GET',
            is_array($dados) ? $dados : [],
            $_SERVER['REMOTE_ADDR'] ?? ''
        );
    }

    // Lê um campo de texto enviado (sem espaços nas pontas)
    public function texto(string $campo): string
    {
        $valor = $this->dados[$campo] ?? '';
        return is_scalar($valor) ? trim((string) $valor) : '';
    }

    // Lê um campo numérico inteiro enviado
    public function inteiro(string $campo): int
    {
        $valor = $this->dados[$campo] ?? 0;
        return is_numeric($valor) ? (int) $valor : 0;
    }
}
