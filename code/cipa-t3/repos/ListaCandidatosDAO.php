<?php
require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/ListaCandidatos.php";

class ListaCandidatosDAO {
    private $conexao;
    
    public function __construct() {
        $this->conexao = Conexao::pegarConexao();
    }

    public function inserir(ListaCandidatos $model) {
        try {
            $sql = "INSERT INTO lista_candidatos (
                candidato_fk,
                eleicao_fk,
                data_registro_lista_candidato,
                quantidade_votos_lista_candidato
            ) VALUES (
                :candidato_fk,
                :eleicao_fk,
                :data_registro,
                :quantidade_votos
            )";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":candidato_fk", $model->getCandidato_fk(), PDO::PARAM_INT);
            $stmt->bindValue(":eleicao_fk", $model->getEleicao_fk(), PDO::PARAM_INT);
            $stmt->bindValue(":data_registro", $model->getData_registro_lista_candidato(), PDO::PARAM_STR);
            $stmt->bindValue(":quantidade_votos", $model->getQuantidade_votos_lista_candidato(), PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao inserir lista de candidatos: " . $e->getMessage());
        }
    }

    public function atualizarVotos($candidato_fk, $eleicao_fk, $quantidade_votos) {
        try {
            $sql = "UPDATE lista_candidatos SET
                quantidade_votos_lista_candidato = :quantidade_votos
                WHERE candidato_fk = :candidato_fk AND eleicao_fk = :eleicao_fk
            ";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":quantidade_votos", $quantidade_votos, PDO::PARAM_INT);
            $stmt->bindValue(":candidato_fk", $candidato_fk, PDO::PARAM_INT);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao atualizar votos: " . $e->getMessage());
        }
    }

    public function incrementarVoto($candidato_fk, $eleicao_fk) {
        try {
            $sql = "UPDATE lista_candidatos SET
                quantidade_votos_lista_candidato = quantidade_votos_lista_candidato + 1
                WHERE candidato_fk = :candidato_fk AND eleicao_fk = :eleicao_fk
            ";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":candidato_fk", $candidato_fk, PDO::PARAM_INT);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao incrementar voto: " . $e->getMessage());
        }
    }

    public function buscarPorCandidatoEEleicao($candidato_fk, $eleicao_fk) {
        try {
            $sql = "SELECT * FROM lista_candidatos 
                    WHERE candidato_fk = :candidato_fk AND eleicao_fk = :eleicao_fk";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":candidato_fk", $candidato_fk, PDO::PARAM_INT);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return new ListaCandidatos(
                    $resultado["candidato_fk"],
                    $resultado["eleicao_fk"],
                    $resultado["data_registro_lista_candidato"],
                    $resultado["quantidade_votos_lista_candidato"],
                    $resultado["id_lista_candidatc"]
                );
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar lista de candidatos: " . $e->getMessage());
        }
    }

    public function buscarPorEleicao($eleicao_fk) {
        try {
            $sql = "SELECT * FROM lista_candidatos WHERE eleicao_fk = :eleicao_fk";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);
            $stmt->execute();
            $lista = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $resultado) {
                $lista[] = new ListaCandidatos(
                    $resultado["candidato_fk"],
                    $resultado["eleicao_fk"],
                    $resultado["data_registro_lista_candidato"],
                    $resultado["quantidade_votos_lista_candidato"],
                    $resultado["id_lista_candidatc"] ?? null
                );
            }
            return $lista;
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar lista de candidatos por eleição: " . $e->getMessage());
        }
    }
}
