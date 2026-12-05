<?php
// Model do carrinho. Os itens ficam na sessão do visitante: [id do produto => quantidade].
// O preço nunca vem do navegador: é sempre lido do banco.

class Carrinho
{
    const MAXIMO_POR_ITEM = 20;

    private $produtos;
    private $itens;

    // $itens é a lista guardada na sessão (passada por referência: o que mudar aqui muda na sessão)
    public function __construct(PDO $pdo, array &$itens)
    {
        $this->produtos = new Produto($pdo);
        $this->itens = &$itens;
    }

    public function adicionar(int $id): void
    {
        // Só adiciona se o cupcake existe e está ativo
        if (!$this->produtos->buscarAtivo($id)) {
            throw new ErroApi('Este cupcake não está disponível.', 404);
        }
        $atual = $this->itens[$id] ?? 0;
        $this->itens[$id] = min($atual + 1, self::MAXIMO_POR_ITEM);
    }

    // Quantidade sempre entre 1 e 20
    public function atualizar(int $id, int $quantidade): void
    {
        if (isset($this->itens[$id])) {
            $this->itens[$id] = max(1, min($quantidade, self::MAXIMO_POR_ITEM));
        }
    }

    public function remover(int $id): void
    {
        unset($this->itens[$id]);
    }

    public function esvaziar(): void
    {
        $this->itens = [];
    }

    // Itens com nome, preço e subtotal, o total e a quantidade de cupcakes.
    // Cupcake apagado ou desativado sai do carrinho.
    public function conteudo(): array
    {
        $lista = [];
        $total = 0;

        foreach ($this->itens as $id => $quantidade) {
            $produto = $this->produtos->buscarAtivo((int) $id);
            if (!$produto) {
                unset($this->itens[$id]);
                continue;
            }
            $produto['quantidade'] = $quantidade;
            $produto['subtotal'] = $produto['preco'] * $quantidade;
            $total += $produto['subtotal'];
            $lista[] = $produto;
        }

        return ['itens' => $lista, 'total' => round($total, 2), 'quantidade' => array_sum($this->itens)];
    }
}
