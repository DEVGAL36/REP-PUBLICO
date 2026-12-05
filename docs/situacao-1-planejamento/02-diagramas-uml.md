# Diagramas UML

## 1. Diagrama de casos de uso

```mermaid
flowchart LR
    V([Visitante])
    C([Cliente])
    A([Administrador])

    subgraph Sistema Seu Cupcake
        UC1(Ver cardápio)
        UC2(Gerenciar carrinho)
        UC3(Criar conta)
        UC4(Entrar / sair)
        UC5(Finalizar pedido)
        UC6(Acompanhar meus pedidos)
        UC7(Gerenciar pedidos)
        UC8(Gerenciar cupcakes)
        UC9(Instalar o banco)
    end

    V --- UC1
    V --- UC2
    V --- UC3
    V --- UC4
    C --- UC5
    C --- UC6
    A --- UC4
    A --- UC7
    A --- UC8
    A --- UC9
    C -. herda de .-> V
    UC5 -. inclui .-> UC4
```

O Cliente herda tudo o que o Visitante faz. "Finalizar pedido" inclui "Entrar", porque o sistema pede o login antes de gravar o pedido.

### Descrição do caso de uso principal: Finalizar pedido

| Item | Descrição |
|---|---|
| Ator | Cliente |
| Pré-condição | Carrinho com pelo menos 1 cupcake |
| Fluxo principal | 1. O cliente abre o carrinho e clica em "Finalizar pedido". 2. O sistema confere o login. 3. O cliente informa telefone e endereço. 4. O sistema grava o pedido e os itens, esvazia o carrinho e mostra o número do pedido. |
| Fluxo alternativo A | No passo 2, sem login: o sistema leva para a tela de login e, depois de entrar, volta para a finalização. |
| Fluxo alternativo B | No passo 3, campos vazios: o sistema mostra "Preencha o telefone e o endereço de entrega." |
| Fluxo alternativo C | No passo 4, carrinho vazio: o sistema mostra "Seu carrinho está vazio." |
| Pós-condição | Pedido gravado com o status "Recebido" |

## 2. Diagrama de classes (back-end MVC)

```mermaid
classDiagram
    direction LR

    class Controller {
        #PDO pdo
        #Requisicao requisicao
        #carrinho() Carrinho
        #exigirLogin()
        #exigirAdmin()
        #dadosDaSessao() array
    }
    class ContaController {
        +sessao() Resposta
        +cadastrar() Resposta
        +entrarNaConta() Resposta
        +sair() Resposta
    }
    class ProdutoController {
        +cardapio() Resposta
        +listarTodos() Resposta
        +alterar() Resposta
    }
    class CarrinhoController {
        +ver() Resposta
        +alterar() Resposta
    }
    class PedidoController {
        +meusPedidos() Resposta
        +finalizar() Resposta
        +listarTodos() Resposta
        +mudarStatus() Resposta
    }
    class InstalacaoController {
        +instalar() Resposta
    }

    class Usuario {
        +validarCadastro(nome, email, senha, confirmar)$ string
        +cadastrar(nome, email, senha, confirmar) array
        +autenticar(email, senha) array
    }
    class Produto {
        +converterPreco(texto)$ float
        +validar(nome, preco, imagem)$ string
        +listarAtivos() array
        +salvar(id, nome, descricao, preco, imagem) string
        +alternar(id)
    }
    class Carrinho {
        +MAXIMO_POR_ITEM = 20
        +adicionar(id)
        +atualizar(id, quantidade)
        +remover(id)
        +conteudo() array
    }
    class Pedido {
        +STATUS
        +criar(usuarioId, telefone, endereco, conteudo) int
        +listarDoUsuario(usuarioId) array
        +listarTodos() array
        +mudarStatus(id, status)
    }
    class TentativaLogin {
        +LIMITE = 5
        +bloqueado(email, ip) bool
        +anotar(email, ip)
        +limpar(email, ip)
    }
    class Instalacao {
        +executar() int
    }
    class ErroApi {
        +getMessage() string
        +getCode() int
    }

    Controller <|-- ContaController
    Controller <|-- ProdutoController
    Controller <|-- CarrinhoController
    Controller <|-- PedidoController
    Controller <|-- InstalacaoController

    ContaController ..> Usuario
    ContaController ..> TentativaLogin
    ProdutoController ..> Produto
    CarrinhoController ..> Carrinho
    PedidoController ..> Pedido
    InstalacaoController ..> Instalacao
    Carrinho --> Produto
    Exception <|-- ErroApi
```

Classes de apoio em `app/core/`: `Banco` (conexão PDO), `Requisicao` (dados recebidos em JSON), `Resposta` (envia o JSON com o código HTTP) e `ErroApi` (erro previsto, com a mensagem para o usuário e o código HTTP).

## 3. Diagrama de sequência: finalizar pedido

```mermaid
sequenceDiagram
    actor Cliente
    participant Tela as finalizar.html + js/finalizar.js
    participant Rot as api/index.php (roteador)
    participant Ctl as PedidoController
    participant Car as Carrinho (Model)
    participant Ped as Pedido (Model)
    participant BD as Banco SQLite

    Cliente->>Tela: preenche telefone e endereço e confirma
    Tela->>Rot: POST ?rota=pedidos (JSON)
    Rot->>Ctl: finalizar()
    Ctl->>Ctl: exigirLogin()
    alt sem login
        Ctl-->>Tela: 401 "Entre na sua conta para continuar."
        Tela-->>Cliente: vai para o login
    else logado
        Ctl->>Car: conteudo()
        Car->>BD: busca os cupcakes ativos
        Ctl->>Ped: criar(usuario, telefone, endereço, conteúdo)
        Ped->>BD: BEGIN / INSERT pedidos / INSERT itens_pedido / COMMIT
        alt dados inválidos
            Ped-->>Ctl: ErroApi 400
            Ctl-->>Tela: 400 com a mensagem
            Tela-->>Cliente: mostra o erro em vermelho
        else tudo certo
            Ctl->>Car: esvaziar()
            Ctl-->>Tela: 201 {id}
            Tela-->>Cliente: "Pedido nº X recebido!"
        end
    end
```

## 4. Diagrama de sequência: login com limite de tentativas

```mermaid
sequenceDiagram
    actor Usuario as Usuário
    participant Tela as login.html
    participant Ctl as ContaController
    participant TL as TentativaLogin
    participant U as Usuario (Model)

    Usuario->>Tela: e-mail e senha
    Tela->>Ctl: POST ?rota=login
    Ctl->>TL: bloqueado(email, ip)?
    alt 5 erros em 15 min
        Ctl-->>Tela: 429 "Muitas tentativas erradas..."
    else liberado
        Ctl->>U: autenticar(email, senha)
        alt senha errada
            Ctl->>TL: anotar(email, ip)
            Ctl-->>Tela: 401 "E-mail ou senha incorretos."
        else senha certa
            Ctl->>TL: limpar(email, ip)
            Ctl-->>Tela: 200 (sessão nova)
        end
    end
```

## 5. Diagrama de estados do pedido

```mermaid
stateDiagram-v2
    [*] --> Recebido: cliente finaliza
    Recebido --> EmPreparo: admin
    EmPreparo --> SaiuParaEntrega: admin
    SaiuParaEntrega --> Entregue: admin
    Recebido --> Cancelado: admin
    EmPreparo --> Cancelado: admin
    Entregue --> [*]
    Cancelado --> [*]
    EmPreparo: Em preparo
    SaiuParaEntrega: Saiu para entrega
```

O sistema deixa o administrador escolher qualquer um dos 5 status; o diagrama mostra o caminho normal.
