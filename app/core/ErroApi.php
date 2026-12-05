<?php
// Erro que vira resposta para o usuário: guarda a mensagem e o código HTTP.
// Ex.: throw new ErroApi('Pedido não encontrado.', 404);
// O roteador (api/index.php) pega esse erro e devolve { "erro": "mensagem" }.

class ErroApi extends Exception
{
    public function __construct(string $mensagem, int $codigo = 400)
    {
        parent::__construct($mensagem, $codigo);
    }
}
