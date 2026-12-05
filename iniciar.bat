@echo off
REM Liga o servidor do site Seu Cupcake em http://localhost:8000
REM Para desligar, feche esta janela ou aperte Ctrl+C.
setlocal
cd /d "%~dp0"

REM --- Prepara o PHP: acha a pasta de extensoes e liga o SQLite se faltar ---
where php >nul 2>nul
if errorlevel 1 (
  echo O PHP nao foi encontrado. Instale o PHP e feche e abra esta janela de novo.
  pause
  exit /b 1
)
for /f "usebackq delims=" %%d in (`php -n -r "echo dirname(PHP_BINARY);"`) do set "PHPDIR=%%d"
set PHPX=-d "extension_dir=%PHPDIR%\ext"
php %PHPX% -r "exit(extension_loaded('pdo_sqlite') ? 0 : 1);" 2>nul
if errorlevel 1 set PHPX=%PHPX% -d extension=pdo_sqlite
php %PHPX% -r "exit(extension_loaded('pdo_sqlite') ? 0 : 1);" 2>nul
if errorlevel 1 (
  echo Nao consegui ligar o SQLite do PHP. Veja "Problemas comuns" no roteiro.
  pause
  exit /b 1
)

echo Site rodando em http://localhost:8000
echo Na primeira vez, abra http://localhost:8000/instalar.html
echo Para desligar, feche esta janela.
php %PHPX% -S localhost:8000 servidor.php
