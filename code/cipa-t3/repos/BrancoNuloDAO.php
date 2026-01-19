<?php
require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/BrancoNulo.php";

class BrancoNuloDAO {
    private $conexao;
    
    public function __construct() {
        $this->conexao = Conexao::pegarConexao();
    }

    public function inserir(BrancoNulo $model) {
        try {
            $sql = "INSERT INTO branco_nulo (
                eleicao_fk,
                quantidade_branco,
                quantidade_nulo
            ) VALUES (
                :eleicao_fk,
                :quantidade_branco,
                :quantidade_nulo
            )";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":eleicao_fk", $model->getEleicao_fk(), PDO::PARAM_INT);
            $stmt->bindValue(":quantidade_branco", $model->getQuantidade_branco(), PDO::PARAM_INT);
            $stmt->bindValue(":quantidade_nulo", $model->getQuantidade_nulo(), PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao inserir branco/nulo: " . $e->getMessage());
        }
    }

    public function buscarPorEleicao($eleicao_fk) {
        try {
            $sql = "SELECT * FROM branco_nulo WHERE eleicao_fk = :eleicao_fk";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return new BrancoNulo(
                    $resultado["eleicao_fk"],
                    $resultado["quantidade_branco"],
                    $resultado["quantidade_nulo"],
                    $resultado["id_branco_nulo"]
                );
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar branco/nulo: " . $e->getMessage());
        }
    }

    public function incrementarBranco($eleicao_fk) {
        try {
            $sql = "UPDATE branco_nulo SET
                quantidade_branco = quantidade_branco + 1
                WHERE eleicao_fk = :eleicao_fk
            ";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao incrementar branco: " . $e->getMessage());
        }
    }

    public function incrementarNulo($eleicao_fk) {
        try {
            $sql = "UPDATE branco_nulo SET
                quantidade_nulo = quantidade_nulo + 1
                WHERE eleicao_fk = :eleicao_fk
            ";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao incrementar nulo: " . $e->getMessage());
        }
    }

    public function inicializar($eleicao_fk) {
        try {
            $brancoNulo = $this->buscarPorEleicao($eleicao_fk);
            if (!$brancoNulo) {
                $model = new BrancoNulo($eleicao_fk, 0, 0);
                return $this->inserir($model);
            }
            return true;
        } catch (PDOException $e) {
            throw new Exception("Erro ao inicializar branco/nulo: " . $e->getMessage());
        }
    }
}
