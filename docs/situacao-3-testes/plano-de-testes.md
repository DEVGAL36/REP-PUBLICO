# Plano de testes

## 1. Objetivo

Garantir que o sistema foi construído do jeito certo (**verificação**) e que ele faz o que o cliente precisa (**validação**).

| Tipo | Pergunta | Como é feito |
|---|---|---|
| Verificação | "Construímos o sistema certo do jeito certo?" O código segue os requisitos e não tem defeitos? | Testes automáticos (unitários, integração e front-end) e revisão de código |
| Validação | "Construímos o sistema certo?" Ele atende quem vai usar? | 5 pessoas usam o sistema e preenchem o formulário |

## 2. Níveis de teste

| Nível | O que testa | Ferramenta | Arquivo |
|---|---|---|---|
| Unitário (back-end) | Cada Model isolado: regras de cadastro, preço, carrinho, pedido e bloqueio de login | PHPUnit 11 | `testes/unitarios/*Test.php` |
| Integração (back-end + banco) | A API inteira pelo HTTP, como o navegador faz: rotas, permissões, códigos de erro, segurança | Script PHP próprio | `testes/integracao/testar_api.php` |
| Unitário (front-end) | Funções do `js/comum.js`: escape de XSS, formato de dinheiro e data, validação do cadastro, redirecionamento seguro | Página HTML de testes | `testes/front/testar_front.html` |
| Sistema / aceitação | Fluxo completo no navegador | Teste manual (seção 4) e os 5 testadores | `formulario-testador.md` |

## 3. Casos de teste automáticos (resumo)

| ID | Requisito | Caso | Resultado esperado |
|---|---|---|---|
| CT01 | RF01 | Abrir o cardápio | 5 cupcakes, preço como número |
| CT02 | RF02, RN02 | Adicionar 2 iguais + 1 diferente | 3 itens, total R$ 45,70 |
| CT03 | RN02 | Quantidade 99 / -3 | Fica 20 / fica 1 |
| CT04 | RF04 | Cadastro com campo vazio, e-mail inválido, senha curta, senhas diferentes | Recusado com a mensagem certa (400) |
| CT05 | RN01 | E-mail repetido com maiúsculas | Recusado (409) |
| CT06 | RNF03 | Senha gravada | Diferente do texto digitado (hash) |
| CT07 | RN03 | Finalizar sem login / carrinho vazio / sem endereço | 401 / 400 / 400 |
| CT08 | RF06, RN05 | Finalizar pedido certo | 201, status "Recebido", carrinho esvaziado |
| CT09 | RNF04 | 5 senhas erradas e a 6ª certa | 6ª bloqueada (429); outro e-mail continua livre |
| CT10 | RNF04 | Login certo depois de erros | Contagem de erros zera |
| CT11 | RN07 | Cliente na API de admin | 403; sem login 401 |
| CT12 | RF09 | Status inválido / pedido inexistente | 400 / 404 |
| CT13 | RF10, RN06 | Preço "1.234,50", preço zero, foto `javascript:` | 1234.5 gravado; zero e `javascript:` recusados |
| CT14 | RF11 | Desativar cupcake | Some do cardápio e do carrinho; não pode ser adicionado |
| CT15 | RNF05 | POST sem JSON | Recusado (415) |
| CT16 | RNF05 | `esc('<script>')` no front | Vira `&lt;script&gt;` |
| CT17 | RNF05 | Abrir `banco/cupcake.db` e `app/` pelo navegador | 403 |
| CT18 | RNF07 | Rota inexistente | 404 com mensagem em JSON |
| CT19 | — | Log do servidor depois de todos os testes | Sem Warning, Notice ou Fatal error |

A lista completa está nos próprios arquivos de teste: cada linha `confere(...)` ou método `test...` descreve o caso.

## 4. Roteiro de teste manual (sistema)

1. Ligar o `iniciar.bat` e abrir `instalar.html` → criar o banco.
2. Abrir o cardápio, adicionar 3 cupcakes, conferir o número da sacola.
3. No carrinho, mudar quantidade e remover um item; conferir o total.
4. Clicar em Finalizar sem estar logado → deve ir para o login.
5. Criar conta (testar antes uma senha curta para ver a mensagem de erro).
6. Finalizar o pedido com telefone e endereço; anotar o número.
7. Abrir "Meus pedidos" → pedido "Recebido".
8. Sair, entrar como admin, mudar o status para "Em preparo".
9. Cadastrar um cupcake novo, editar o preço, desativar.
10. Entrar de novo como cliente → status "Em preparo" e o cupcake desativado sumiu.
11. Repetir os passos 2 e 3 no celular (ou no modo celular do navegador, F12).

## 5. Critério de aceite

- Todos os testes automáticos passando (0 falhas).
- Nenhum defeito grave aberto nos formulários dos testadores (defeito grave = impede comprar ou administrar).
- Defeitos leves anotados no relatório de validação com a correção ou a justificativa.

## 6. Como rodar

Todos de uma vez: dois cliques em `testar.bat`. A saída fica registrada em `docs/situacao-3-testes/evidencias/testes-AAAA-MM-DD_HH-MM.txt`, que serve de evidência da execução.

| Teste | Comando (na pasta `seu-cupcake`) |
|---|---|
| Unitários | `php -d extension=pdo_sqlite phpunit.phar` (como baixar: `roteiro.md`, parte 5.3) |
| API | `php -d extension=pdo_sqlite testes/integracao/testar_api.php` |
| Front-end | Abrir `testes/front/testar_front.html` no navegador |
