# Documentação do projeto Seu Cupcake

Projeto Integrador Transdisciplinar em Engenharia de Software II.
A documentação está separada pelas situações-problema do roteiro da disciplina.

| Situação | Pasta | Conteúdo |
|---|---|---|
| 1 - Planejamento e análise | [situacao-1-planejamento](situacao-1-planejamento/) | [Requisitos](situacao-1-planejamento/01-requisitos.md), [diagramas UML](situacao-1-planejamento/02-diagramas-uml.md), [banco de dados](situacao-1-planejamento/03-banco-de-dados.md) (conceitual, lógico, físico e dicionário de dados) e [interface (IHC)](situacao-1-planejamento/04-ihc-interface.md) |
| 2 - Desenvolvimento | [situacao-2-desenvolvimento](situacao-2-desenvolvimento/) | [Arquitetura MVC, tratamento de erros e segurança](situacao-2-desenvolvimento/arquitetura-mvc.md) e [manual de uso](situacao-2-desenvolvimento/manual-de-uso.md) |
| 3 - Testes e validação | [situacao-3-testes](situacao-3-testes/) | [Plano de testes](situacao-3-testes/plano-de-testes.md), [resultados](situacao-3-testes/resultados-dos-testes.md), [formulário dos testadores](situacao-3-testes/formulario-testador.md), [relatório de validação](situacao-3-testes/relatorio-de-validacao.md) e [roteiro do vídeo](situacao-3-testes/roteiro-do-video.md) |

## Onde está o código

| Parte | Pasta |
|---|---|
| Front-end (View): páginas HTML, CSS e JavaScript | `*.html`, `admin/`, `css/`, `js/` |
| Back-end em PHP (padrão MVC) | `api/index.php` (roteador), `app/controllers/`, `app/models/`, `app/core/` |
| Testes automáticos | `testes/unitarios/` (PHPUnit), `testes/integracao/` (API), `testes/front/` (JavaScript) |

Os diagramas foram escritos em **Mermaid**, que o GitHub desenha sozinho ao abrir o arquivo `.md`.
