<?php
// Resposta da API: os dados e o código HTTP (200 ok, 201 criado, 400 erro...).
// Os controllers devolvem uma Resposta; o roteador envia em JSON.

class Resposta
{
    public $dados;
    public $codigo;

    public function __construct($dados, int $codigo = 200)
    {
        $this->dados = $dados;
        $this->codigo = $codigo;
    }

    // Envia para o navegador em JSON
    public function enviar(): void
    {
        http_response_code($this->codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->dados, JSON_UNESCAPED_UNICODE);
    }
}
