<?php

class MdAluno
{
    private static $conexao = './config/conexao.php';   //caminho da conexao com o banco de dados
    public static function salvar($aluno)
    {
        require_once self::$conexao;
        $resutl = self::buscar($aluno['nome']);

        if (!empty($resutl)) {
            foreach ($resutl as $value) {
                if (
                    isset($aluno['mae_nome']) &&
                    $aluno['mae_nome'] == $value['mae_nome']
                ) {
                    return "aluno ja cadastrado";
                }
            }
        }

        $dados = self::validarAluno($aluno) ?? null;
        
        if ($dados === null)  return "Dados invalidos!";

        try {
            $sql = "INSERT INTO cadastro_participante (
                nome, nascimento, endereco, cor, bairro, sexo, escola, serie, irmaos,
                mae_nome, mae_telefone, mae_trabalho, mae_escolaridade, mae_religiao,
                pai_nome, pai_telefone, pai_trabalho, pai_escolaridade, pai_religiao
                ) VALUES (
                :nome, :nascimento, :endereco, :cor, :bairro, :sexo, :escola, :serie, :irmaos,
                :mae_nome, :mae_telefone, :mae_trabalho, :mae_escolaridade, :mae_religiao,
                :pai_nome, :pai_telefone, :pai_trabalho, :pai_escolaridade, :pai_religiao
                )";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($dados);

            return "Aluno Cadastrado com Sucesso!";

        } catch (PDOException $e) {
            return "Erro ao efetuar o Cadastro!";
        }
    }
    public static function buscar($nomeAluno)
    {
        $nomeAluno = ( self::validarNome($nomeAluno) ) ? $nomeAluno : '';
        require self::$conexao;
        $termoBusca = '%' . $nomeAluno . '%';
        $sql = "SELECT * FROM cadastro_participante WHERE nome LIKE :nome";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $termoBusca, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
    public static function buscarId($id)
    {
        if ( !self::validarId($id) ) return "ID inválido!";
        require self::$conexao;
        $termoBusca = '%' . $id . '%';
        $sql = "SELECT * FROM cadastro_participante WHERE id LIKE :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $termoBusca, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function editar($aluno)
    {

        require_once self::$conexao;
        $dados = self::validarAluno($aluno);
        if ($dados === false) return " Dados invalidos! ";
        $dados['id'] = $aluno['id'];
        try {
            $sql = "UPDATE cadastro_participante 
                    SET nome = :nome, nascimento = :nascimento, endereco = :endereco, cor = :cor, bairro = :bairro, sexo = :sexo, escola = :escola, serie = :serie, irmaos = :irmaos, 
                        mae_nome = :mae_nome, mae_telefone = :mae_telefone, mae_trabalho = :mae_trabalho, mae_escolaridade = :mae_escolaridade, mae_religiao = :mae_religiao, 
                        pai_nome = :pai_nome, pai_telefone = :pai_telefone, pai_trabalho = :pai_trabalho, pai_escolaridade = :pai_escolaridade, pai_religiao = :pai_religiao
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($dados);

            return "Aluno alterado com Sucesso!";

        } catch (PDOException $e) {
            return "Erro ao alterar o Cadastro!";
        }
    }
    private static function validarAluno($aluno)
    {
        $dados = [];
        $campos = [
            'nome',
            'nascimento',
            'endereco',
            'cor',
            'bairro',
            'sexo',
            'escola',
            'serie',
            'irmaos',
            'mae_nome',
            'mae_telefone',
            'mae_trabalho',
            'mae_escolaridade',
            'mae_religiao',
            'pai_nome',
            'pai_telefone',
            'pai_trabalho',
            'pai_escolaridade',
            'pai_religiao'
        ];
        foreach ($campos as $campo) {
            if (
                !array_key_exists($campo, $aluno) ||
                !preg_match("/^[\p{L}\p{N}\/\-\s\.,]+$/u", $aluno[$campo])
            )
                return false;

            $dados[":$campo"] = $aluno[$campo];
        }

        return $dados;
    }
    public static function excluir($id)
    {
        if ( !self::validarId($id) ) return "ID inválido!";
        require_once self::$conexao;
        try {
            $sql = "DELETE FROM cadastro_participante WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return "Aluno excluído com sucesso!";
        } catch (PDOException $e) {
            return "Erro ao excluir o Aluno!";
        }
    }
    private static function validarId($id)
    {
        return preg_match('/^[1-9][0-9]*$/', $id);
    }
    private static function validarNome($nome)
    {
        return preg_match('/^[\p{L}\s]+$/u', $nome);
    }
}

?>