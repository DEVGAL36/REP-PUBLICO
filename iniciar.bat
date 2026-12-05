@echo off
REM Liga o servidor do site Seu Cupcake em http://localhost:8000
REM Para desligar, feche esta janela ou aperte Ctrl+C.
cd /d "%~dp0"
echo Site rodando em http://localhost:8000
echo Na primeira vez, abra http://localhost:8000/instalar.php
php -d extension=pdo_sqlite -S localhost:8000
