<?php
use PHPUnit\Framework\TestCase;

// Testes do Model Carrinho: somar itens, limites de quantidade e total.
class CarrinhoTest extends TestCase
{
    private PDO $pdo;
    private array $itens = [];
    private Carrinho $carrinho;

    protected function setUp(): void
    {
        $this->pdo = bancoDeTeste();
        $this->itens = [];
        $this->carrinho = new Carrinho($this->pdo, $this->itens);
    }

    public function testAdicionarSomaQuantidadeETotal(): void
    {
        $this->carrinho->adicionar(1); // 14,90
        $this->carrinho->adicionar(1);
        $this->carrinho->adicionar(2); // 15,90

        $conteudo = $this->carrinho->conteudo();
        $this->assertSame(3, $conteudo['quantidade']);
        $this->assertEqualsWithDelta(45.70, $conteudo['total'], 0.001);
        $this->assertCount(2, $conteudo['itens']);
    }

    public function testCupcakeInexistenteDa404(): void
    {
        $this->expectException(ErroApi::class);
        $this->expectExceptionCode(404);
        $this->carrinho->adicionar(999);
    }

    public function testQuantidadeFicaEntreUmEVinte(): void
    {
        $this->carrinho->adicionar(1);
        $this->carrinho->atualizar(1, 99);
        $this->assertSame(Carrinho::MAXIMO_POR_ITEM, $this->itens[1]);

        $this->carrinho->atualizar(1, -3);
        $this->assertSame(1, $this->itens[1]);
    }

    public function testRemoverEEsvaziar(): void
    {
        $this->carrinho->adicionar(1);
        $this->carrinho->adicionar(2);
        $this->carrinho->remover(2);
        $this->assertSame([1 => 1], $this->itens);

        $this->carrinho->esvaziar();
        $this->assertSame(0, $this->carrinho->conteudo()['quantidade']);
    }

    public function testCupcakeDesativadoSaiDoCarrinho(): void
    {
        $this->carrinho->adicionar(1);
        (new Produto($this->pdo))->alternar(1);

        $conteudo = $this->carrinho->conteudo();
        $this->assertSame(0, $conteudo['quantidade']);
        $this->assertSame([], $conteudo['itens']);
    }
}
