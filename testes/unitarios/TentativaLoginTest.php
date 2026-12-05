<?php
use PHPUnit\Framework\TestCase;

// Testes do Model TentativaLogin: bloqueio depois de 5 senhas erradas em 15 minutos.
class TentativaLoginTest extends TestCase
{
    private TentativaLogin $tentativas;
    private int $agora;

    protected function setUp(): void
    {
        $this->tentativas = new TentativaLogin(bancoDeTeste());
        $this->agora = time();
    }

    private function errar(int $vezes, string $email = 'ana@teste.com', string $ip = '10.0.0.1', int $segundosAtras = 0): void
    {
        for ($i = 0; $i < $vezes; $i++) {
            $this->tentativas->anotar($email, $ip, $this->agora - $segundosAtras);
        }
    }

    public function testQuatroErrosAindaNaoBloqueiam(): void
    {
        $this->errar(4);
        $this->assertFalse($this->tentativas->bloqueado('ana@teste.com', '10.0.0.1', $this->agora));
    }

    public function testCincoErrosBloqueiam(): void
    {
        $this->errar(TentativaLogin::LIMITE);
        $this->assertTrue($this->tentativas->bloqueado('ana@teste.com', '10.0.0.1', $this->agora));
    }

    public function testBloqueioValeSoParaOMesmoEmailEIp(): void
    {
        $this->errar(5);
        $this->assertFalse($this->tentativas->bloqueado('outro@teste.com', '10.0.0.1', $this->agora));
        $this->assertFalse($this->tentativas->bloqueado('ana@teste.com', '10.0.0.2', $this->agora));
    }

    public function testErrosAntigosNaoContam(): void
    {
        // 5 erros de 16 minutos atrás: o bloqueio de 15 minutos já passou
        $this->errar(5, 'ana@teste.com', '10.0.0.1', 16 * 60);
        $this->assertFalse($this->tentativas->bloqueado('ana@teste.com', '10.0.0.1', $this->agora));
    }

    public function testLoginCertoZeraAsTentativas(): void
    {
        $this->errar(5);
        $this->tentativas->limpar('ana@teste.com', '10.0.0.1');
        $this->assertFalse($this->tentativas->bloqueado('ana@teste.com', '10.0.0.1', $this->agora));
    }
}
