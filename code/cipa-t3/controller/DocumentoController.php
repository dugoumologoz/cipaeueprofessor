<?php
require_once __DIR__ . "/../repos/DocumentoDAO.php";
require_once __DIR__ . "/../model/Documento.php";

class DocumentoController {
    private $documentoDAO;

    public function __construct() {
        $this->documentoDAO = new DocumentoDAO();
    }

    public function criar($requisicao) {
        if ($requisicao === "GET") {
            require_once __DIR__ . "/../repos/EleicaoDAO.php";
            $eleicaoDAO = new EleicaoDAO();
            $eleicoes = $eleicaoDAO->listarTodos();
            $_SESSION["lista_eleicoes"] = $eleicoes;
            include "./view/documento/cadastro.php";
        }

        if ($requisicao === "POST") {
            // Upload do documento PDF
            $arquivo = null;
            if (isset($_FILES["arquivo_documento"]) && $_FILES["arquivo_documento"]["error"] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . "/../uploads/documentos/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $extensao = pathinfo($_FILES["arquivo_documento"]["name"], PATHINFO_EXTENSION);
                if (strtolower($extensao) !== "pdf") {
                    $_SESSION["erro"] = "Apenas arquivos PDF são permitidos";
                    header("Location: /code/cipa-t3/admin/documentos/criar");
                    exit;
                }
                $nomeArquivo = uniqid() . ".pdf";
                $caminhoCompleto = $uploadDir . $nomeArquivo;
                if (move_uploaded_file($_FILES["arquivo_documento"]["tmp_name"], $caminhoCompleto)) {
                    $arquivo = "uploads/documentos/" . $nomeArquivo;
                }
            }

            $model = new Documento(
                $_POST["eleicao_fk"],
                $_POST["titulo_documento"],
                $_POST["tipo_documento"],
                $arquivo,
                date("Y-m-d H:i:s"),
                $_POST["data_inicio_documento"],
                $_POST["data_fim_documento"]
            );

            $resposta = $this->documentoDAO->inserir($model);
            if ($resposta) {
                header("Location: /code/cipa-t3/admin/documentos");
                exit;
            }
        }
    }

    public function listarTodos($requisicao) {
        if ($requisicao === "GET") {
            $documentos = $this->documentoDAO->listarTodos();
            $_SESSION["lista_documentos"] = $documentos;
            include "./view/documento/lista.php";
        }
    }

    public function visualizar($requisicao) {
        if ($requisicao === "GET") {
            $id = $_GET["id_documento"] ?? null;
            if ($id) {
                $documento = $this->documentoDAO->buscarPorId($id);
                if ($documento) {
                    $_SESSION["documento_visualizar"] = $documento;
                    include "./view/documento/visualizar.php";
                    return;
                }
            }
            header("Location: /code/cipa-t3/eleitor/documentos");
            exit;
        }
    }

    public function listarPorEleicao($requisicao) {
        if ($requisicao === "GET") {
            $eleicao_fk = $_GET["eleicao_fk"] ?? null;
            if ($eleicao_fk) {
                $documentos = $this->documentoDAO->listarPorEleicao($eleicao_fk);
                $_SESSION["lista_documentos_eleicao"] = $documentos;
                require_once __DIR__ . "/../repos/EleicaoDAO.php";
                $eleicaoDAO = new EleicaoDAO();
                $_SESSION["eleicao_documentos"] = $eleicaoDAO->buscarPorId($eleicao_fk);
            }
            include "./view/documento/lista_eleicao.php";
        }
    }

    public function excluir($requisicao) {
        if ($requisicao === "POST") {
            $id = $_POST["id_documento"] ?? null;
            if ($id) {
                $documento = $this->documentoDAO->buscarPorId($id);
                if ($documento && $documento->getArquivo_documento()) {
                    // Remover arquivo físico
                    $caminhoArquivo = __DIR__ . "/../" . $documento->getArquivo_documento();
                    if (file_exists($caminhoArquivo)) {
                        unlink($caminhoArquivo);
                    }
                }
                $this->documentoDAO->excluir($id);
            }
            header("Location: /code/cipa-t3/admin/documentos");
            exit;
        }
    }
}
