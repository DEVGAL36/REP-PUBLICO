<?php
// Arquivo de conexão: todas as páginas incluem este arquivo no começo.

// Liga a sessão (guarda o login e o carrinho do visitante)
session_start();

// Horário de Brasília para as datas dos pedidos
date_default_timezone_set('America/Sao_Paulo');

// Cria a pasta do banco se ela ainda não existir
$pasta_banco = __DIR__ . '/../banco';
if (!is_dir($pasta_banco)) {
    mkdir($pasta_banco);
}

// Arquivo do banco. Se existir a variável de ambiente CUPCAKE_BANCO, usa esse
// arquivo no lugar do banco real (serve para os testes não sujarem o banco real).
$arquivo_banco = getenv('CUPCAKE_BANCO');
if ($arquivo_banco == '') {
    $arquivo_banco = $pasta_banco . '/cupcake.db';
}

// Abre a conexão com o banco SQLite
$pdo = new PDO('sqlite:' . $arquivo_banco);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA foreign_keys = ON');

// Se o banco ainda não foi criado, avisa em vez de mostrar um erro
$instalado = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'produtos'")->fetch();
if (!$instalado && basename($_SERVER['SCRIPT_NAME']) != 'instalar.php') {
    echo '<p style="font-family: sans-serif; padding: 20px;">O banco ainda não foi criado. ';
    echo 'Abra primeiro o <a href="/instalar.php">instalar.php</a>.</p>';
    exit;
}

// Funções usadas em várias páginas
require_once __DIR__ . '/funcoes.php';
