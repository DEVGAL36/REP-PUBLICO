<?php
// Controller dos pedidos: finalizar e "meus pedidos" (cliente), listar e mudar status (admin).

class PedidoController extends Controller
{
    // GET pedidos -> pedidos do cliente logado
    public function meusPedidos(): Resposta
    {
        $this->exigirLogin();
        return new Resposta((new Pedido($this->pdo))->listarDoUsuario($_SESSION['usuario_id']));
    }

    // POST pedidos { telefone, endereco } -> grava o pedido com o carrinho e esvazia o carrinho
    public function finalizar(): Resposta
    {
        $this->exigirLogin();
        $carrinho = $this->carrinho();

        $id = (new Pedido($this->pdo))->criar(
            $_SESSION['usuario_id'],
            $this->requisicao->texto('telefone'),
            $this->requisicao->texto('endereco'),
            $carrinho->conteudo()
        );

        $carrinho->esvaziar();
        return new Resposta(['id' => $id], 201);
    }

    // GET admin/pedidos -> todos os pedidos e a lista de status
    public function listarTodos(): Resposta
    {
        $this->exigirAdmin();
        return new Resposta(['pedidos' => (new Pedido($this->pdo))->listarTodos(), 'status' => Pedido::STATUS]);
    }

    // POST admin/pedidos { id, status }
    public function mudarStatus(): Resposta
    {
        $this->exigirAdmin();
        $id = $this->requisicao->inteiro('id');
        $status = $this->requisicao->texto('status');

        (new Pedido($this->pdo))->mudarStatus($id, $status);
        return new Resposta(['ok' => true, 'mensagem' => 'Pedido nº ' . $id . ' atualizado para "' . $status . '".']);
    }
}
