<?php
require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/Candidato.php";

class CandidatoDAO {
    private $conexao;
    
    public function __construct() {
        $this->conexao = Conexao::pegarConexao();
    }

    public function inserir(Candidato $model) {
        try {
            $sql = "INSERT INTO candidato (
                funcionario_fk,
                foto_candidato,
                numero_candidato,
                data_registro_candidato,
                ativo_candidato,
                status_candidato
            ) VALUES (
                :funcionario_fk,
                :foto,
                :numero,
                :data_registro,
                :ativo,
                :status
            )";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":funcionario_fk", $model->getFuncionario_fk(), PDO::PARAM_INT);
            $stmt->bindValue(":foto", $model->getFoto_candidato(), PDO::PARAM_STR);
            $stmt->bindValue(":numero", $model->getNumero_candidato(), PDO::PARAM_INT);
            $stmt->bindValue(":data_registro", $model->getData_registro_candidato(), PDO::PARAM_STR);
            $stmt->bindValue(":ativo", $model->getAtivo_candidato(), PDO::PARAM_INT);
            $stmt->bindValue(":status", $model->getStatus_candidato(), PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao inserir candidato: " . $e->getMessage());
        }
    }

    public function listarTodos() {
        try {
            $sql = "SELECT c.*, 
                           u.nome_usuario,
                           u.sobrenome_usuario,
                           u.email_usuario,
                           u.data_nascimento_usuario,
                           u.data_contratacao_usuario,
                           u.ativo_usuario,
                           u.adm_usuario,
                           u.matricula_usuario,
                           u.cpf_usuario,
                           u.telefone_usuario,
                           u.codigo_voto_usuario,
                           u.data_codigo_expiracao,
                           u.ultimo_acesso_usuario
                    FROM candidato c 
                    INNER JOIN usuario u ON c.funcionario_fk = u.id_usuario
                    ORDER BY c.data_registro_candidato DESC";
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute();
            $lista = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $candidato) {
                $obj = new Candidato(
                    $candidato["funcionario_fk"],
                    $candidato["foto_candidato"],
                    $candidato["numero_candidato"],
                    $candidato["data_registro_candidato"],
                    $candidato["ativo_candidato"],
                    $candidato["status_candidato"],
                    $candidato["id_candidato"]
                );
                $obj->nome_completo = $candidato["nome_usuario"] . " " . $candidato["sobrenome_usuario"];
                $obj->email_usuario = $candidato["email_usuario"];
                $obj->data_nascimento_usuario = $candidato["data_nascimento_usuario"];
                $obj->data_contratacao_usuario = $candidato["data_contratacao_usuario"];
                $obj->ativo_usuario = $candidato["ativo_usuario"];
                $obj->adm_usuario = $candidato["adm_usuario"];
                $obj->matricula_usuario = $candidato["matricula_usuario"];
                $obj->cpf_usuario = $candidato["cpf_usuario"];
                $obj->telefone_usuario = $candidato["telefone_usuario"];
                $obj->codigo_voto_usuario = $candidato["codigo_voto_usuario"];
                $obj->data_codigo_expiracao = $candidato["data_codigo_expiracao"];
                $obj->ultimo_acesso_usuario = $candidato["ultimo_acesso_usuario"];
                $lista[] = $obj;
            }
            return $lista;
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar candidatos: " . $e->getMessage());
        }
    }

    public function buscarPorId($id) {
        try {
            $sql = "SELECT c.*, u.nome_usuario, u.sobrenome_usuario 
                    FROM candidato c 
                    INNER JOIN usuario u ON c.funcionario_fk = u.id_usuario
                    WHERE c.id_candidato = :id";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                $obj = new Candidato(
                    $resultado["funcionario_fk"],
                    $resultado["foto_candidato"],
                    $resultado["numero_candidato"],
                    $resultado["data_registro_candidato"],
                    $resultado["ativo_candidato"],
                    $resultado["status_candidato"],
                    $resultado["id_candidato"]
                );
                $obj->nome_completo = $resultado["nome_usuario"] . " " . $resultado["sobrenome_usuario"];
                return $obj;
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar candidato: " . $e->getMessage());
        }
    }

    public function buscarPorFuncionario($funcionario_fk) {
        try {
            $sql = "SELECT * FROM candidato WHERE funcionario_fk = :funcionario_fk";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":funcionario_fk", $funcionario_fk, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return new Candidato(
                    $resultado["funcionario_fk"],
                    $resultado["foto_candidato"],
                    $resultado["numero_candidato"],
                    $resultado["data_registro_candidato"],
                    $resultado["ativo_candidato"],
                    $resultado["status_candidato"],
                    $resultado["id_candidato"]
                );
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar candidato: " . $e->getMessage());
        }
    }

    public function atualizar(Candidato $model) {
        try {
            $sql = "UPDATE candidato SET
                foto_candidato = :foto,
                numero_candidato = :numero,
                ativo_candidato = :ativo,
                status_candidato = :status
                WHERE id_candidato = :id
            ";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":foto", $model->getFoto_candidato(), PDO::PARAM_STR);
            $stmt->bindValue(":numero", $model->getNumero_candidato(), PDO::PARAM_INT);
            $stmt->bindValue(":ativo", $model->getAtivo_candidato(), PDO::PARAM_INT);
            $stmt->bindValue(":status", $model->getStatus_candidato(), PDO::PARAM_STR);
            $stmt->bindValue(":id", $model->getId_candidato(), PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao atualizar candidato: " . $e->getMessage());
        }
    }

    public function listarPorEleicao($eleicao_fk) {
        try {
            $sql = "SELECT c.*, u.nome_usuario, u.sobrenome_usuario, lc.quantidade_votos_lista_candidato
                    FROM lista_candidatos lc
                    INNER JOIN candidato c ON lc.candidato_fk = c.id_candidato
                    INNER JOIN usuario u ON c.funcionario_fk = u.id_usuario
                    WHERE lc.eleicao_fk = :eleicao_fk AND c.status_candidato = 'Aprovado' AND c.ativo_candidato = 1
                    ORDER BY c.numero_candidato";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);
            $stmt->execute();
            $lista = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $candidato) {
                $obj = new Candidato(
                    $candidato["funcionario_fk"],
                    $candidato["foto_candidato"],
                    $candidato["numero_candidato"],
                    $candidato["data_registro_candidato"],
                    $candidato["ativo_candidato"],
                    $candidato["status_candidato"],
                    $candidato["id_candidato"]
                );
                $obj->nome_completo = $candidato["nome_usuario"] . " " . $candidato["sobrenome_usuario"];
                $obj->quantidade_votos = $candidato["quantidade_votos_lista_candidato"];
                $lista[] = $obj;
            }
            return $lista;
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar candidatos por eleição: " . $e->getMessage());
        }
    }

    public function listarPorEleicaoAdmin($eleicao_fk) {
        try {
            $sql = "SELECT c.*, 
                           u.nome_usuario,
                           u.sobrenome_usuario,
                           u.email_usuario,
                           u.data_nascimento_usuario,
                           u.data_contratacao_usuario,
                           u.ativo_usuario,
                           u.adm_usuario,
                           u.matricula_usuario,
                           u.cpf_usuario,
                           u.telefone_usuario,
                           u.codigo_voto_usuario,
                           u.data_codigo_expiracao,
                           u.ultimo_acesso_usuario,
                           lc.quantidade_votos_lista_candidato,
                           lc.data_registro_lista_candidato
                    FROM lista_candidatos lc
                    INNER JOIN candidato c ON lc.candidato_fk = c.id_candidato
                    INNER JOIN usuario u ON c.funcionario_fk = u.id_usuario
                    WHERE lc.eleicao_fk = :eleicao_fk
                    ORDER BY c.data_registro_candidato DESC";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);
            $stmt->execute();
            $lista = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $candidato) {
                $obj = new Candidato(
                    $candidato["funcionario_fk"],
                    $candidato["foto_candidato"],
                    $candidato["numero_candidato"],
                    $candidato["data_registro_candidato"],
                    $candidato["ativo_candidato"],
                    $candidato["status_candidato"],
                    $candidato["id_candidato"]
                );
                $obj->nome_completo = $candidato["nome_usuario"] . " " . $candidato["sobrenome_usuario"];
                $obj->email_usuario = $candidato["email_usuario"];
                $obj->data_nascimento_usuario = $candidato["data_nascimento_usuario"];
                $obj->data_contratacao_usuario = $candidato["data_contratacao_usuario"];
                $obj->ativo_usuario = $candidato["ativo_usuario"];
                $obj->adm_usuario = $candidato["adm_usuario"];
                $obj->matricula_usuario = $candidato["matricula_usuario"];
                $obj->cpf_usuario = $candidato["cpf_usuario"];
                $obj->telefone_usuario = $candidato["telefone_usuario"];
                $obj->codigo_voto_usuario = $candidato["codigo_voto_usuario"];
                $obj->data_codigo_expiracao = $candidato["data_codigo_expiracao"];
                $obj->ultimo_acesso_usuario = $candidato["ultimo_acesso_usuario"];
                $obj->quantidade_votos = $candidato["quantidade_votos_lista_candidato"];
                $obj->data_registro_lista = $candidato["data_registro_lista_candidato"];
                $lista[] = $obj;
            }
            return $lista;
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar candidatos por eleição (admin): " . $e->getMessage());
        }
    }

    public function buscarPorNumeroEEleicao($numero_candidato, $eleicao_fk) {
        try {
            $sql = "SELECT c.* FROM candidato c
                    INNER JOIN lista_candidatos lc ON c.id_candidato = lc.candidato_fk
                    WHERE c.numero_candidato = :numero AND lc.eleicao_fk = :eleicao_fk
                    AND c.status_candidato = 'Aprovado' AND c.ativo_candidato = 1";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":numero", $numero_candidato, PDO::PARAM_INT);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return new Candidato(
                    $resultado["funcionario_fk"],
                    $resultado["foto_candidato"],
                    $resultado["numero_candidato"],
                    $resultado["data_registro_candidato"],
                    $resultado["ativo_candidato"],
                    $resultado["status_candidato"],
                    $resultado["id_candidato"]
                );
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar candidato: " . $e->getMessage());
        }
    }
}
