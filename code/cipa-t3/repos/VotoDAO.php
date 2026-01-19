<?php
require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/Voto.php";

class VotoDAO {
    private $conexao;
    
    public function __construct() {
        $this->conexao = Conexao::pegarConexao();
    }

    public function inserir(Voto $model) {
        try {
            $sql = "INSERT INTO voto (
                funcionario_fk,
                eleicao_fk,
                data_hora_voto
            ) VALUES (
                :funcionario_fk,
                :eleicao_fk,
                :data_hora_voto
            )";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":funcionario_fk", $model->getFuncionario_fk(), PDO::PARAM_INT);
            $stmt->bindValue(":eleicao_fk", $model->getEleicao_fk(), PDO::PARAM_INT);
            $stmt->bindValue(":data_hora_voto", $model->getData_hora_voto(), PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao inserir voto: " . $e->getMessage());
        }
    }

    public function verificarVoto($funcionario_fk, $eleicao_fk) {
        try {
            $sql = "SELECT * FROM voto WHERE funcionario_fk = :funcionario_fk AND eleicao_fk = :eleicao_fk";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":funcionario_fk", $funcionario_fk, PDO::PARAM_INT);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
        } catch (PDOException $e) {
            throw new Exception("Erro ao verificar voto: " . $e->getMessage());
        }
    }

    public function buscarVotoPorEleitorEEleicao($funcionario_fk, $eleicao_fk) {
        try {
            $sql = "SELECT * FROM voto WHERE funcionario_fk = :funcionario_fk AND eleicao_fk = :eleicao_fk";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":funcionario_fk", $funcionario_fk, PDO::PARAM_INT);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return new Voto(
                    $resultado["funcionario_fk"],
                    $resultado["eleicao_fk"],
                    $resultado["data_hora_voto"],
                    $resultado["id_voto"]
                );
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar voto: " . $e->getMessage());
        }
    }

    public function listarFuncionariosSemVoto($eleicao_fk) {
        try {
            $sql = "SELECT u.* FROM usuario u
                    WHERE u.ativo_usuario = 1
                    AND u.id_usuario NOT IN (
                        SELECT v.funcionario_fk FROM voto v WHERE v.eleicao_fk = :eleicao_fk
                    )
                    ORDER BY u.nome_usuario, u.sobrenome_usuario";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);
            $stmt->execute();
            require_once __DIR__ . "/../model/Usuario.php";
            $lista = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $usuario) {
                $lista[] = new Usuario(
                    $usuario["nome_usuario"],
                    $usuario["sobrenome_usuario"],
                    $usuario["email_usuario"],
                    $usuario["senha_usuario"],
                    $usuario["data_contratacao_usuario"],
                    $usuario["data_nascimento_usuario"],
                    $usuario["ativo_usuario"],
                    $usuario["adm_usuario"],
                    $usuario["matricula_usuario"],
                    $usuario["cpf_usuario"],
                    $usuario["telefone_usuario"],
                    $usuario["codigo_voto_usuario"],
                    $usuario["data_codigo_expiracao"],
                    $usuario["ultimo_acesso_usuario"],
                    $usuario["id_usuario"]
                );
            }
            return $lista;
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar funcionários sem voto: " . $e->getMessage());
        }
    }
}
