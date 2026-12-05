<?php
// Início do back-end: carrega as classes automaticamente.
// Usado pelo roteador (api/index.php) e pelos testes do PHPUnit.
//
// Organização MVC:
//   app/models/       Model: dados e regras de negócio (falam com o banco)
//   app/controllers/  Controller: recebe o pedido, chama os models e monta a resposta
//   app/core/         peças de apoio (conexão, requisição, resposta, erro)
//   páginas .html + js/  View: o que o usuário vê

date_default_timezone_set('America/Sao_Paulo');

// Quando o código usa uma classe (ex.: new Produto), o PHP procura o arquivo nestas pastas
spl_autoload_register(function ($classe) {
    foreach (['core', 'models', 'controllers'] as $pasta) {
        $arquivo = __DIR__ . '/' . $pasta . '/' . $classe . '.php';
        if (is_file($arquivo)) {
            require $arquivo;
            return;
        }
    }
});
