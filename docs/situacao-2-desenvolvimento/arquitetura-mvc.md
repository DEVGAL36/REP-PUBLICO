# Arquitetura do sistema (MVC)

## Visão geral

O front-end (HTML, CSS e JavaScript) e o back-end (PHP) são separados. As páginas não têm PHP: o JavaScript chama a API do back-end com `fetch` e recebe JSON.

```mermaid
flowchart LR
    subgraph Navegador - View
        H[Páginas .html] --> J[js/*.js]
    end
    J -- "fetch JSON<br>api/index.php?rota=..." --> R[Roteador<br>api/index.php]
    subgraph Servidor PHP
        R --> C[Controllers<br>app/controllers]
        C --> M[Models<br>app/models]
        M --> B[(SQLite<br>banco/cupcake.db)]
    end
    C -- "Resposta JSON" --> J
```

| Camada | Pasta | Responsabilidade |
|---|---|---|
| **View** | `*.html`, `admin/`, `css/`, `js/` | Mostra as telas e envia as ações do usuário |
| **Roteador** | `api/index.php` | Recebe toda chamada, confere método e rota e entrega ao controller certo |
| **Controller** | `app/controllers/` | Confere login/permissão, lê os dados da requisição, chama os models e monta a resposta |
| **Model** | `app/models/` | Regras de negócio e acesso ao banco |
| **Core** | `app/core/` | Conexão (`Banco`), requisição (`Requisicao`), resposta (`Resposta`) e erro previsto (`ErroApi`) |

## Rotas da API

| Método e rota | Controller | O que faz | Acesso |
|---|---|---|---|
| GET `sessao` | ContaController::sessao | Quem está logado e itens na sacola | Todos |
| POST `cadastro` | ContaController::cadastrar | Cria a conta e já entra | Todos |
| POST `login` | ContaController::entrarNaConta | Entra na conta | Todos |
| POST `sair` | ContaController::sair | Sai da conta | Todos |
| GET `produtos` | ProdutoController::cardapio | Cupcakes ativos | Todos |
| GET `carrinho` | CarrinhoController::ver | Conteúdo do carrinho | Todos |
| POST `carrinho` | CarrinhoController::alterar | Adicionar, atualizar ou remover | Todos |
| GET `pedidos` | PedidoController::meusPedidos | Pedidos do cliente | Cliente |
| POST `pedidos` | PedidoController::finalizar | Grava o pedido | Cliente |
| GET `admin/pedidos` | PedidoController::listarTodos | Todos os pedidos | Admin |
| POST `admin/pedidos` | PedidoController::mudarStatus | Muda o status | Admin |
| GET `admin/produtos` | ProdutoController::listarTodos | Todos os cupcakes | Admin |
| POST `admin/produtos` | ProdutoController::alterar | Salvar ou ativar/desativar | Admin |
| POST `instalar` | InstalacaoController::instalar | Cria tabelas e dados iniciais | Todos (1ª vez) |

## Tratamento de erros

1. **Erro previsto** (dado inválido, sem login, não encontrado): o Model ou o Controller lança `ErroApi` com a mensagem para o usuário e o código HTTP (400, 401, 403, 404, 409, 429).
2. O **roteador** captura o `ErroApi` e responde `{"erro": "mensagem"}` com o código.
3. **Erro inesperado** (qualquer outra exceção): o roteador grava o detalhe no log do servidor (`error_log`) e responde 500 com "Erro interno no servidor. Tente de novo.", sem expor detalhes técnicos.
4. No **front-end**, a função `api()` do `js/comum.js` transforma a resposta de erro em exceção; `tratarErro()` leva para o login (401/403) ou mostra a mensagem na caixa vermelha.
5. Gravação do pedido em **transação**: se algo falhar no meio, nada fica gravado pela metade (rollback).

| Código | Quando |
|---|---|
| 400 | Dado inválido |
| 401 | Precisa entrar na conta |
| 403 | Área só do administrador |
| 404 | Rota, cupcake ou pedido não encontrado |
| 405 | Método errado (ex.: GET numa rota que só aceita POST) |
| 409 | E-mail já cadastrado |
| 415 | POST que não é JSON |
| 429 | Login bloqueado por excesso de tentativas |
| 503 | Banco ainda não instalado |
| 500 | Erro inesperado |

## Segurança

| Risco | Proteção |
|---|---|
| SQL injection | Todas as consultas usam `prepare` e parâmetros (PDO) |
| Senha vazada | `password_hash` / `password_verify` |
| Força bruta no login | 5 erros por e-mail + IP em 15 minutos bloqueiam (`TentativaLogin`) |
| Roubo de sessão | Cookie `httponly`, `SameSite=Lax` e `session_regenerate_id` ao entrar |
| CSRF | A API só aceita POST com `Content-Type: application/json` (formulário de outro site não consegue enviar) |
| XSS | Todo texto do banco passa por `esc()` antes de ir para a tela; mensagens usam `textContent` |
| Redirecionamento aberto | `voltarSeguro()` só aceita páginas do próprio site |
| Download do banco ou do código | `servidor.php` (servidor do PHP) e `.htaccess` (Apache) bloqueiam `banco/`, `app/`, `testes/` |

## Tecnologias

| Item | Versão / uso |
|---|---|
| PHP | 8.2 ou mais novo, com as extensões `pdo_sqlite` e `mbstring` |
| Banco | SQLite 3 |
| Front-end | HTML5, CSS3, JavaScript sem frameworks |
| Testes | PHPUnit 11 (unitários), script PHP próprio (API) e página HTML (front-end) |
| Versionamento | Git e GitHub |
