<?php
require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/Eleicao.php";

class EleicaoDAO {
    private $conexao;
    
    public function __construct() {
        $this->conexao = Conexao::pegarConexao();
    }

    public function inserir(Eleicao $model) {
        try {
            $sql = "INSERT INTO eleicao (
                titulo_eleicao,
                descricao_eleicao,
                data_registro_eleicao,
                data_inicio_eleicao,
                data_fim_eleicao,
                ativo_eleicao,
                status_eleicao,
                permite_voto_branco,
                data_comunicacao_sindicato
            ) VALUES (
                :titulo,
                :descricao,
                :data_registro,
                :data_inicio,
                :data_fim,
                :ativo,
                :status,
                :permite_voto_branco,
                :data_comunicacao_sindicato
            )";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":titulo", $model->getTituloEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":descricao", $model->getDescricaoEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":data_registro", $model->getDataRegistroEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":data_inicio", $model->getDataInicioEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":data_fim", $model->getDataFimEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":ativo", $model->getAtivoEleicao(), PDO::PARAM_INT);
            $stmt->bindValue(":status", $model->getStatusEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":permite_voto_branco", $model->getPermiteVotoBranco(), PDO::PARAM_INT);
            $dataComunicacao = $model->getDataComunicacaoSindicato();
            $stmt->bindValue(":data_comunicacao_sindicato", $dataComunicacao ? $dataComunicacao : null, $dataComunicacao ? PDO::PARAM_STR : PDO::PARAM_NULL);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao inserir eleição: " . $e->getMessage());
        }
    }

    public function listarTodos() {
        try {
            $sql = "SELECT * FROM eleicao";
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute();
            $lista = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $eleicao) {
                $lista[] = new Eleicao(
                    $eleicao["titulo_eleicao"],
                    $eleicao["descricao_eleicao"],
                    $eleicao["data_registro_eleicao"],
                    $eleicao["data_inicio_eleicao"],
                    $eleicao["data_fim_eleicao"],
                    $eleicao["ativo_eleicao"],
                    $eleicao["status_eleicao"],
                    $eleicao["permite_voto_branco"],
                    $eleicao["data_comunicacao_sindicato"],
                    $eleicao["id_eleicao"]
                );
            }
            
            return $lista;
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar eleições: " . $e->getMessage());
        }
    }

    public function buscarPorId($id) {
        try {
            $sql = "SELECT * FROM eleicao WHERE id_eleicao = :id";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return new Eleicao(
                    $resultado["titulo_eleicao"],
                    $resultado["descricao_eleicao"],
                    $resultado["data_registro_eleicao"],
                    $resultado["data_inicio_eleicao"],
                    $resultado["data_fim_eleicao"],
                    $resultado["ativo_eleicao"],
                    $resultado["status_eleicao"],
                    $resultado["permite_voto_branco"],
                    $resultado["data_comunicacao_sindicato"],
                    $resultado["id_eleicao"]
                );
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar eleição: " . $e->getMessage());
        }
    }

    public function atualizar(Eleicao $model) {
        try {
            $sql = "UPDATE eleicao SET
                titulo_eleicao = :titulo,
                descricao_eleicao = :descricao,
                data_inicio_eleicao = :data_inicio,
                data_fim_eleicao = :data_fim,
                ativo_eleicao = :ativo,
                status_eleicao = :status,
                permite_voto_branco = :permite_voto_branco,
                data_comunicacao_sindicato = :data_comunicacao_sindicato
                WHERE id_eleicao = :id
            ";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":titulo", $model->getTituloEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":descricao", $model->getDescricaoEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":data_inicio", $model->getDataInicioEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":data_fim", $model->getDataFimEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":ativo", $model->getAtivoEleicao(), PDO::PARAM_INT);
            $stmt->bindValue(":status", $model->getStatusEleicao(), PDO::PARAM_STR);
            $stmt->bindValue(":permite_voto_branco", $model->getPermiteVotoBranco(), PDO::PARAM_INT);
            $dataComunicacao = $model->getDataComunicacaoSindicato();
            $stmt->bindValue(":data_comunicacao_sindicato", $dataComunicacao ? $dataComunicacao : null, $dataComunicacao ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $stmt->bindValue(":id", $model->getIdEleicao(), PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao atualizar eleição: " . $e->getMessage());
        }
    }

    public function listarAtivas() {
        try {
            $sql = "SELECT * FROM eleicao 
                    WHERE ativo_eleicao = 1 AND status_eleicao = 'Votação'
                    ORDER BY data_inicio_eleicao DESC";
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute();
            $lista = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $eleicao) {
                $lista[] = new Eleicao(
                    $eleicao["titulo_eleicao"],
                    $eleicao["descricao_eleicao"],
                    $eleicao["data_registro_eleicao"],
                    $eleicao["data_inicio_eleicao"],
                    $eleicao["data_fim_eleicao"],
                    $eleicao["ativo_eleicao"],
                    $eleicao["status_eleicao"],
                    $eleicao["permite_voto_branco"],
                    $eleicao["data_comunicacao_sindicato"],
                    $eleicao["id_eleicao"]
                );
            }
            return $lista;
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar eleições ativas: " . $e->getMessage());
        }
    }
}
