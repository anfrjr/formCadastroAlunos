<?php

class CtAluno
{
    private static $model = "./app/model/mdAluno.php";
    public static function cadastro()
    {
        require_once "./app/views/cadastro_aluno.php";
        exit;
    }
    public static function salvar()
    {
        $aluno = $_POST ?? self::alertMsg("Erro na captação dos dados!","../aluno/cadastro");        
        require_once self::$model;
        $msgCadastro = MdAluno::salvar($aluno);
        self::alertMsg($msgCadastro,"../aluno/buscar");
    }
    public static function buscar()
    {
        $nomeBusca = $_POST['nome'] ?? '';
        require_once self::$model;
        $alunosEncontrados = MdAluno::buscar($nomeBusca);
        require_once "./app/views/buscar_aluno.php";
        exit;
    }
    public static function editar()
    {
        $id = $_POST['id'] ?? self::redirecionar('../aluno/buscar');
        require_once self::$model;
        $resultado = MdAluno::buscarId($id);
        if (count($resultado) < 1) self::alertMsg("Aluno não encontrado!","../aluno/buscar");
        $dados = $resultado[0];
        require_once "./app/views/edit_aluno.php";
        exit;
    }
    public static function alterar()
    {
        $aluno = $_POST ?? self::alertMsg("Erro na captação dos dados!","../aluno/buscar");
        require_once self::$model;
        $result = MdAluno::editar($aluno);
        self::alertMsg($result,"../aluno/buscar");
        exit;
    }
    public static function print()
    {
        $id = $_POST['id'] ?? self::alertMsg("erro na captação dos dasos","../aluno/buscar");
        require_once self::$model;
        $resultado = MdAluno::buscarId($id);
        if (count($resultado) < 1) self::alertMsg("Aluno não encontrado!","../aluno/buscar");
        $dados = $resultado[0];
        require_once "./app/views/alunoPrint.php";
        exit;
    }
    public static function excluir()
    {
        $id = $_POST['id'] ?? self::redirecionar('../aluno/buscar');
        require_once self::$model;
        alertMsg( MdAluno::excluir($id) , '../' );
    }
    private static function alertMsg($msg,$destino)
    {
        echo '
                <script>
                    alert("' . $msg . '");
                    window.location.href = "' . $destino . '"; 
                </script>
            ';
        exit;
    }
    private static function redirecionar($destino)
    {
        header('location:'.$destino);
        exit;
    }
    
}

?>