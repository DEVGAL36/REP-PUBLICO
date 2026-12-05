<?php
use PHPUnit\Framework\TestCase;

// Testes do Model Produto: preço digitado, validação e cadastro pelo admin.
class ProdutoTest extends TestCase
{
    private Produto $produtos;

    protected function setUp(): void
    {
        $this->produtos = new Produto(bancoDeTeste());
    }

    public function testConverterPrecoNoFormatoBrasileiro(): void
    {
        $this->assertSame(12.9, Produto::converterPreco('12,90'));
        $this->assertSame(1234.5, Produto::converterPreco('1.234,50'));
        $this->assertSame(12.9, Produto::converterPreco('12.90'));
    }

    public function testPrecoQueNaoENumeroViraZero(): void
    {
        $this->assertSame(0.0, Produto::converterPreco('abc'));
        $this->assertSame(0.0, Produto::converterPreco(''));
    }

    public function testValidar(): void
    {
        $this->assertSame('', Produto::validar('Cupcake', 9.9, ''));
        $this->assertSame('O nome é obrigatório.', Produto::validar('', 9.9, ''));
        $this->assertSame('O preço precisa ser maior que zero.', Produto::validar('Cupcake', 0, ''));
    }

    public function testFotoComJavascriptERecusada(): void
    {
        $this->assertNotSame('', Produto::validar('Cupcake', 9.9, 'javascript:alert(1)'));
        $this->assertSame('', Produto::validar('Cupcake', 9.9, 'https://exemplo.com/foto.jpg'));
    }

    public function testCardapioInstaladoTemCincoCupcakes(): void
    {
        $lista = $this->produtos->listarAtivos();
        $this->assertCount(5, $lista);
        $this->assertSame(14.9, $lista[0]['preco']); // preço sai como número
    }

    public function testCadastrarNovoCupcakeComFotoPadrao(): void
    {
        $mensagem = $this->produtos->salvar(0, 'Cupcake Teste', 'teste', '9,90', '');
        $this->assertSame('Cupcake cadastrado!', $mensagem);

        $todos = $this->produtos->listarTodos();
        $novo = end($todos);
        $this->assertSame('Cupcake Teste', $novo['nome']);
        $this->assertSame(Produto::IMAGEM_PADRAO, $novo['imagem']);
    }

    public function testEditarCupcakeInexistenteDa404(): void
    {
        $this->expectException(ErroApi::class);
        $this->expectExceptionCode(404);
        $this->produtos->salvar(999, 'Fantasma', '', '9,90', '');
    }

    public function testDesativarTiraDoCardapio(): void
    {
        $this->produtos->alternar(1);
        $this->assertNull($this->produtos->buscarAtivo(1));
        $this->assertCount(4, $this->produtos->listarAtivos());

        $this->produtos->alternar(1); // ativa de novo
        $this->assertNotNull($this->produtos->buscarAtivo(1));
    }
}
