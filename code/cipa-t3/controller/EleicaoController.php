<?php
require_once __DIR__ . "/../repos/EleicaoDAO.php";
require_once __DIR__ . "/../model/Eleicao.php";

class EleicaoController {
    private $eleicaoDAO;

    public function __construct() {
        $this->eleicaoDAO = new EleicaoDAO();
    }

    public function listarTodas($requisicao) {
        if ($requisicao === "GET") {
            $eleicoes = $this->eleicaoDAO->listarTodos();
            $_SESSION["lista_eleicoes"] = $eleicoes;
            include "./view/eleicao/lista.php";
        }
    }

    public function criar($requisicao) {
        if ($requisicao === "GET") {
            include "./view/eleicao/cadastro.php";
        }

        if ($requisicao === "POST") {
            $model = new Eleicao(
                $_POST["titulo_eleicao"],
                $_POST["descricao_eleicao"],
                date("Y-m-d H:i:s"),
                $_POST["data_inicio_eleicao"],
                $_POST["data_fim_eleicao"],
                isset($_POST["ativo_eleicao"]) ? 1 : 0,
                $_POST["status_eleicao"] ?? "Inscrição",
                isset($_POST["permite_voto_branco"]) ? 1 : 0,
                !empty($_POST["data_comunicacao_sindicato"]) ? $_POST["data_comunicacao_sindicato"] : null
            );

            $resposta = $this->eleicaoDAO->inserir($model);
            if ($resposta) {
                header("Location: /code/cipa-t3/admin/eleicoes");
                exit;
            }
        }
    }

    public function editar($requisicao) {
        if ($requisicao === "GET") {
            $id = $_GET["id_eleicao"] ?? null;
            if ($id) {
                $eleicao = $this->eleicaoDAO->buscarPorId($id);
                if ($eleicao) {
                    $_SESSION["eleicao_editar"] = $eleicao;
                    require_once __DIR__ . "/../repos/CandidatoDAO.php";
                    $candidatoDAO = new CandidatoDAO();
                    $_SESSION["lista_candidatos_eleicao"] = $candidatoDAO->listarPorEleicaoAdmin($id);
                }
            }
            include "./view/eleicao/edita.php";
        }

        if ($requisicao === "POST") {
            $id = $_POST["id_eleicao"] ?? null;
            if (!$id) {
                header("Location: /code/cipa-t3/admin/eleicoes");
                exit;
            }

            $eleicao = $this->eleicaoDAO->buscarPorId($id);
            if (!$eleicao) {
                header("Location: /code/cipa-t3/admin/eleicoes");
                exit;
            }

            $model = new Eleicao(
                $_POST["titulo_eleicao"],
                $_POST["descricao_eleicao"],
                $eleicao->getDataRegistroEleicao(),
                $_POST["data_inicio_eleicao"],
                $_POST["data_fim_eleicao"],
                isset($_POST["ativo_eleicao"]) ? 1 : 0,
                $_POST["status_eleicao"],
                isset($_POST["permite_voto_branco"]) ? 1 : 0,
                !empty($_POST["data_comunicacao_sindicato"]) ? $_POST["data_comunicacao_sindicato"] : null,
                $id
            );

            $resposta = $this->eleicaoDAO->atualizar($model);
            if ($resposta) {
                header("Location: /code/cipa-t3/admin/eleicoes");
                exit;
            }
        }
    }

    public function atualizarStatus($requisicao) {
        if ($requisicao === "POST") {
            $id = $_POST["id_eleicao"] ?? null;
            $status = $_POST["status_eleicao"] ?? null;
            
            if ($id && $status) {
                $eleicao = $this->eleicaoDAO->buscarPorId($id);
                if ($eleicao) {
                    $model = new Eleicao(
                        $eleicao->getTituloEleicao(),
                        $eleicao->getDescricaoEleicao(),
                        $eleicao->getDataRegistroEleicao(),
                        $eleicao->getDataInicioEleicao(),
                        $eleicao->getDataFimEleicao(),
                        $eleicao->getAtivoEleicao(),
                        $status,
                        $eleicao->getPermiteVotoBranco(),
                        $eleicao->getDataComunicacaoSindicato(),
                        $id
                    );
                    $this->eleicaoDAO->atualizar($model);
                }
            }
            header("Location: /code/cipa-t3/admin/eleicoes");
            exit;
        }
    }

    public function listarAtivas($requisicao) {
        if ($requisicao === "GET") {
            $eleicoes = $this->eleicaoDAO->listarAtivas();
            $_SESSION["lista_eleicoes_ativas"] = $eleicoes;
            include "./view/eleicao/ativas.php";
        }
    }
}
