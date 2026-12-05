<?php
use PHPUnit\Framework\TestCase;

// Testes do Model Pedido: gravar o pedido, regras de entrega e status.
class PedidoTest extends TestCase
{
    private PDO $pdo;
    private Pedido $pedidos;
    private int $clienteId;

    protected function setUp(): void
    {
        $this->pdo = bancoDeTeste();
        $this->pedidos = new Pedido($this->pdo);
        $cliente = (new Usuario($this->pdo))->cadastrar('Ana', 'ana@teste.com', '123456', '123456');
        $this->clienteId = $cliente['id'];
    }

    // Monta o conteúdo de um carrinho com 2 cupcakes do id 1
    private function carrinhoCheio(): array
    {
        $itens = [];
        $carrinho = new Carrinho($this->pdo, $itens);
        $carrinho->adicionar(1);
        $carrinho->adicionar(1);
        return $carrinho->conteudo();
    }

    public function testCriarPedidoGravaItensETotal(): void
    {
        $id = $this->pedidos->criar($this->clienteId, '11 99999-0000', 'Rua A, 10', $this->carrinhoCheio());
        $this->assertSame(1, $id);

        $lista = $this->pedidos->listarDoUsuario($this->clienteId);
        $this->assertCount(1, $lista);
        $this->assertSame('Recebido', $lista[0]['status']);
        $this->assertEqualsWithDelta(29.80, $lista[0]['total'], 0.001);
        $this->assertSame(2, (int) $lista[0]['itens'][0]['quantidade']);
    }

    public function testCarrinhoVazioERecusado(): void
    {
        $this->expectException(ErroApi::class);
        $this->expectExceptionMessage('Seu carrinho está vazio.');
        $this->pedidos->criar($this->clienteId, '11 99999-0000', 'Rua A, 10', ['itens' => [], 'total' => 0, 'quantidade' => 0]);
    }

    public function testSemEnderecoERecusado(): void
    {
        $this->expectException(ErroApi::class);
        $this->expectExceptionMessage('Preencha o telefone e o endereço de entrega.');
        $this->pedidos->criar($this->clienteId, '11 99999-0000', '', $this->carrinhoCheio());
    }

    public function testAdminVeNomeDoCliente(): void
    {
        $this->pedidos->criar($this->clienteId, '11 99999-0000', 'Rua A, 10', $this->carrinhoCheio());
        $this->assertSame('Ana', $this->pedidos->listarTodos()[0]['cliente']);
    }

    public function testMudarStatus(): void
    {
        $id = $this->pedidos->criar($this->clienteId, '11 99999-0000', 'Rua A, 10', $this->carrinhoCheio());
        $this->pedidos->mudarStatus($id, 'Em preparo');
        $this->assertSame('Em preparo', $this->pedidos->listarDoUsuario($this->clienteId)[0]['status']);
    }

    public function testStatusInvalidoERecusado(): void
    {
        $id = $this->pedidos->criar($this->clienteId, '11 99999-0000', 'Rua A, 10', $this->carrinhoCheio());
        $this->expectException(ErroApi::class);
        $this->expectExceptionCode(400);
        $this->pedidos->mudarStatus($id, 'Voando');
    }

    public function testPedidoInexistenteDa404(): void
    {
        $this->expectException(ErroApi::class);
        $this->expectExceptionCode(404);
        $this->pedidos->mudarStatus(999, 'Entregue');
    }
}
