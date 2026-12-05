# Seu Cupcake

Site de venda de cupcakes feito como trabalho do curso de Engenharia de Software.

O cliente vê o cardápio, monta o carrinho, cria uma conta e faz o pedido.
O administrador acompanha os pedidos, muda o status e cuida do cardápio.

## Tecnologias

- PHP 8 (sem framework)
- SQLite (banco em um arquivo só, `banco/cupcake.db`)
- HTML e CSS
- Font Awesome e Google Fonts

## Como rodar

1. Tenha o PHP 8 instalado (`php -v`).
2. Dê dois cliques em `iniciar.bat` (ou rode `php -d extension=pdo_sqlite -S localhost:8000` nesta pasta).
3. Na primeira vez, abra http://localhost:8000/instalar.php para criar o banco.
4. Abra http://localhost:8000

Para desligar, feche a janela do servidor (ou Ctrl+C).

Passo a passo completo para iniciantes (instalar Git e PHP, enviar o projeto para o GitHub e criar o banco local): veja o [roteiro.md](roteiro.md).

> Se aparecer o erro "could not find driver", o PHP está sem o SQLite: use o comando com `-d extension=pdo_sqlite` ou ative `extension=pdo_sqlite` no `php.ini`.

## Contas de teste

| Tipo | E-mail | Senha |
|---|---|---|
| Administrador | admin@seucupcake.com | admin123 |
| Cliente | crie pela página "Criar conta" | — |

> A senha admin123 é só para teste. Em um site de verdade, troque a senha e apague o instalar.php depois de usar.

## Funcionalidades

- Cardápio vindo do banco de dados
- Carrinho (adicionar, mudar quantidade, remover)
- Cadastro, login e sair
- Finalizar pedido com telefone e endereço
- Meus pedidos, com o status de cada um
- Painel do admin: mudar status dos pedidos (Recebido, Em preparo, Saiu para entrega, Entregue, Cancelado)
- Painel do admin: cadastrar, editar e ativar/desativar cupcakes

## Estrutura

```
index.php          página inicial e cardápio
carrinho.php       carrinho de compras
finalizar.php      finalizar o pedido
meus-pedidos.php   pedidos do cliente
cadastro.php       criar conta
login.php          entrar
sair.php           sair
admin/             painel do administrador
includes/          conexão, funções, cabeçalho e rodapé
css/style.css      estilos
instalar.php       cria o banco e os dados iniciais
banco/             criado pelo instalar.php (fica fora do git)
```

## Banco de dados

- `usuarios` (id, nome, email, senha, admin)
- `produtos` (id, nome, descricao, preco, imagem, ativo)
- `pedidos` (id, usuario_id, data, telefone, endereco, total, status)
- `itens_pedido` (id, pedido_id, produto_id, quantidade, preco)

## Segurança

- Senhas salvas com `password_hash`.
- Consultas com `prepare` (evita SQL injection).
- Textos mostrados com `htmlspecialchars` (evita XSS).
- O preço do pedido vem do banco, não do formulário.
- Páginas do admin só abrem para o administrador.

## Roteiro de teste manual

1. Abrir o site e ver os 5 cupcakes no cardápio.
2. Adicionar 2 cupcakes iguais e 1 diferente; o número no ícone da sacola vira 3.
3. No carrinho, mudar uma quantidade e remover um item; o total muda.
4. Clicar em "Finalizar pedido" sem estar logado: o site pede login.
5. Criar uma conta (antes, testar senha curta e senhas diferentes: aparecem mensagens de erro).
6. Finalizar com telefone e endereço; o pedido aparece em "Meus pedidos" como "Recebido".
7. Sair e entrar como admin; em "Admin", mudar o pedido para "Em preparo".
8. Entrar de novo como cliente: o pedido aparece "Em preparo".
9. Como admin, cadastrar um cupcake novo; ele aparece no cardápio.
10. Desativar esse cupcake; ele some do cardápio.
11. Tentar abrir `admin/index.php` como cliente: o site manda para o login.
