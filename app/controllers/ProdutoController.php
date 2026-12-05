<?php
// Controller do cardápio (público) e do cadastro de cupcakes (admin).

class ProdutoController extends Controller
{
    // GET produtos -> cupcakes ativos do cardápio
    public function cardapio(): Resposta
    {
        return new Resposta((new Produto($this->pdo))->listarAtivos());
    }

    // GET admin/produtos -> todos os cupcakes (ativos e inativos)
    public function listarTodos(): Resposta
    {
        $this->exigirAdmin();
        return new Resposta((new Produto($this->pdo))->listarTodos());
    }

    // POST admin/produtos { acao: "salvar", id, nome, descricao, preco, imagem }
    //                     { acao: "alternar", id }
    public function alterar(): Resposta
    {
        $this->exigirAdmin();
        $produto = new Produto($this->pdo);
        $acao = $this->requisicao->texto('acao');
        $id = $this->requisicao->inteiro('id');

        if ($acao == 'salvar') {
            $mensagem = $produto->salvar(
                $id,
                $this->requisicao->texto('nome'),
                $this->requisicao->texto('descricao'),
                $this->requisicao->texto('preco'),
                $this->requisicao->texto('imagem')
            );
            return new Resposta(['ok' => true, 'mensagem' => $mensagem], $id == 0 ? 201 : 200);
        }

        if ($acao == 'alternar') {
            $produto->alternar($id);
            return new Resposta(['ok' => true, 'mensagem' => 'Situação do cupcake alterada.']);
        }

        throw new ErroApi('Ação inválida.');
    }
}
