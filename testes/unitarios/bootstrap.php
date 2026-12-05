<?php
// Preparação dos testes unitários (PHPUnit): carrega as classes do back-end.
require __DIR__ . '/../../app/inicio.php';

// Cada teste usa um banco novo na memória, já instalado (tabelas + 5 cupcakes + admin).
// Assim os testes não dependem um do outro e nunca mexem no banco real.
function bancoDeTeste(): PDO
{
    $pdo = Banco::abrir(':memory:');
    (new Instalacao($pdo))->executar();
    return $pdo;
}
