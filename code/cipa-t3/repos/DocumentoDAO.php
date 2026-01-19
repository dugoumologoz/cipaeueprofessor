<?php
require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../model/Documento.php";

class DocumentoDAO {
    private $conexao;
    
    public function __construct() {
        $this->conexao = Conexao::pegarConexao();
    }

    public function inserir(Documento $model) {
        try {
            $sql = "INSERT INTO documentos (
                eleicao_fk,
                titulo_documento,
                tipo_documento,
                arquivo_documento,
                data_registro_documento,
                data_inicio_documento,
                data_fim_documento
            ) VALUES (
                :eleicao_fk,
                :titulo,
                :tipo,
                :arquivo,
                :data_registro,
                :data_inicio,
                :data_fim
            )";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":eleicao_fk", $model->getEleicao_fk(), PDO::PARAM_INT);
            $stmt->bindValue(":titulo", $model->getTitulo_documento(), PDO::PARAM_STR);
            $stmt->bindValue(":tipo", $model->getTipo_documento(), PDO::PARAM_STR);
            $stmt->bindValue(":arquivo", $model->getArquivo_documento(), PDO::PARAM_STR);
            $stmt->bindValue(":data_registro", $model->getData_registro_documento(), PDO::PARAM_STR);
            $stmt->bindValue(":data_inicio", $model->getData_inicio_documento(), PDO::PARAM_STR);
            $stmt->bindValue(":data_fim", $model->getData_fim_documento(), PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao inserir documento: " . $e->getMessage());
        }
    }

    public function listarTodos() {
        try {
            $sql = "SELECT d.*, e.titulo_eleicao 
                    FROM documentos d
                    INNER JOIN eleicao e ON d.eleicao_fk = e.id_eleicao
                    ORDER BY d.data_registro_documento DESC";
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute();
            $lista = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $documento) {
                $obj = new Documento(
                    $documento["eleicao_fk"],
                    $documento["titulo_documento"],
                    $documento["tipo_documento"],
                    $documento["arquivo_documento"],
                    $documento["data_registro_documento"],
                    $documento["data_inicio_documento"],
                    $documento["data_fim_documento"],
                    $documento["id_documento"]
                );
                $obj->titulo_eleicao = $documento["titulo_eleicao"];
                $lista[] = $obj;
            }
            return $lista;
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar documentos: " . $e->getMessage());
        }
    }

    public function buscarPorId($id) {
        try {
            $sql = "SELECT d.*, e.titulo_eleicao 
                    FROM documentos d
                    INNER JOIN eleicao e ON d.eleicao_fk = e.id_eleicao
                    WHERE d.id_documento = :id";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                $obj = new Documento(
                    $resultado["eleicao_fk"],
                    $resultado["titulo_documento"],
                    $resultado["tipo_documento"],
                    $resultado["arquivo_documento"],
                    $resultado["data_registro_documento"],
                    $resultado["data_inicio_documento"],
                    $resultado["data_fim_documento"],
                    $resultado["id_documento"]
                );
                $obj->titulo_eleicao = $resultado["titulo_eleicao"];
                return $obj;
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar documento: " . $e->getMessage());
        }
    }

    public function listarPorEleicao($eleicao_fk) {
        try {
            $sql = "SELECT * FROM documentos WHERE eleicao_fk = :eleicao_fk 
                    ORDER BY data_registro_documento DESC";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":eleicao_fk", $eleicao_fk, PDO::PARAM_INT);
            $stmt->execute();
            $lista = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $documento) {
                $lista[] = new Documento(
                    $documento["eleicao_fk"],
                    $documento["titulo_documento"],
                    $documento["tipo_documento"],
                    $documento["arquivo_documento"],
                    $documento["data_registro_documento"],
                    $documento["data_inicio_documento"],
                    $documento["data_fim_documento"],
                    $documento["id_documento"]
                );
            }
            return $lista;
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar documentos por eleição: " . $e->getMessage());
        }
    }

    public function excluir($id) {
        try {
            $sql = "DELETE FROM documentos WHERE id_documento = :id";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Erro ao excluir documento: " . $e->getMessage());
        }
    }
}
