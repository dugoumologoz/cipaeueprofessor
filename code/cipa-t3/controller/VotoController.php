<?php
require_once __DIR__ . "/../repos/VotoDAO.php";
require_once __DIR__ . "/../repos/CandidatoDAO.php";
require_once __DIR__ . "/../repos/ListaCandidatosDAO.php";
require_once __DIR__ . "/../repos/BrancoNuloDAO.php";
require_once __DIR__ . "/../repos/EleicaoDAO.php";
require_once __DIR__ . "/../model/Voto.php";
require_once __DIR__ . "/../model/BrancoNulo.php";

class VotoController {
    private $votoDAO;
    private $candidatoDAO;
    private $listaCandidatosDAO;
    private $brancoNuloDAO;
    private $eleicaoDAO;

    public function __construct() {
        $this->votoDAO = new VotoDAO();
        $this->candidatoDAO = new CandidatoDAO();
        $this->listaCandidatosDAO = new ListaCandidatosDAO();
        $this->brancoNuloDAO = new BrancoNuloDAO();
        $this->eleicaoDAO = new EleicaoDAO();
    }

    public function autenticar($requisicao) {
        if ($requisicao === "GET") {
            include "./view/voto/autenticacao_voto.php";
        }

        if ($requisicao === "POST") {
            require_once __DIR__ . "/../repos/UsuarioDAO.php";
            $usuarioDAO = new UsuarioDAO();
            
            $codigo_voto = $_POST["codigo_voto"] ?? "";
            $cpf = $_POST["cpf_usuario"] ?? "";
            $nome_completo = $_POST["nome_completo"] ?? "";

            if (empty($codigo_voto) || empty($cpf) || empty($nome_completo)) {
                $_SESSION["erro_votacao"] = "Todos os campos são obrigatórios";
                header("Location: /code/cipa-t3/voto/autenticar");
                exit;
            }

            // Validar código de voto
            $usuario = $usuarioDAO->validarCodigoVoto($cpf, $codigo_voto, $nome_completo);
            
            if (!$usuario) {
                $_SESSION["erro_votacao"] = "Código de voto inválido, expirado ou dados não correspondem";
                header("Location: /code/cipa-t3/voto/autenticar");
                exit;
            }

            // Verificar se já votou em alguma eleição ativa
            $eleicoesAtivas = $this->eleicaoDAO->listarAtivas();
            foreach ($eleicoesAtivas as $eleicao) {
                if ($this->votoDAO->verificarVoto($usuario->getIdUsuario(), $eleicao->getIdEleicao())) {
                    $_SESSION["erro_votacao"] = "Você já votou em uma eleição ativa";
                    header("Location: /code/cipa-t3/voto/autenticar");
                    exit;
                }
            }

            // Buscar eleição ativa
            if (empty($eleicoesAtivas)) {
                $_SESSION["erro_votacao"] = "Não há eleições ativas no momento";
                header("Location: /code/cipa-t3/voto/autenticar");
                exit;
            }

            // Usar a primeira eleição ativa (ou pode ser passada por parâmetro)
            $eleicao = $eleicoesAtivas[0];
            
            // Armazenar usuário autenticado temporariamente na sessão
            $_SESSION["usuario_votacao"] = $usuario;
            $_SESSION["eleicao_votacao"] = $eleicao;
            
            header("Location: /code/cipa-t3/voto/votar");
            exit;
        }
    }

    public function votar($requisicao) {
        if ($requisicao === "GET") {
            // Verificar se usuário foi autenticado via código de voto
            $usuario = $_SESSION["usuario_votacao"] ?? null;
            if (!$usuario) {
                header("Location: /code/cipa-t3/voto/autenticar");
                exit;
            }

            $eleicao = $_SESSION["eleicao_votacao"] ?? null;
            if (!$eleicao) {
                header("Location: /code/cipa-t3/voto/autenticar");
                exit;
            }

            // Verificar se já votou
            if ($this->votoDAO->verificarVoto($usuario->getIdUsuario(), $eleicao->getIdEleicao())) {
                $_SESSION["erro"] = "Você já votou nesta eleição";
                unset($_SESSION["usuario_votacao"]);
                unset($_SESSION["eleicao_votacao"]);
                header("Location: /code/cipa-t3/voto/autenticar");
                exit;
            }

            // Buscar candidatos aprovados da eleição
            $candidatos = $this->candidatoDAO->listarPorEleicao($eleicao->getIdEleicao());
            $_SESSION["candidatos_eleicao"] = $candidatos;
            include "./view/voto/votar.php";
        }

        if ($requisicao === "POST") {
            // Verificar se usuário foi autenticado via código de voto
            $usuario = $_SESSION["usuario_votacao"] ?? null;
            if (!$usuario) {
                header("Location: /code/cipa-t3/voto/autenticar");
                exit;
            }

            $eleicao = $_SESSION["eleicao_votacao"] ?? null;
            if (!$eleicao) {
                header("Location: /code/cipa-t3/voto/autenticar");
                exit;
            }

            $eleicao_fk = $eleicao->getIdEleicao();
            $tipo_voto = $_POST["tipo_voto"] ?? null; // "candidato", "branco", "nulo"
            $candidato_fk = $_POST["candidato_fk"] ?? null;

            if (!$tipo_voto) {
                $_SESSION["erro"] = "Dados inválidos";
                header("Location: /code/cipa-t3/voto/votar");
                exit;
            }

            // Verificar se já votou
            if ($this->votoDAO->verificarVoto($usuario->getIdUsuario(), $eleicao_fk)) {
                $_SESSION["erro"] = "Você já votou nesta eleição";
                unset($_SESSION["usuario_votacao"]);
                unset($_SESSION["eleicao_votacao"]);
                header("Location: /code/cipa-t3/voto/autenticar");
                exit;
            }

            // Registrar voto
            $voto = new Voto(
                $usuario->getIdUsuario(),
                $eleicao_fk,
                date("Y-m-d H:i:s")
            );
            $this->votoDAO->inserir($voto);

            // Processar voto conforme tipo
            if ($tipo_voto === "candidato" && $candidato_fk) {
                $this->listaCandidatosDAO->incrementarVoto($candidato_fk, $eleicao_fk);
            } elseif ($tipo_voto === "branco") {
                $this->brancoNuloDAO->inicializar($eleicao_fk);
                $this->brancoNuloDAO->incrementarBranco($eleicao_fk);
            } elseif ($tipo_voto === "nulo") {
                $this->brancoNuloDAO->inicializar($eleicao_fk);
                $this->brancoNuloDAO->incrementarNulo($eleicao_fk);
            }

            // Invalidar código de voto após votar
            require_once __DIR__ . "/../repos/UsuarioDAO.php";
            $usuarioDAO = new UsuarioDAO();
            $usuarioDAO->invalidarCodigoVoto($usuario->getIdUsuario());

            // Gerar comprovante
            $_SESSION["comprovante_voto"] = [
                "eleicao" => $eleicao,
                "tipo_voto" => $tipo_voto,
                "candidato" => $tipo_voto === "candidato" ? $this->candidatoDAO->buscarPorId($candidato_fk) : null,
                "data_hora" => date("Y-m-d H:i:s"),
                "eleitor" => $usuario
            ];

            // Limpar sessão de votação
            unset($_SESSION["usuario_votacao"]);
            unset($_SESSION["eleicao_votacao"]);

            header("Location: /code/cipa-t3/voto/comprovante");
            exit;
        }
    }

    public function comprovante($requisicao) {
        if ($requisicao === "GET") {
            if (!isset($_SESSION["comprovante_voto"])) {
                header("Location: /code/cipa-t3/eleitor/dashboard");
                exit;
            }
            include "./view/voto/comprovante.php";
        }
    }

    public function buscarCandidatos($requisicao) {
        if ($requisicao === "GET") {
            $eleicao_fk = $_GET["eleicao_fk"] ?? null;
            $busca = $_GET["busca"] ?? "";
            
            if (!$eleicao_fk) {
                echo json_encode([]);
                exit;
            }

            // listarPorEleicao já filtra apenas candidatos aprovados
            $candidatos = $this->candidatoDAO->listarPorEleicao($eleicao_fk);
            
            // Filtrar por busca (nome ou número)
            if (!empty($busca)) {
                $candidatos = array_filter($candidatos, function($candidato) use ($busca) {
                    return stripos($candidato->nome_completo ?? "", $busca) !== false ||
                           stripos((string)$candidato->getNumero_candidato(), $busca) !== false;
                });
            }

            $resultado = [];
            foreach ($candidatos as $candidato) {
                $resultado[] = [
                    "id" => $candidato->getId_candidato(),
                    "nome" => $candidato->nome_completo ?? "",
                    "numero" => $candidato->getNumero_candidato(),
                    "foto" => $candidato->getFoto_candidato()
                ];
            }

            header("Content-Type: application/json");
            echo json_encode($resultado);
            exit;
        }
    }

    public function grafico($requisicao) {
        if ($requisicao === "GET") {
            $id_eleicao = $_GET["id_eleicao"] ?? null;
            if (!$id_eleicao) {
                header("Location: /code/cipa-t3/eleitor/dashboard");
                exit;
            }

            $eleicao = $this->eleicaoDAO->buscarPorId($id_eleicao);
            if (!$eleicao) {
                header("Location: /code/cipa-t3/eleitor/dashboard");
                exit;
            }

            $candidatos = $this->candidatoDAO->listarPorEleicao($id_eleicao);
            $brancoNulo = $this->brancoNuloDAO->buscarPorEleicao($id_eleicao);

            $_SESSION["eleicao_grafico"] = $eleicao;
            $_SESSION["candidatos_grafico"] = $candidatos;
            $_SESSION["branco_nulo_grafico"] = $brancoNulo;
            include "./view/voto/grafico.php";
        }
    }
}
