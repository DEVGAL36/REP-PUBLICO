@echo off
REM Roda todos os testes automaticos do Seu Cupcake:
REM   1. teste da API (testes\integracao\testar_api.php)
REM   2. testes unitarios com o PHPUnit (testes\unitarios)
REM   3. abre o teste do front-end no navegador (testes\front\testar_front.html)
REM A saida fica gravada em docs\situacao-3-testes\evidencias\ como evidencia dos testes.
setlocal
cd /d "%~dp0"

REM --- Prepara o PHP: acha a pasta de extensoes e liga o que faltar ---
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
php %PHPX% -r "exit(extension_loaded('mbstring') ? 0 : 1);" 2>nul
if errorlevel 1 set PHPX=%PHPX% -d extension=mbstring
php %PHPX% -r "exit(extension_loaded('pdo_sqlite') && extension_loaded('mbstring') ? 0 : 1);" 2>nul
if errorlevel 1 (
  echo Nao consegui ligar as extensoes pdo_sqlite e mbstring do PHP. Veja "Problemas comuns" no roteiro.
  pause
  exit /b 1
)

REM --- Baixa o PHPUnit na primeira vez, na pasta ferramentas, que fica fora do Git ---
if not exist "ferramentas\phpunit.phar" (
  echo Baixando o PHPUnit, so na primeira vez...
  if not exist "ferramentas" mkdir "ferramentas"
  curl.exe -sSL -o "ferramentas\phpunit.phar" https://phar.phpunit.de/phpunit-11.phar
  if errorlevel 1 (
    echo Nao consegui baixar o PHPUnit. Confira a internet e rode de novo.
    if exist "ferramentas\phpunit.phar" del "ferramentas\phpunit.phar"
    pause
    exit /b 1
  )
)

REM --- Arquivo de evidencia com data e hora ---
for /f "usebackq delims=" %%q in (`php -r "date_default_timezone_set('America/Sao_Paulo'); echo date('Y-m-d_H-i');"`) do set "QUANDO=%%q"
if not exist "docs\situacao-3-testes\evidencias" mkdir "docs\situacao-3-testes\evidencias"
set "SAIDA=docs\situacao-3-testes\evidencias\testes-%QUANDO%.txt"

> "%SAIDA%" echo Seu Cupcake - resultado dos testes automaticos
>> "%SAIDA%" echo Data e hora: %QUANDO%
>> "%SAIDA%" ver
>> "%SAIDA%" php %PHPX% -r "echo 'PHP ' . PHP_VERSION . PHP_EOL;"
>> "%SAIDA%" echo.
>> "%SAIDA%" echo ===== 1. Teste da API (integracao) =====
echo Rodando o teste da API...
php %PHPX% testes\integracao\testar_api.php >> "%SAIDA%" 2>&1
set "RES_API=%errorlevel%"
>> "%SAIDA%" echo.
>> "%SAIDA%" echo ===== 2. Testes unitarios (PHPUnit) =====
echo Rodando o PHPUnit...
REM A linha "Configuration:" do PHPUnit tem o caminho da pasta, com o nome de usuario
REM do Windows. Ela fica de fora da evidencia, que vai para o GitHub.
php %PHPX% "ferramentas\phpunit.phar" --colors=never > "%TEMP%\cupcake_phpunit.txt" 2>&1
set "RES_UNIT=%errorlevel%"
findstr /v /b /c:"Configuration:" "%TEMP%\cupcake_phpunit.txt" >> "%SAIDA%"
del "%TEMP%\cupcake_phpunit.txt"

type "%SAIDA%"
echo.
echo ==========================================================
if "%RES_API%%RES_UNIT%"=="00" (
  echo TUDO CERTO: teste da API e PHPUnit sem falhas.
) else (
  echo ATENCAO: algum teste falhou. Veja as linhas com FALHOU ou FAILURES acima.
)
echo Resultado gravado em %SAIDA%
echo.
echo Agora vai abrir o teste do front-end no navegador.
echo Confira se aparece "24 OK, 0 falhas" em verde.
echo ==========================================================
if not defined CUPCAKE_SEM_NAVEGADOR start "" "testes\front\testar_front.html"
pause
