<?php
// Sair da conta: apaga os dados da sessão (login e carrinho).
require 'includes/conexao.php';

$_SESSION = [];
session_destroy();

header('Location: index.php');
exit;
