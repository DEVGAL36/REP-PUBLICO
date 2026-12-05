<?php
// Conexão com o banco SQLite.

class Banco
{
    // Abre o banco do site. Se existir a variável de ambiente CUPCAKE_BANCO, usa esse
    // arquivo no lugar do banco real (os testes usam isso para não sujar o banco real).
    public static function conectar(): PDO
    {
        $arquivo = getenv('CUPCAKE_BANCO');
        if ($arquivo == '') {
            $pasta = dirname(__DIR__, 2) . '/banco';
            if (!is_dir($pasta)) {
                mkdir($pasta);
            }
            // Em hospedagem com Apache, impede baixar o arquivo do banco pelo navegador
            if (!is_file($pasta . '/.htaccess')) {
                file_put_contents($pasta . '/.htaccess', "Require all denied\n");
            }
            $arquivo = $pasta . '/cupcake.db';
        }
        return self::abrir($arquivo);
    }

    // Abre um arquivo SQLite qualquer (os testes do PHPUnit usam ':memory:', um banco na memória)
    public static function abrir(string $arquivo): PDO
    {
        $pdo = new PDO('sqlite:' . $arquivo);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        return $pdo;
    }

    // Verdadeiro se as tabelas já foram criadas pelo instalador
    public static function instalado(PDO $pdo): bool
    {
        $tabela = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'produtos'")->fetch();
        return $tabela !== false;
    }
}
