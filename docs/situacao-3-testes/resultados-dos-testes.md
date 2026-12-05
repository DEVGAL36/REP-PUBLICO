# Resultados dos testes automáticos (verificação)

Resultados esperados e conferidos durante o desenvolvimento (Windows 11, PHP 8.3, navegador Chrome). A saída completa de cada execução feita pelo `testar.bat` fica na pasta [evidencias](evidencias/), num arquivo com a data e a hora da execução.

| Conjunto | Arquivo | Resultado |
|---|---|---|
| Integração da API | `testes/integracao/testar_api.php` | **88 OK, 0 falhas** |
| Front-end | `testes/front/testar_front.html` | **24 OK, 0 falhas** |
| Unitários dos Models (PHPUnit 11.5) | `testes/unitarios/` | **36 testes, 68 verificações, 0 falhas** |

Saída do PHPUnit:

```
PHPUnit 11.5.58 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.3.36
Configuration: seu-cupcake\phpunit.xml

....................................                              36 / 36 (100%)

Carrinho
 ✔ Adicionar soma quantidade e total
 ✔ Cupcake inexistente da 404
 ✔ Quantidade fica entre um e vinte
 ✔ Remover e esvaziar
 ✔ Cupcake desativado sai do carrinho

Pedido
 ✔ Criar pedido grava itens e total
 ✔ Carrinho vazio e recusado
 ✔ Sem endereco e recusado
 ✔ Admin ve nome do cliente
 ✔ Mudar status
 ✔ Status invalido e recusado
 ✔ Pedido inexistente da 404

Produto
 ✔ Converter preco no formato brasileiro
 ✔ Preco que nao e numero vira zero
 ✔ Validar
 ✔ Foto com javascript e recusada
 ✔ Cardapio instalado tem cinco cupcakes
 ✔ Cadastrar novo cupcake com foto padrao
 ✔ Editar cupcake inexistente da 404
 ✔ Desativar tira do cardapio

Tentativa Login
 ✔ Quatro erros ainda nao bloqueiam
 ✔ Cinco erros bloqueiam
 ✔ Bloqueio vale so para o mesmo email e ip
 ✔ Erros antigos nao contam
 ✔ Login certo zera as tentativas

Usuario
 ✔ Cadastro valido nao tem erro
 ✔ Campos vazios sao recusados
 ✔ Email invalido e recusado
 ✔ Senha curta e recusada
 ✔ Senhas diferentes sao recusadas
 ✔ Email e normalizado
 ✔ Cadastrar grava senha criptografada
 ✔ Email repetido da erro 409
 ✔ Cadastro invalido da erro 400
 ✔ Autenticar com senha certa
 ✔ Autenticar com senha errada

OK (36 tests, 68 assertions)
```

## Defeitos encontrados durante o desenvolvimento e corrigidos

| # | Defeito | Como foi achado | Correção |
|---|---|---|---|
| 1 | Depois do login, o administrador voltava para a página inicial em vez do painel | Teste manual | `voltarSeguro()` e `irParaLogin()` passaram a aceitar páginas da pasta `admin/` |
| 2 | O arquivo do banco (`banco/cupcake.db`) podia ser baixado pelo navegador no servidor do PHP | Revisão de segurança | Roteador `servidor.php` e `.htaccess` bloqueiam `banco/`, `app/` e `testes/` (caso CT17) |
| 3 | O teste criava uma pasta `banco/` vazia no projeto | Teste de integração | A pasta só é criada quando o banco real é usado |
| 4 | Era possível tentar senhas sem limite | Revisão de segurança | Bloqueio de 15 minutos após 5 erros (casos CT09 e CT10) |
| 5 | Formulário de outro site poderia enviar ações em nome do usuário (CSRF) | Revisão de segurança | API só aceita POST em JSON (caso CT15) |
