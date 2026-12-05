# Banco de dados

Banco relacional **SQLite** (um arquivo, `banco/cupcake.db`), acessado pelo PHP com **PDO** e consultas preparadas. As tabelas são criadas pela página `instalar.html` (classe `app/models/Instalacao.php`).

## 1. Projeto conceitual (modelo entidade-relacionamento)

```mermaid
erDiagram
    USUARIO ||--o{ PEDIDO : faz
    PEDIDO ||--|{ ITEM_PEDIDO : contem
    PRODUTO ||--o{ ITEM_PEDIDO : aparece_em

    USUARIO {
        int id
        string nome
        string email
        string senha
        bool admin
    }
    PRODUTO {
        int id
        string nome
        string descricao
        decimal preco
        string imagem
        bool ativo
    }
    PEDIDO {
        int id
        datetime data
        string telefone
        string endereco
        decimal total
        string status
    }
    ITEM_PEDIDO {
        int id
        int quantidade
        decimal preco
    }
```

- Um usuário faz zero ou mais pedidos; cada pedido é de um único usuário.
- Um pedido tem um ou mais itens; cada item aponta para um cupcake.
- `ITEM_PEDIDO` resolve o relacionamento muitos-para-muitos entre pedido e produto e guarda a quantidade e o preço da época da compra.
- A tabela `tentativas_login` é de controle (segurança) e não se relaciona com as outras.

## 2. Projeto lógico

- **usuarios** (<u>id</u>, nome, email, senha, admin)
- **produtos** (<u>id</u>, nome, descricao, preco, imagem, ativo)
- **pedidos** (<u>id</u>, *usuario_id* → usuarios.id, data, telefone, endereco, total, status)
- **itens_pedido** (<u>id</u>, *pedido_id* → pedidos.id, *produto_id* → produtos.id, quantidade, preco)
- **tentativas_login** (<u>id</u>, email, ip, data)

O modelo está na 3ª forma normal: o nome do cliente fica só em `usuarios`, e o nome do cupcake só em `produtos`. O `preco` repetido em `itens_pedido` não é redundância, e sim histórico (regra RN04). O `total` em `pedidos` é guardado para não recalcular a cada listagem.

## 3. Projeto físico (SQL usado pelo sistema)

```sql
CREATE TABLE IF NOT EXISTS usuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    senha TEXT NOT NULL,
    admin INTEGER NOT NULL DEFAULT 0 CHECK (admin IN (0, 1))
);

CREATE TABLE IF NOT EXISTS produtos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    descricao TEXT,
    preco REAL NOT NULL CHECK (preco > 0),
    imagem TEXT,
    ativo INTEGER NOT NULL DEFAULT 1 CHECK (ativo IN (0, 1))
);

CREATE TABLE IF NOT EXISTS pedidos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario_id INTEGER NOT NULL REFERENCES usuarios(id),
    data TEXT NOT NULL,
    telefone TEXT NOT NULL,
    endereco TEXT NOT NULL,
    total REAL NOT NULL,
    status TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS itens_pedido (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pedido_id INTEGER NOT NULL REFERENCES pedidos(id),
    produto_id INTEGER NOT NULL REFERENCES produtos(id),
    quantidade INTEGER NOT NULL CHECK (quantidade BETWEEN 1 AND 20),
    preco REAL NOT NULL
);

CREATE TABLE IF NOT EXISTS tentativas_login (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL,
    ip TEXT NOT NULL,
    data TEXT NOT NULL
);
```

As chaves estrangeiras são ligadas em toda conexão com `PRAGMA foreign_keys = ON` (classe `app/core/Banco.php`).

## 4. Dicionário de dados

### Tabela `usuarios`: clientes e administradores

| Campo | Tipo | Nulo | Chave / restrição | Descrição |
|---|---|---|---|---|
| id | INTEGER | Não | PK, autoincremento | Identificador do usuário |
| nome | TEXT | Não | | Nome mostrado no site e no painel |
| email | TEXT | Não | UNIQUE | E-mail de login, gravado em minúsculas |
| senha | TEXT | Não | | Hash da senha (`password_hash`, bcrypt); a senha nunca é gravada em texto puro |
| admin | INTEGER | Não | CHECK 0 ou 1; padrão 0 | 1 = administrador, 0 = cliente |

### Tabela `produtos`: cupcakes do cardápio

| Campo | Tipo | Nulo | Chave / restrição | Descrição |
|---|---|---|---|---|
| id | INTEGER | Não | PK, autoincremento | Identificador do cupcake |
| nome | TEXT | Não | | Nome do cupcake |
| descricao | TEXT | Sim | | Ingredientes e descrição |
| preco | REAL | Não | CHECK > 0 | Preço em reais |
| imagem | TEXT | Sim | Só http:// ou https:// (validado no Model) | Link da foto |
| ativo | INTEGER | Não | CHECK 0 ou 1; padrão 1 | 1 = aparece no cardápio, 0 = desativado |

### Tabela `pedidos`

| Campo | Tipo | Nulo | Chave / restrição | Descrição |
|---|---|---|---|---|
| id | INTEGER | Não | PK, autoincremento | Número do pedido |
| usuario_id | INTEGER | Não | FK → usuarios.id | Cliente que fez o pedido |
| data | TEXT | Não | Formato `AAAA-MM-DD HH:MM:SS` | Data e hora (horário de Brasília) |
| telefone | TEXT | Não | | Telefone para contato na entrega |
| endereco | TEXT | Não | | Endereço de entrega |
| total | REAL | Não | | Soma dos itens no momento da compra |
| status | TEXT | Não | Um dos 5 status (validado no Model) | Recebido, Em preparo, Saiu para entrega, Entregue ou Cancelado |

### Tabela `itens_pedido`

| Campo | Tipo | Nulo | Chave / restrição | Descrição |
|---|---|---|---|---|
| id | INTEGER | Não | PK, autoincremento | Identificador do item |
| pedido_id | INTEGER | Não | FK → pedidos.id | Pedido a que o item pertence |
| produto_id | INTEGER | Não | FK → produtos.id | Cupcake comprado |
| quantidade | INTEGER | Não | CHECK entre 1 e 20 | Quantidade comprada |
| preco | REAL | Não | | Preço unitário na hora da compra |

### Tabela `tentativas_login`: controle de segurança

| Campo | Tipo | Nulo | Chave / restrição | Descrição |
|---|---|---|---|---|
| id | INTEGER | Não | PK, autoincremento | Identificador |
| email | TEXT | Não | | E-mail usado na tentativa errada |
| ip | TEXT | Não | | IP de quem tentou |
| data | TEXT | Não | | Data e hora do erro; mais de 5 em 15 minutos bloqueia o login |

## 5. Dados iniciais

A instalação cadastra 5 cupcakes e a conta do administrador `admin@seucupcake.com` (senha `admin123`, só para avaliação; deve ser trocada em uso real).
