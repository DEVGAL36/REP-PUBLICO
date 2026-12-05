<?php
// Model do pedido: finalizar a compra, listar pedidos e mudar o status.

class Pedido
{
    // Situações possíveis de um pedido
    const STATUS = ['Recebido', 'Em preparo', 'Saiu para entrega', 'Entregue', 'Cancelado'];

    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Grava o pedido com os itens do carrinho ($conteudo = Carrinho::conteudo()). Devolve o número do pedido.
    public function criar(int $usuarioId, string $telefone, string $endereco, array $conteudo): int
    {
        $telefone = trim($telefone);
        $endereco = trim($endereco);

        if (count($conteudo['itens']) == 0) {
            throw new ErroApi('Seu carrinho está vazio.');
        }
        if ($telefone == '' || $endereco == '') {
            throw new ErroApi('Preencha o telefone e o endereço de entrega.');
        }

        // Pedido e itens são gravados juntos: se der erro no meio, nada fica gravado
        $this->pdo->beginTransaction();
        try {
            $sql = $this->pdo->prepare('INSERT INTO pedidos (usuario_id, data, telefone, endereco, total, status) VALUES (?, ?, ?, ?, ?, ?)');
            $sql->execute([$usuarioId, date('Y-m-d H:i:s'), $telefone, $endereco, $conteudo['total'], 'Recebido']);
            $pedidoId = (int) $this->pdo->lastInsertId();

            // O preço de cada item é o do banco no momento da compra
            $sql = $this->pdo->prepare('INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco) VALUES (?, ?, ?, ?)');
            foreach ($conteudo['itens'] as $item) {
                $sql->execute([$pedidoId, $item['id'], $item['quantidade'], $item['preco']]);
            }

            $this->pdo->commit();
        } catch (Throwable $erro) {
            $this->pdo->rollBack();
            throw $erro;
        }

        return $pedidoId;
    }

    // Pedidos de um cliente, do mais novo para o mais antigo, com os itens
    public function listarDoUsuario(int $usuarioId): array
    {
        $sql = $this->pdo->prepare('SELECT id, data, endereco, total, status FROM pedidos WHERE usuario_id = ? ORDER BY id DESC');
        $sql->execute([$usuarioId]);
        return $this->comItens($sql->fetchAll());
    }

    // Todos os pedidos com o nome do cliente (painel do admin)
    public function listarTodos(): array
    {
        $pedidos = $this->pdo->query('SELECT pedidos.id, pedidos.data, pedidos.telefone, pedidos.endereco,
                                             pedidos.total, pedidos.status, usuarios.nome AS cliente
                                      FROM pedidos
                                      JOIN usuarios ON usuarios.id = pedidos.usuario_id
                                      ORDER BY pedidos.id DESC')->fetchAll();
        return $this->comItens($pedidos);
    }

    public function mudarStatus(int $id, string $status): void
    {
        if (!in_array($status, self::STATUS, true)) {
            throw new ErroApi('Status inválido.');
        }
        $sql = $this->pdo->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
        $sql->execute([$status, $id]);
        // Nenhuma linha mudou: o pedido não existe
        if ($sql->rowCount() == 0) {
            throw new ErroApi('Pedido não encontrado.', 404);
        }
    }

    // Junta os itens (nome, quantidade e preço) em cada pedido
    private function comItens(array $pedidos): array
    {
        $sql = $this->pdo->prepare('SELECT itens_pedido.quantidade, itens_pedido.preco, produtos.nome
                                    FROM itens_pedido
                                    JOIN produtos ON produtos.id = itens_pedido.produto_id
                                    WHERE itens_pedido.pedido_id = ?');
        foreach ($pedidos as &$pedido) {
            $sql->execute([$pedido['id']]);
            $pedido['id'] = (int) $pedido['id'];
            $pedido['total'] = (float) $pedido['total'];
            $pedido['itens'] = [];
            foreach ($sql->fetchAll() as $item) {
                $pedido['itens'][] = [
                    'nome' => $item['nome'],
                    'quantidade' => (int) $item['quantidade'],
                    'preco' => (float) $item['preco'],
                ];
            }
        }
        unset($pedido);
        return $pedidos;
    }
}
