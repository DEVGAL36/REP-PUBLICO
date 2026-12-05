<?php
// Roteador do servidor de testes do PHP (usado pelo iniciar.bat: php -S localhost:8000 servidor.php).
// Impede abrir pelo navegador as pastas que não são páginas:
// o banco de dados (senhas e pedidos), o código do back-end e os testes.
// Em hospedagem com Apache, o mesmo papel é feito pelos arquivos .htaccess.

$caminho = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$bloqueadas = ['/banco', '/app', '/testes', '/ferramentas', '/vendor'];

foreach ($bloqueadas as $pasta) {
    if (stripos($caminho, $pasta) === 0 && (strlen($caminho) == strlen($pasta) || $caminho[strlen($pasta)] == '/')) {
        http_response_code(403);
        echo 'Acesso negado.';
        return true;
    }
}

// Arquivos ocultos (.htaccess, .gitignore) e arquivos de configuração também ficam fechados
if (preg_match('#/\.|composer\.(json|lock)$|phpunit\.xml$|servidor\.php$#i', $caminho)) {
    http_response_code(403);
    echo 'Acesso negado.';
    return true;
}

// O resto (páginas, css, js, api) segue normalmente
return false;
