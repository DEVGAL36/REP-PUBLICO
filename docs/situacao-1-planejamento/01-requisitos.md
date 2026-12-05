# Requisitos do sistema

## Escopo

O **Seu Cupcake** é uma loja virtual de uma confeitaria artesanal. O cliente vê o cardápio, monta o carrinho, cria a conta e faz o pedido com entrega. O administrador da loja cadastra os cupcakes e acompanha o andamento dos pedidos.

Fora do escopo desta versão: pagamento on-line (o pagamento é feito na entrega), cálculo de frete e envio de e-mail.

## Atores

| Ator | Descrição |
|---|---|
| Visitante | Qualquer pessoa que abre o site sem estar logada |
| Cliente | Visitante que criou a conta e entrou nela |
| Administrador | Funcionário da loja, com acesso ao painel |

## Requisitos funcionais

| Código | Requisito | Ator |
|---|---|---|
| RF01 | Mostrar o cardápio com foto, nome, descrição e preço dos cupcakes ativos | Visitante |
| RF02 | Adicionar cupcakes ao carrinho sem precisar estar logado | Visitante |
| RF03 | Alterar a quantidade (de 1 a 20) e remover itens do carrinho, com o total atualizado | Visitante |
| RF04 | Criar conta com nome, e-mail e senha (mínimo de 6 caracteres) | Visitante |
| RF05 | Entrar e sair da conta | Cliente / Administrador |
| RF06 | Finalizar o pedido informando telefone e endereço de entrega | Cliente |
| RF07 | Consultar os próprios pedidos e o status de cada um | Cliente |
| RF08 | Listar todos os pedidos com o nome do cliente, itens e total | Administrador |
| RF09 | Mudar o status do pedido (Recebido, Em preparo, Saiu para entrega, Entregue, Cancelado) | Administrador |
| RF10 | Cadastrar e editar cupcakes (nome, descrição, preço e foto) | Administrador |
| RF11 | Ativar e desativar cupcakes (o desativado some do cardápio e do carrinho) | Administrador |
| RF12 | Criar o banco de dados pela página de instalação | Administrador |

## Requisitos não funcionais

| Código | Requisito |
|---|---|
| RNF01 | Front-end em HTML, CSS e JavaScript; back-end em PHP 8 no padrão MVC |
| RNF02 | Banco de dados relacional (SQLite) acessado por PDO com consultas preparadas |
| RNF03 | Senhas guardadas com criptografia (`password_hash`) |
| RNF04 | Bloquear o login por 15 minutos depois de 5 senhas erradas do mesmo e-mail e IP |
| RNF05 | Proteção contra XSS (texto escapado antes de ir para a tela) e CSRF (a API só aceita POST em JSON) |
| RNF06 | Layout responsivo (computador e celular) |
| RNF07 | Mensagens de erro claras, em português, sem mostrar detalhes técnicos ao usuário |
| RNF08 | Código versionado no Git/GitHub |
| RNF09 | Testes automáticos do back-end (PHPUnit e testes da API) e do front-end |

## Regras de negócio

| Código | Regra |
|---|---|
| RN01 | O e-mail é único e não diferencia maiúsculas de minúsculas |
| RN02 | A quantidade de cada cupcake no carrinho fica entre 1 e 20 |
| RN03 | Só é possível finalizar o pedido logado e com o carrinho não vazio |
| RN04 | O preço de cada item é gravado no pedido; mudar o preço depois não altera pedidos antigos |
| RN05 | Todo pedido começa com o status "Recebido" |
| RN06 | O preço do cupcake precisa ser maior que zero; a foto precisa ser um link http:// ou https:// |
| RN07 | Só o administrador acessa o painel e a API de administração |
