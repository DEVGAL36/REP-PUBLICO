# Manual de uso: Seu Cupcake

## 1. Como ligar o site

1. Instale o PHP 8 (no Windows, baixe em <https://windows.php.net/download> e coloque a pasta do PHP no PATH).
2. Dê dois cliques em `iniciar.bat` (ou rode na pasta do projeto: `php -d extension=pdo_sqlite -S localhost:8000 servidor.php`).
3. Na primeira vez, abra <http://localhost:8000/instalar.html> e clique em **Criar o banco**.
4. Abra <http://localhost:8000>.
5. Para desligar, feche a janela do `iniciar.bat` (ou aperte Ctrl+C).

## 2. Para o cliente

### Escolher os cupcakes
Na página inicial, clique em **Adicionar** no cupcake desejado. O número na sacola, no canto de cima, mostra quantos itens há no carrinho. Não é preciso ter conta para montar o carrinho.

### Ver e ajustar o carrinho
Clique na sacola. Use os campos de quantidade (de 1 a 20) para mudar e **Remover** para tirar um item. O total é recalculado na hora.

### Criar a conta
Clique em **Entrar** e depois em **Criar conta**. Informe nome, e-mail e uma senha de pelo menos 6 caracteres (duas vezes). A conta já fica conectada.

### Finalizar o pedido
No carrinho, clique em **Finalizar pedido**. Se ainda não entrou, o site pede o login e depois volta para esta tela. Informe telefone e endereço e confirme. Aparece o número do pedido. O pagamento é feito na entrega.

### Acompanhar os pedidos
Clique em **Meus pedidos**. Cada pedido mostra data, itens, total e status: Recebido → Em preparo → Saiu para entrega → Entregue (ou Cancelado).

### Sair
Clique em **Sair**, no menu.

## 3. Para o administrador

Conta de avaliação: **admin@seucupcake.com**, senha **admin123**.

### Pedidos
Depois de entrar, clique em **Admin**. A tela lista todos os pedidos com cliente, telefone, endereço, itens e total. Escolha o novo status na lista do pedido e salve. O cliente vê a mudança em "Meus pedidos".

### Cupcakes
No painel, clique em **Produtos**.
- **Novo cupcake:** preencha nome, descrição, preço (ex.: `12,90`) e o link da foto (opcional; sem link, o site usa uma foto padrão) e salve.
- **Editar:** clique em **Editar** no cupcake, mude o que quiser e salve.
- **Desativar / ativar:** o cupcake desativado some do cardápio e sai dos carrinhos; os pedidos antigos continuam com ele.

## 4. Problemas comuns

| O que aparece | O que fazer |
|---|---|
| "O banco ainda não foi criado" | Abra `instalar.html` e clique em criar |
| "Não foi possível falar com o servidor" | O `iniciar.bat` está fechado; abra de novo |
| "Muitas tentativas erradas" | Espere 15 minutos |
| A página abre sem cupcakes depois de dar dois cliques no arquivo .html | O site precisa do servidor: ligue o `iniciar.bat` e abra pelo endereço `http://localhost:8000` |
| `could not find driver` | Rode o PHP com `-d extension=pdo_sqlite` (o `iniciar.bat` já faz isso) |

## 5. Como rodar os testes

Dê dois cliques em `testar.bat`: ele roda todos os testes, grava o resultado em `docs/situacao-3-testes/evidencias/` e abre o teste do front-end no navegador.

Para rodar cada teste à mão, na pasta do projeto:

| Teste | Comando |
|---|---|
| Unitários (PHPUnit) | `php -d extension=pdo_sqlite phpunit.phar` (como baixar: `roteiro.md`, parte 5.3) |
| API (integração) | `php -d extension=pdo_sqlite testes/integracao/testar_api.php` |
| Front-end | Abra `testes/front/testar_front.html` no navegador (duplo clique) |

O teste da API liga o próprio servidor na porta 8001 com um banco temporário e o desliga no final; o banco real não é alterado.
