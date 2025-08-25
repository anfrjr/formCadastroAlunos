<?php

class MdUsuario
{
    private $user, $pass, $acess;
    private static $conexao = './config/conexao.php';

    public function __construct($userDados) //['nome'=>'nome','senha'=>'senha','nivel'=>'nivel']
    {
        $this->user = ( $this->validarUsuario($userDados['nome'])) ? $userDados['nome'] : NULL;
        $this->pass = ( $this->validarSenha($userDados['senha'])) ? $userDados['senha'] : NULL;
        $this->acess = $userDados['nivel'] ?? '0';
    }
    public function addUsuario()
    {
        if (!$this->user) return "Nome de usuario invalido!";
        if (!$this->pass) return "Senha invalida";

        require_once self::$conexao;
        if (!empty($this->existUsuario()))
            return "usuario ja cadastrado";
        $dados = [
            ':usuario' => $this->user,
            ':senha_hash' => password_hash($this->pass, PASSWORD_BCRYPT),
            ':acess' => $this->acess
        ];

        try {
            $sql = "INSERT INTO usuarios (usuario, senha_hash, acess) 
            VALUES (:usuario,:senha_hash,:acess)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($dados);
            return "cadastrado com sucesso";
        } catch (PDOException $e) {
            return "Erro ao efetuar o Cadastro!";
        }

    }

    public static function listUsuarios()
    {
        require self::$conexao;
        $sql = "SELECT usuario,senha_hash,acess FROM usuarios";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    private function existUsuario()
    {
        require self::$conexao;
        $sql = "SELECT * FROM usuarios WHERE usuario LIKE ? ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$this->user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    private function validarUsuario($usuario)
    {
        return isset($usuario) &&
            !empty($usuario) &&
            preg_match('/^[\p{L} ]+$/u', $usuario);
    }
    private function validarSenha($senha)
    {
        return isset($senha) &&
            !empty($senha);
    }
    public function logar()
    {
        if (
            !empty($dadosUsuario = $this->existUsuario()) &&
            password_verify($this->pass, $dadosUsuario[0]['senha_hash'])
        ) {
            return ['msg' => 'Usuario e senha valido', 'nivel_acesso' => $dadosUsuario[0]['acess']];
        }
        return null;
    }
}

?>