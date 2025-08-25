<?php

class CtLogin
{
    public static function logar()
    {
        $usuario = $_POST['usuario'] ?? self::getLoginPage();
        $senha = $_POST['senha'] ?? self::getLoginPage();

        require_once './app/model/mdUsuario.php';

        $login = new MdUsuario([ 'nome'=>$usuario, 'senha'=>$senha ]);

        $result = $login->logar() ?? self::erroMsg(); 
               
        $_SESSION['systemUser'] = $usuario;
        $_SESSION['acessLevel'] = $result['nivel_acesso'];
        header('location:../../');
        exit;
    }
    private static function getLoginPage()
    {
        require_once './app/views/loginpage.php';
        exit;
    }
    private static function erroMsg(){
        echo '<script> 
                alert("usuario ou senha invalidos!");
                window.location.href = "../../";
            </script>';
        exit;
    }
}

?>