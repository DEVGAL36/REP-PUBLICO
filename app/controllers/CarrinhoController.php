<?php
// Controller do carrinho: ver, adicionar, mudar quantidade e remover.

class CarrinhoController extends Controller
{
    // GET carrinho -> { itens, total, quantidade }
    public function ver(): Resposta
    {
        return new Resposta($this->carrinho()->conteudo());
    }

    // POST carrinho { acao: "adicionar" | "atualizar" | "remover", id, quantidade }
    public function alterar(): Resposta
    {
        $carrinho = $this->carrinho();
        $acao = $this->requisicao->texto('acao');
        $id = $this->requisicao->inteiro('id');

        if ($acao == 'adicionar') {
            $carrinho->adicionar($id);
        } elseif ($acao == 'atualizar') {
            $carrinho->atualizar($id, $this->requisicao->inteiro('quantidade'));
        } elseif ($acao == 'remover') {
            $carrinho->remover($id);
        } else {
            throw new ErroApi('Ação inválida.');
        }

        return new Resposta($carrinho->conteudo());
    }
}
