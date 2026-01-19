<?php
require_once __DIR__ . "/controller/UsuarioController.php";
require_once __DIR__ . "/controller/AuthController.php";
require_once __DIR__ . "/controller/EleicaoController.php";
require_once __DIR__ . "/controller/CandidatoController.php";
require_once __DIR__ . "/controller/VotoController.php";
require_once __DIR__ . "/controller/DocumentoController.php";
require_once __DIR__ . "/controller/SiteController.php";

$usuarioController = new UsuarioController();
$authController = new AuthController();
$eleicaoController = new EleicaoController();
$candidatoController = new CandidatoController();
$votoController = new VotoController();
$documentoController = new DocumentoController();
$siteController = new SiteController();

$url = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$requisicao = $_SERVER["REQUEST_METHOD"];

// Função para verificar autenticação - apenas verifica se usuário está logado
function verificarAutenticacao($tipoPermitido = null) {
    if (!isset($_SESSION["usuario_logado"])) {
        header("Location: /code/cipa-t3/auth/login");
        exit;
    }
}

switch ($url) {
    case "/code/cipa-t3/":
        include "./view/home.php";
        break;
    
    // Autenticação
    case "/code/cipa-t3/auth/login":
        $authController->login($requisicao);
        break;
    case "/code/cipa-t3/auth/logout":
        $authController->logout();
        break;
    
    // Usuários (Admin)
    case "/code/cipa-t3/admin/usuarios":
        verificarAutenticacao();
        $usuarioController->listarTodosUsuario($requisicao);
        break;
    case "/code/cipa-t3/usuario/cadastro":
        verificarAutenticacao();
        $usuarioController->inserirUsuario($requisicao);
        break;
    case "/code/cipa-t3/usuario/lista":
        verificarAutenticacao();
        $usuarioController->listarTodosUsuario($requisicao);
        break;
    case "/code/cipa-t3/usuario/edita":
        verificarAutenticacao("admin");
        $usuarioController->atualizarUsuario($requisicao);
        break;
    case "/code/cipa-t3/usuario/ativar-desativar":
        verificarAutenticacao("admin");
        $usuarioController->ativarDesativar($requisicao);
        break;
    case "/code/cipa-t3/usuario/definir-adm":
        verificarAutenticacao("admin");
        $usuarioController->definirAdm($requisicao);
        break;
    
    // Eleições (Admin)
    case "/code/cipa-t3/admin/eleicoes":
        verificarAutenticacao("admin");
        $eleicaoController->listarTodas($requisicao);
        break;
    case "/code/cipa-t3/admin/eleicoes/criar":
        verificarAutenticacao("admin");
        $eleicaoController->criar($requisicao);
        break;
    case "/code/cipa-t3/admin/eleicoes/editar":
        verificarAutenticacao("admin");
        $eleicaoController->editar($requisicao);
        break;
    case "/code/cipa-t3/admin/eleicoes/atualizar-status":
        verificarAutenticacao("admin");
        $eleicaoController->atualizarStatus($requisicao);
        break;
    
    // Candidatos
    case "/code/cipa-t3/candidato/candidatar":
        verificarAutenticacao();
        $candidatoController->candidatarSe($requisicao);
        break;
    case "/code/cipa-t3/candidato/confirmacao":
        verificarAutenticacao();
        $candidatoController->confirmacao($requisicao);
        break;
    case "/code/cipa-t3/candidato/dashboard":            
        include "./view/candidato/dashboard.php";
        break;
    case "/code/cipa-t3/candidato/editar-perfil":
        verificarAutenticacao();
        $candidatoController->editarPerfil($requisicao);
        break;
    case "/code/cipa-t3/admin/candidatos":
        verificarAutenticacao("admin");
        $candidatoController->listarTodos($requisicao);
        break;
    case "/code/cipa-t3/admin/candidatos/atualizar-status":
        verificarAutenticacao("admin");
        $candidatoController->atualizarStatus($requisicao);
        break;
    case "/code/cipa-t3/admin/candidatos/aprovar":
        verificarAutenticacao("admin");
        $candidatoController->aprovar($requisicao);
        break;
    case "/code/cipa-t3/admin/candidatos/remover":
        verificarAutenticacao("admin");
        $candidatoController->remover($requisicao);
        break;
    case "/code/cipa-t3/admin/candidatos/abortar":
        verificarAutenticacao("admin");
        $candidatoController->abortar($requisicao);
        break;
    
    // Votação
    case "/code/cipa-t3/voto/autenticar":
        $votoController->autenticar($requisicao);
        break;
    case "/code/cipa-t3/voto/votar":
        $votoController->votar($requisicao);
        break;
    case "/code/cipa-t3/voto/comprovante":
        verificarAutenticacao();
        $votoController->comprovante($requisicao);
        break;
    case "/code/cipa-t3/voto/buscar-candidatos":
        verificarAutenticacao();
        $votoController->buscarCandidatos($requisicao);
        break;
    case "/code/cipa-t3/voto/grafico":
        verificarAutenticacao();
        $votoController->grafico($requisicao);
        break;
    
    // Documentos
    case "/code/cipa-t3/admin/documentos":
        verificarAutenticacao("admin");
        $documentoController->listarTodos($requisicao);
        break;
    case "/code/cipa-t3/admin/documentos/criar":
        verificarAutenticacao("admin");
        $documentoController->criar($requisicao);
        break;
    case "/code/cipa-t3/admin/documentos/excluir":
        verificarAutenticacao("admin");
        $documentoController->excluir($requisicao);
        break;
    case "/code/cipa-t3/documento/visualizar":
        verificarAutenticacao();
        $documentoController->visualizar($requisicao);
        break;
    case "/code/cipa-t3/documento/listar":
        verificarAutenticacao();
        $documentoController->listarPorEleicao($requisicao);
        break;
    
    // Dashboards
    case "/code/cipa-t3/admin/dashboard":
        verificarAutenticacao("admin");
        include "./view/admin/dashboard.php";
        break;
    case "/code/cipa-t3/admin/site-status":
        verificarAutenticacao("admin");
        $siteController->atualizarStatus($requisicao);
        break;
    case "/code/cipa-t3/eleitor/dashboard":
        verificarAutenticacao();
        include "./view/eleitor/dashboard.php";
        break;
    case "/code/cipa-t3/eleitor/eleicoes":
        verificarAutenticacao();
        $eleicaoController->listarAtivas($requisicao);
        break;
    case "/code/cipa-t3/eleitor/documentos":
        verificarAutenticacao();
        $documentoController->listarTodos($requisicao);
        break;
    
    // Funcionários sem voto (Admin)
    case "/code/cipa-t3/admin/funcionarios-sem-voto":
        verificarAutenticacao("admin");
        require_once __DIR__ . "/repos/VotoDAO.php";
        require_once __DIR__ . "/repos/EleicaoDAO.php";
        $votoDAO = new VotoDAO();
        $eleicaoDAO = new EleicaoDAO();
        $eleicao_fk = $_GET["eleicao_fk"] ?? null;
        if ($eleicao_fk) {
            $funcionarios = $votoDAO->listarFuncionariosSemVoto($eleicao_fk);
            $_SESSION["funcionarios_sem_voto"] = $funcionarios;
            $_SESSION["eleicao_sem_voto"] = $eleicaoDAO->buscarPorId($eleicao_fk);
        }
        include "./view/admin/funcionarios_sem_voto.php";
        break;

    // Gerar códigos de voto (Admin)
    case "/code/cipa-t3/admin/gerar-codigos-voto":
        verificarAutenticacao("admin");
        $usuarioController->gerarCodigosVoto($requisicao);
        break;
    case "/code/cipa-t3/admin/gerar-lote-codigos-voto":
        verificarAutenticacao("admin");
        $usuarioController->gerarLoteCodigosVoto($requisicao);
        break;
    case "/code/cipa-t3/admin/gerar-codigo-individual":
        verificarAutenticacao("admin");
        $usuarioController->gerarCodigoIndividual($requisicao);
        break;
    
    default:
        http_response_code(404);
        echo "Página não encontrada";
        break;
}
