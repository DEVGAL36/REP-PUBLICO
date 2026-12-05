# Seu Cupcake

Loja virtual de cupcakes feita no Projeto Integrador Transdisciplinar em Engenharia de Software II.

O cliente vê o cardápio, monta o carrinho, cria uma conta e faz o pedido.
O administrador acompanha os pedidos, muda o status e cuida do cardápio.

## Tecnologias

- **Front-end:** HTML, CSS e JavaScript puro (sem framework)
- **Back-end:** PHP 8 no padrão **MVC**, em forma de API que responde em JSON
- **Banco:** SQLite (banco em um arquivo só, `banco/cupcake.db`), acessado por PDO
- **Testes:** PHPUnit (unitários), teste de integração da API e testes do front-end em JavaScript
- Font Awesome e Google Fonts

## Documentação

Toda a documentação está em [docs/](docs/README.md), separada pelas situações-problema da disciplina:

| Situação | Documentos |
|---|---|
| 1 - Planejamento | [Requisitos](docs/situacao-1-planejamento/01-requisitos.md), [diagramas UML](docs/situacao-1-planejamento/02-diagramas-uml.md), [banco de dados e dicionário de dados](docs/situacao-1-planejamento/03-banco-de-dados.md), [interface (IHC)](docs/situacao-1-planejamento/04-ihc-interface.md) |
| 2 - Desenvolvimento | [Arquitetura MVC, erros e segurança](docs/situacao-2-desenvolvimento/arquitetura-mvc.md), [manual de uso](docs/situacao-2-desenvolvimento/manual-de-uso.md) |
| 3 - Testes | [Plano de testes](docs/situacao-3-testes/plano-de-testes.md), [resultados](docs/situacao-3-testes/resultados-dos-testes.md), [formulário dos testadores](docs/situacao-3-testes/formulario-testador.md), [relatório de validação](docs/situacao-3-testes/relatorio-de-validacao.md), [roteiro do vídeo](docs/situacao-3-testes/roteiro-do-video.md) |

## Como funciona (MVC)

1. O navegador abre uma página `.html` (**View**), por exemplo `index.html`.
2. O JavaScript da página (`js/inicio.js`) chama a API com `fetch`: `api/index.php?rota=produtos`.
3. O **roteador** (`api/index.php`) entrega o pedido ao **Controller** certo (`ProdutoController`).
4. O Controller usa o **Model** (`Produto`), que consulta o banco, e devolve JSON.
5. O JavaScript monta a tela com esses dados.

Login e carrinho ficam na sessão do PHP (cookie), então o navegador não guarda senha nem preço.

## Como rodar

1. Tenha o PHP 8 instalado (`php -v`).
2. Dê dois cliques em `iniciar.bat` (ou rode `php -d extension=pdo_sqlite -S localhost:8000 servidor.php` nesta pasta).
3. Na primeira vez, abra http://localhost:8000/instalar.html e clique em **Criar o banco**.
4. Abra http://localhost:8000

Para desligar, feche a janela do servidor (ou Ctrl+C).

O site precisa do servidor do PHP: abrir o `index.html` com dois cliques no arquivo não funciona, porque o JavaScript não consegue falar com a API.

Passo a passo completo para iniciantes (instalar Git e PHP, enviar o projeto para o GitHub, criar o banco e rodar os testes): veja o [roteiro.md](roteiro.md).

> Se aparecer o erro "could not find driver", o PHP está sem o SQLite: use o comando com `-d extension=pdo_sqlite` ou ative `extension=pdo_sqlite` no `php.ini`.

## Contas de teste

| Tipo | E-mail | Senha |
|---|---|---|
| Administrador | admin@seucupcake.com | admin123 |
| Cliente | crie pela página "Criar conta" | — |

> A senha admin123 é só para avaliação. Em um site de verdade, troque a senha do administrador.

## Funcionalidades

- Cardápio vindo do banco de dados
- Carrinho (adicionar, mudar quantidade, remover) sem recarregar a página
- Cadastro, login (com bloqueio após 5 senhas erradas) e sair
- Finalizar pedido com telefone e endereço
- Meus pedidos, com o status de cada um
- Painel do admin: mudar status dos pedidos (Recebido, Em preparo, Saiu para entrega, Entregue, Cancelado)
- Painel do admin: cadastrar, editar e ativar/desativar cupcakes

## Estrutura

```
index.html, carrinho.html, finalizar.html,      View: páginas do cliente
meus-pedidos.html, login.html, cadastro.html,
instalar.html
admin/                  View: painel do administrador
css/style.css           estilos
js/                     comum.js (usado em todas as páginas) e um arquivo por página
api/index.php           roteador: recebe toda chamada da API e chama o controller
app/controllers/        Controllers (Conta, Produto, Carrinho, Pedido, Instalacao)
app/models/             Models (Usuario, Produto, Carrinho, Pedido, TentativaLogin, Instalacao)
app/core/               Banco, Requisicao, Resposta, ErroApi
testes/unitarios/       testes PHPUnit dos Models
testes/integracao/      teste da API inteira pelo HTTP
testes/front/           testes do JavaScript (abrir no navegador)
docs/                   documentação por situação
servidor.php            regras do servidor do PHP (bloqueia banco/, app/ e testes/ no navegador)
iniciar.bat             liga o site em http://localhost:8000
testar.bat              roda todos os testes e grava a evidência em docs/situacao-3-testes/evidencias/
banco/                  criado pelo instalar (fica fora do Git)
```

As rotas da API estão em [docs/situacao-2-desenvolvimento/arquitetura-mvc.md](docs/situacao-2-desenvolvimento/arquitetura-mvc.md).

## Testes

Jeito mais fácil: dois cliques em **`testar.bat`**. Ele baixa o PHPUnit na primeira vez, roda o teste da API e o PHPUnit, grava o resultado com data e hora em `docs/situacao-3-testes/evidencias/` e abre o teste do front-end no navegador.

Para rodar cada um à mão:

| Teste | Comando | Resultado da última execução |
|---|---|---|
| Unitários (PHPUnit) | `php -d extension=pdo_sqlite phpunit.phar` (ver `roteiro.md`, parte 5.3) | 36 testes, 0 falhas |
| Integração da API | `php -d extension=pdo_sqlite testes/integracao/testar_api.php` | 88 OK, 0 falhas |
| Front-end | abrir `testes/front/testar_front.html` no navegador | 24 OK, 0 falhas |

O teste da API liga o próprio servidor na porta 8001, com banco temporário, e desliga no fim: o banco real não é alterado.

## Segurança

- Senhas salvas com `password_hash`.
- Consultas com `prepare` (evita SQL injection).
- Textos do banco passam pela função `esc()` do JavaScript antes de ir para a tela (evita XSS).
- A API só aceita POST em JSON: um formulário de outro site não consegue enviar JSON, o que protege contra CSRF.
- Depois de 5 senhas erradas seguidas (mesmo e-mail e mesmo computador), o login fica bloqueado por 15 minutos.
- O preço do pedido vem do banco, não do navegador.
- A API do admin só responde para o administrador; os dados são validados no navegador e de novo no servidor.
- As pastas `banco/`, `app/` e `testes/` não abrem pelo navegador (`servidor.php` e `.htaccess`).
- Erros inesperados vão para o log do servidor; o usuário vê só uma mensagem amigável.
