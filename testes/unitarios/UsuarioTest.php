<?php
use PHPUnit\Framework\TestCase;

// Testes do Model Usuario: regras do cadastro, e-mail repetido e login.
class UsuarioTest extends TestCase
{
    private PDO $pdo;
    private Usuario $usuarios;

    protected function setUp(): void
    {
        $this->pdo = bancoDeTeste();
        $this->usuarios = new Usuario($this->pdo);
    }

    public function testCadastroValidoNaoTemErro(): void
    {
        $this->assertSame('', Usuario::validarCadastro('Ana', 'ana@teste.com', '123456', '123456'));
    }

    public function testCamposVaziosSaoRecusados(): void
    {
        $this->assertSame('Preencha todos os campos.', Usuario::validarCadastro('', 'ana@teste.com', '123456', '123456'));
    }

    public function testEmailInvalidoERecusado(): void
    {
        $this->assertSame('Digite um e-mail válido.', Usuario::validarCadastro('Ana', 'ana', '123456', '123456'));
    }

    public function testSenhaCurtaERecusada(): void
    {
        $this->assertSame('A senha precisa ter pelo menos 6 caracteres.', Usuario::validarCadastro('Ana', 'ana@teste.com', '123', '123'));
    }

    public function testSenhasDiferentesSaoRecusadas(): void
    {
        $this->assertSame('As senhas não são iguais.', Usuario::validarCadastro('Ana', 'ana@teste.com', '123456', '654321'));
    }

    public function testEmailENormalizado(): void
    {
        $this->assertSame('ana@teste.com', Usuario::normalizarEmail('  Ana@Teste.COM '));
    }

    public function testCadastrarGravaSenhaCriptografada(): void
    {
        $novo = $this->usuarios->cadastrar('Ana', 'Ana@Teste.com', '123456', '123456');
        $this->assertSame('ana@teste.com', $novo['email']);

        $gravado = $this->usuarios->buscarPorEmail('ana@teste.com');
        $this->assertNotSame('123456', $gravado['senha']);
        $this->assertTrue(password_verify('123456', $gravado['senha']));
    }

    public function testEmailRepetidoDaErro409(): void
    {
        $this->usuarios->cadastrar('Ana', 'ana@teste.com', '123456', '123456');
        try {
            $this->usuarios->cadastrar('Outra Ana', 'ANA@teste.com', '123456', '123456');
            $this->fail('Deveria recusar o e-mail repetido');
        } catch (ErroApi $erro) {
            $this->assertSame(409, $erro->getCode());
        }
    }

    public function testCadastroInvalidoDaErro400(): void
    {
        $this->expectException(ErroApi::class);
        $this->expectExceptionCode(400);
        $this->usuarios->cadastrar('Ana', 'ana', '123456', '123456');
    }

    public function testAutenticarComSenhaCerta(): void
    {
        $admin = $this->usuarios->autenticar('admin@seucupcake.com', 'admin123');
        $this->assertNotNull($admin);
        $this->assertSame(1, (int) $admin['admin']);
    }

    public function testAutenticarComSenhaErrada(): void
    {
        $this->assertNull($this->usuarios->autenticar('admin@seucupcake.com', 'errada'));
        $this->assertNull($this->usuarios->autenticar('ninguem@teste.com', 'admin123'));
    }
}
