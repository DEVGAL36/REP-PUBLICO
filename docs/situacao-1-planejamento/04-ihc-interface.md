# Projeto de interface (IHC)

## 1. Público e objetivo

Clientes de uma confeitaria, de várias idades, que acessam muito pelo celular. O objetivo é chegar do cardápio ao pedido feito com poucos cliques e sem dúvida sobre o que está acontecendo.

## 2. Identidade visual

| Item | Escolha | Motivo |
|---|---|---|
| Tema | "Dark Gourmet": fundo escuro, vermelho e dourado | Destaca as fotos dos doces e passa ideia de produto artesanal |
| Títulos | Fonte condensada em caixa alta | Leitura rápida dos nomes dos cupcakes e das seções |
| Texto | Fonte sem serifa | Legível em telas pequenas |
| Botão principal | Vermelho cheio | Ação mais importante da tela (ex.: "Adicionar", "Finalizar") |
| Botão secundário | Contorno dourado | Ação de apoio (ex.: "Produtos" no painel) |
| Mensagens | Caixa verde (sucesso) e vermelha (erro) | Cor + texto, para não depender só da cor |

## 3. Mapa de navegação

```mermaid
flowchart TD
    I[index.html - Cardápio] --> C[carrinho.html]
    C --> F[finalizar.html]
    F -- sem login --> L[login.html]
    L --> CAD[cadastro.html]
    L -- volta para --> F
    F --> MP[meus-pedidos.html]
    I --> L
    L -- admin --> AP[admin/index.html - Pedidos]
    AP --> APR[admin/produtos.html - Cupcakes]
    INST[instalar.html] -. primeira vez .-> I
```

## 4. Telas

| Tela | Arquivo | O que o usuário faz |
|---|---|---|
| Cardápio | `index.html` | Vê os cupcakes e adiciona ao carrinho; o número na sacola do topo sobe na hora |
| Carrinho | `carrinho.html` | Muda quantidades, remove itens, vê o total |
| Finalizar | `finalizar.html` | Revisa o pedido e informa telefone e endereço |
| Entrar | `login.html` | Entra com e-mail e senha |
| Criar conta | `cadastro.html` | Cadastra nome, e-mail e senha |
| Meus pedidos | `meus-pedidos.html` | Acompanha o status de cada pedido |
| Painel: pedidos | `admin/index.html` | Lista os pedidos e muda o status |
| Painel: cupcakes | `admin/produtos.html` | Cadastra, edita, ativa e desativa cupcakes |
| Instalação | `instalar.html` | Cria o banco na primeira vez |

## 5. Heurísticas de Nielsen aplicadas

| Heurística | Como aparece no sistema |
|---|---|
| 1. Visibilidade do estado do sistema | Contador da sacola no topo; status do pedido em "Meus pedidos"; botões ficam desativados enquanto a ação está sendo enviada |
| 2. Correspondência com o mundo real | Termos do dia a dia ("sacola", "Saiu para entrega"); preços em R$ com vírgula; datas em dd/mm/aaaa |
| 3. Controle e liberdade | Remover item do carrinho a qualquer momento; botão "Sair"; depois do login, o usuário volta para a página onde estava |
| 4. Consistência e padrões | Mesmo cabeçalho, botões e caixas de mensagem em todas as páginas (um único `css/style.css` e `js/comum.js`) |
| 5. Prevenção de erros | Quantidade limitada de 1 a 20; campos obrigatórios marcados; validação no navegador antes de enviar |
| 6. Reconhecer em vez de lembrar | O carrinho mostra foto, nome e preço de cada item; o pedido mostra os itens comprados |
| 7. Flexibilidade e eficiência | Dá para montar o carrinho sem conta; o login só é pedido na finalização |
| 8. Design estético e minimalista | Cada tela tem uma ação principal; textos curtos |
| 9. Ajudar a reconhecer e corrigir erros | Mensagens que dizem o que fazer (ver tabela abaixo) |
| 10. Ajuda e documentação | Manual de uso em `docs/situacao-2-desenvolvimento/manual-de-uso.md` |

## 6. Mensagens de erro

As mensagens são em português, dizem o que aconteceu e o que fazer. Erros inesperados do servidor nunca mostram detalhes técnicos.

| Situação | Mensagem |
|---|---|
| Campo vazio no cadastro | Preencha todos os campos. |
| E-mail mal digitado | Digite um e-mail válido. |
| Senha curta | A senha precisa ter pelo menos 6 caracteres. |
| Senhas diferentes | As senhas não são iguais. |
| E-mail já usado | Este e-mail já está cadastrado. |
| Login errado | E-mail ou senha incorretos. |
| Muitas tentativas | Muitas tentativas erradas. Espere 15 minutos e tente de novo. |
| Sem login | Entre na sua conta para continuar. (leva para a tela de login) |
| Carrinho vazio | Seu carrinho está vazio. |
| Sem endereço | Preencha o telefone e o endereço de entrega. |
| Cupcake indisponível | Este cupcake não está disponível. |
| Servidor desligado | Não foi possível falar com o servidor. Ele está ligado? |
| Banco não criado | O banco ainda não foi criado. Abra primeiro o instalar.html. |
| Erro inesperado | Erro interno no servidor. Tente de novo. |

## 7. Acessibilidade e responsividade

- Menu vira botão (menu "hambúrguer") no celular, com `aria-expanded`.
- Imagens com texto alternativo (`alt`) com o nome do cupcake.
- Contador da sacola com `aria-label` ("Carrinho com 3 itens").
- Campos de formulário com `<label>` e tipos certos (`email`, `password`, `tel`), o que abre o teclado adequado no celular.
- Contraste alto entre texto claro e fundo escuro.
