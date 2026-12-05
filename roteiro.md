# Roteiro: do PC para o GitHub e rodando o Seu Cupcake

Este manual explica, passo a passo, como:

1. preparar o computador (instalar Git e PHP);
2. transformar a pasta do projeto em um repositório Git;
3. criar um repositório no GitHub e enviar o projeto para lá;
4. criar o banco de dados local e rodar o site no seu PC;
5. rodar os testes automáticos.

Feito para Windows. Os comandos são digitados no **Terminal** (ou PowerShell).
Sempre que aparecer um bloco assim:

```
comando aqui
```

copie, cole no terminal e aperte **Enter**.

---

## Parte 1: preparar o computador

### 1.1 Instalar o Git

O Git é o programa que guarda o histórico do projeto e envia os arquivos para o GitHub.

Abra o Terminal (menu Iniciar, digite "Terminal") e rode:

```
winget install Git.Git
```

Se o `winget` não funcionar, baixe o instalador em https://git-scm.com/download/win e clique em "Next" em todas as telas.

### 1.2 Instalar o PHP

O site tem duas partes: as telas (HTML, CSS e JavaScript, que rodam no navegador) e o back-end em PHP (pastas `api/` e `app/`, no padrão MVC), que guarda os dados. O PHP já traz um servidor de testes e o SQLite (o banco de dados), então não precisa instalar mais nada.

```
winget install PHP.PHP.8.3
```

### 1.3 Conferir se deu certo

**Feche o Terminal e abra de novo** (senão ele não enxerga os programas novos). Depois rode:

```
git --version
php -v
```

Os dois devem mostrar um número de versão. Se aparecer "não é reconhecido como comando", veja a seção **Problemas comuns** no fim.

**Ligar as extensões do PHP (só na primeira vez).** O PHP instalado pelo `winget` vem sem o arquivo `php.ini`, e sem ele não acha as extensões que o projeto usa. Rode este bloco inteiro de uma vez:

```
$php = Split-Path (Get-Command php).Source
if (-not (Test-Path "$php\php.ini")) {
  (Get-Content "$php\php.ini-development") -replace '^;extension_dir = "ext"', "extension_dir = `"$php\ext`"" -replace '^;extension=(mbstring|openssl)$', 'extension=$1' | Set-Content "$php\php.ini"
  "php.ini criado em $php"
} else { "Ja existe um php.ini em $php (nao mexi nele)" }
```

Para conferir, rode o comando abaixo; tem que aparecer **OK**:

```
php -d extension=pdo_sqlite -r "echo extension_loaded('pdo_sqlite') && extension_loaded('mbstring') ? 'OK' : 'FALTA EXTENSAO';"
```

O SQLite (`pdo_sqlite`) não é ligado no `php.ini` de propósito: os comandos do projeto já ligam ele com `-d extension=pdo_sqlite`.

### 1.4 Dizer ao Git quem é você (só na primeira vez)

Troque pelo seu nome e pelo e-mail da sua conta do GitHub:

```
git config --global user.name "Seu Nome"
git config --global user.email "seu-email@exemplo.com"
```

### 1.5 Criar a conta no GitHub

Se ainda não tiver, crie uma conta grátis em https://github.com (botão **Sign up**).

---

## Parte 2: criar o repositório no PC

### 2.1 Abrir o terminal dentro da pasta do projeto

1. Descompacte o projeto, se ele veio em `.zip`.
2. Abra a pasta `seu-cupcake` no Explorador de Arquivos (a pasta onde está o `index.html`).
3. Clique com o botão direito em um espaço vazio da pasta e escolha **Abrir no Terminal**.

Para conferir que está no lugar certo, rode:

```
dir
```

Na lista devem aparecer `index.html`, `instalar.html`, `iniciar.bat`, as pastas `api`, `app`, `js`, `css`, `docs` e `testes` e este `roteiro.md`.

### 2.2 Iniciar o Git na pasta

```
git init
git branch -M main
```

- `git init` cria o repositório (uma pasta oculta `.git` que guarda o histórico).
- `git branch -M main` dá o nome `main` para o ramo principal, o mesmo nome que o GitHub usa.

### 2.3 Escolher os arquivos e conferir

```
git add .
git status
```

O `git status` mostra em verde tudo que vai entrar no primeiro envio.

**Confira que a pasta `banco/` NÃO aparece na lista.** Ela fica de fora de propósito (o arquivo `.gitignore` manda o Git ignorar essa pasta): o banco é criado em cada computador pelo `instalar.html` e guarda senhas e pedidos, que não devem ir para a internet.

### 2.4 Fazer o primeiro commit

Um *commit* é uma "foto" do projeto naquele momento, com uma mensagem explicando o que foi feito.

```
git commit -m "Primeira versão do site Seu Cupcake"
```

---

## Parte 3: criar o repositório no GitHub e enviar o projeto

### 3.1 Criar o repositório vazio no site

1. Entre em https://github.com e faça login.
2. No canto de cima à direita, clique no **+** e depois em **New repository**.
3. Em **Repository name**, escreva `seu-cupcake`.
4. Escolha **Public** (qualquer um vê) ou **Private** (só você e quem você convidar).
5. **Não marque** "Add a README file", nem `.gitignore`, nem licença. O projeto já tem esses arquivos; se marcar, o GitHub cria arquivos que vão brigar com os seus no envio.
6. Clique em **Create repository**.

O GitHub vai mostrar uma página com um endereço parecido com este:

```
https://github.com/SEU-USUARIO/seu-cupcake.git
```

### 3.2 Ligar a pasta do PC ao repositório do GitHub

Volte ao Terminal (ainda na pasta do projeto) e rode, **trocando `SEU-USUARIO` pelo seu usuário do GitHub**:

```
git remote add origin https://github.com/SEU-USUARIO/seu-cupcake.git
```

`origin` é o apelido do endereço do GitHub. Para conferir:

```
git remote -v
```

### 3.3 Enviar o projeto

```
git push -u origin main
```

Na primeira vez, o Windows abre uma janela pedindo para entrar no GitHub. Escolha **Sign in with your browser**, faça login e autorize. Depois disso, o envio continua sozinho.

Atualize a página do repositório no GitHub: os arquivos do projeto vão estar lá.

### 3.4 Enviar mudanças depois

Sempre que alterar o projeto e quiser atualizar o GitHub, repita estes três comandos:

```
git add .
git commit -m "Explique aqui o que mudou"
git push
```

### 3.5 Baixar o projeto em outro computador

Em outro PC (com Git e PHP instalados), abra o Terminal na pasta onde quer o projeto e rode:

```
git clone https://github.com/SEU-USUARIO/seu-cupcake.git
cd seu-cupcake
```

Depois siga a Parte 4 para criar o banco e rodar.

---

## Parte 4: banco de dados local e rodar o site

### 4.1 Como o banco funciona

O site usa o **SQLite**: o banco inteiro fica em um único arquivo, `banco/cupcake.db`, dentro da pasta do projeto. Não é preciso instalar MySQL, XAMPP nem nenhum servidor de banco.

Esse arquivo **não vai para o GitHub**. Quem baixar o projeto cria o próprio banco com o `instalar.html`, como explicado abaixo.

O banco tem 5 tabelas:

| Tabela | O que guarda |
|---|---|
| `usuarios` | clientes e administrador (a senha fica criptografada) |
| `produtos` | os cupcakes do cardápio |
| `pedidos` | cada pedido feito (cliente, data, telefone, endereço, total, status) |
| `itens_pedido` | os cupcakes de cada pedido e a quantidade |
| `tentativas_login` | senhas erradas recentes, para bloquear quem tenta adivinhar a senha |

O dicionário de dados completo está em `docs/situacao-1-planejamento/03-banco-de-dados.md`.

### 4.2 Ligar o servidor

Na pasta do projeto, dê **dois cliques em `iniciar.bat`**. Vai abrir uma janela preta escrita:

```
Site rodando em http://localhost:8000
```

**Não feche essa janela** enquanto estiver usando o site: ela é o servidor.

(Quem preferir o Terminal pode rodar, na pasta do projeto:
`php -d extension=pdo_sqlite -S localhost:8000 servidor.php`.
O `servidor.php` impede que alguém baixe o banco ou o código do back-end pelo navegador.)

### 4.3 Criar o banco (só na primeira vez)

Com o servidor ligado, abra no navegador:

```
http://localhost:8000/instalar.html
```

Clique em **Criar o banco**. O instalador:

- cria a pasta `banco/` e o arquivo `cupcake.db`;
- cria as 5 tabelas;
- cadastra os 5 cupcakes do cardápio;
- cria a conta do administrador.

Pode rodar de novo sem medo: ele não duplica nada.

Se você abrir o site antes de instalar, ele mesmo avisa: "O banco ainda não foi criado. Abra primeiro o instalar.html".

### 4.4 Usar o site

Abra:

```
http://localhost:8000
```

Contas para testar:

| Tipo | E-mail | Senha |
|---|---|---|
| Administrador | admin@seucupcake.com | admin123 |
| Cliente | crie na página "Criar conta" | a que você escolher |

Um passeio completo para conferir que tudo funciona:

1. Adicione cupcakes ao carrinho (o número na sacola, no topo, aumenta).
2. No carrinho, mude uma quantidade e remova um item.
3. Clique em **Finalizar pedido**: o site pede para entrar. Crie uma conta.
4. Informe telefone e endereço e confirme. O pedido aparece em **Meus pedidos** como "Recebido".
5. Saia e entre como administrador. Em **Admin**, mude o pedido para "Em preparo".
6. Entre de novo como cliente: o pedido aparece "Em preparo".
7. Como admin, cadastre um cupcake novo; ele aparece no cardápio. Desative-o; ele some.

### 4.5 Desligar o servidor

Feche a janela preta do `iniciar.bat` (ou aperte **Ctrl + C** dentro dela).

Os dados não se perdem: pedidos e contas continuam no `banco/cupcake.db` para a próxima vez.

### 4.6 Começar o banco do zero

Se quiser apagar todos os pedidos e contas de teste e voltar ao início:

1. Desligue o servidor.
2. Apague o arquivo `banco/cupcake.db`. **Atenção: isso apaga todos os pedidos e contas de clientes desse computador.**
3. Ligue o servidor de novo, abra `http://localhost:8000/instalar.html` e clique em **Criar o banco**.

### 4.7 Ver o banco por dentro (opcional)

Para olhar as tabelas, instale o programa gratuito **DB Browser for SQLite**:

```
winget install DBBrowserForSQLite.DBBrowserForSQLite
```

Abra o programa, clique em **Abrir banco de dados** e escolha `banco/cupcake.db`. Na aba **Navegar dados** dá para ver cada tabela.

Dica: feche o DB Browser antes de usar o site, para os dois não disputarem o mesmo arquivo.

---

## Parte 5: rodar os testes automáticos

O projeto tem três conjuntos de testes. Rode os comandos no Terminal, dentro da pasta do projeto.

**Jeito mais fácil:** dê dois cliques em `testar.bat`. Ele faz os itens 5.1 a 5.3 sozinho: baixa o PHPUnit na primeira vez (para a pasta `ferramentas`, fora do Git), roda o teste da API e o PHPUnit, grava o resultado com data e hora em `docs/situacao-3-testes/evidencias/` e abre o teste do front-end no navegador. O `iniciar.bat` e o `testar.bat` acham sozinhos as extensões do PHP, então funcionam mesmo sem o passo do `php.ini`.

Os itens abaixo mostram como rodar cada teste à mão.

### 5.1 Teste da API (integração)

```
php -d extension=pdo_sqlite testes/integracao/testar_api.php
```

Não precisa ligar o servidor antes: o teste liga o próprio servidor na porta 8001, usa um banco temporário e desliga tudo no fim. Cada linha mostra **OK** ou **FALHOU**; no final aparece o resumo (esperado: 0 falhas).

### 5.2 Teste do front-end

Abra a pasta `testes/front` e dê dois cliques em `testar_front.html`. A página mostra o resultado de cada teste das funções do JavaScript.

### 5.3 Testes unitários (PHPUnit)

O jeito mais simples é baixar o PHPUnit em um arquivo só (`phpunit.phar`) para a pasta Downloads, fora do projeto:

```
curl.exe -L -o "$HOME\Downloads\phpunit.phar" https://phar.phpunit.de/phpunit-11.phar
```

Depois, na pasta do projeto:

```
php -d extension=pdo_sqlite "$HOME\Downloads\phpunit.phar"
```

Ele lê o `phpunit.xml`, roda os testes dos Models e mostra cada um com ✔ ou ✘. Resultado esperado no fim: `OK (36 tests, 68 assertions)`.

Quem usa o **Composer** pode, em vez disso, rodar `composer install` (baixa o PHPUnit para a pasta `vendor/`, que fica fora do Git) e depois `php -d extension=pdo_sqlite vendor/phpunit/phpunit/phpunit`.

---

## Problemas comuns

**"git" ou "php" não é reconhecido como comando**
Feche e abra o Terminal de novo. Se continuar, reinicie o computador. Se ainda assim não funcionar, instale de novo (Parte 1).

**"could not find driver" no navegador**
O PHP está sem o SQLite ligado. Use o `iniciar.bat`, ou rode o servidor com `php -d extension=pdo_sqlite -S localhost:8000 servidor.php`.

**A janela do `iniciar.bat` abre e fecha na hora**
Geralmente é o PHP que não está instalado ou não foi encontrado. Abra o Terminal na pasta do projeto e rode o comando do servidor à mão (item 4.2) para ver a mensagem de erro.

**"Address already in use" ou porta 8000 ocupada**
Já existe um servidor ligado (talvez outra janela do `iniciar.bat`). Feche-a. Ou use outra porta: `php -d extension=pdo_sqlite -S localhost:8080 servidor.php` e abra `http://localhost:8080`.

**"Author identity unknown" no `git commit`**
Faltou o passo 1.4. Rode os dois `git config` e faça o commit de novo.

**"remote origin already exists" no `git remote add`**
O endereço já foi cadastrado. Para trocar:
`git remote set-url origin https://github.com/SEU-USUARIO/seu-cupcake.git`

**`git push` recusado ("rejected" / "fetch first")**
Provavelmente o repositório do GitHub foi criado com README ou `.gitignore`. Rode:
`git pull origin main --allow-unrelated-histories`
Se abrir um editor de texto, salve e feche. Depois rode `git push -u origin main` de novo.

**O site abre sem imagens e sem ícones**
As fotos, as fontes e os ícones vêm da internet. Confira a conexão.

---

## Observação sobre hospedagem

O GitHub guarda o **código**, mas o GitHub Pages **não roda PHP**. As telas (`.html`) até abririam por lá, mas sem o back-end em PHP funcionando o cardápio não carrega e o carrinho, o login e os pedidos não funcionam. Por isso quem quiser usar baixa o projeto e roda no próprio PC, como neste roteiro. Para deixar o site no ar com um link público, é preciso uma hospedagem que tenha PHP com SQLite.
