<?php
// Controller da instalação (chamado pela página instalar.html).

class InstalacaoController extends Controller
{
    // POST instalar -> cria tabelas, cupcakes e conta do admin
    public function instalar(): Resposta
    {
        $produtos = (new Instalacao($this->pdo))->executar();
        return new Resposta(['ok' => true, 'produtos' => $produtos]);
    }
}
