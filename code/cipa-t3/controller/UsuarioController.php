<?php
require_once __DIR__ .  "/../repos/UsuarioDAO.php";
require_once __DIR__ . "/../model/Usuario.php";
class UsuarioController {
    private $usuarioDAO;
    public function __construct() {
        $this->usuarioDAO = new UsuarioDAO();
    }
    public function inserirUsuario($requisicao) {
        
        if ($requisicao === "GET") {
            include "./view/usuario/cadastro.php";
        }

        if ($requisicao === "POST") {
            $senha_hash = password_hash($_POST["senha_usuario"], PASSWORD_DEFAULT);
            $ativo = isset($_POST["ativo_usuario"]) ? 1 : 0;
            $adm = isset($_POST["adm_usuario"]) ? 1 : 0;
            
            $model = new Usuario(
                $_POST["nome_usuario"],
                $_POST["sobrenome_usuario"],
                $_POST["email_usuario"],
                $senha_hash,
                $_POST["data_contratacao_usuario"],
                $_POST["data_nascimento_usuario"],
                $ativo,
                $adm,
                $_POST["matricula_usuario"],
                $_POST["cpf_usuario"],
                $_POST["telefone_usuario"],
                $_POST["codigo_voto_usuario"] ?? null                
            );

            $resposta = $this->usuarioDAO->inserir($model);
            if ($resposta) {                
                header("Location: /code/cipa-t3/usuario/lista");
                exit;
            }
        }
    
    }

    public function listarTodosUsuario($requisicao) {
        if ($requisicao === "GET") {
            $resposta = $this->usuarioDAO->listarTodos();            
            if ($resposta) {
                $_SESSION["lista_usuario"] = $resposta;
                include "./view/usuario/lista.php";
            }
        }
    }

    public function atualizarUsuario($requisicao) {
        if ($requisicao === "GET") {
            $id = $_GET["id_usuario"] ?? null;
            if ($id) {
                $usuario = $this->usuarioDAO->buscarPorId($id);
                if ($usuario) {
                    $_SESSION["usuario_editar"] = $usuario;
                }
            }
            include "./view/usuario/edita.php";
        }

        if ($requisicao === "POST") {
            $id = $_POST["id_usuario"] ?? null;
            if (!$id) {
                header("Location: /code/cipa-t3/usuario/lista");
                exit;
            }

            $usuario = $this->usuarioDAO->buscarPorId($id);
            if (!$usuario) {
                header("Location: /code/cipa-t3/usuario/lista");
                exit;
            }

            $senha = !empty($_POST["senha_usuario"]) ? password_hash($_POST["senha_usuario"], PASSWORD_DEFAULT) : $usuario->getSenhaUsuario();
            
            $model = new Usuario(
                $_POST["nome_usuario"],
                $_POST["sobrenome_usuario"],
                $_POST["email_usuario"],
                $senha,
                $_POST["data_contratacao_usuario"],
                $_POST["data_nascimento_usuario"],
                $usuario->getAtivoUsuario(),
                $usuario->getAdmUsuario(),
                $_POST["matricula_usuario"],
                $usuario->getCpfUsuario(),
                $_POST["telefone_usuario"],
                $usuario->getCodigoVotoUsuario(),
                $usuario->getDataCodigoExpiracao(),
                $usuario->getUltimoAcessoUsuario(),
                $id
            );

            $resposta = $this->usuarioDAO->atualizar($model);
            if ($resposta) {
                header("Location: /code/cipa-t3/usuario/lista");
                exit;
            }
        }
    }

    public function ativarDesativar($requisicao) {
        if ($requisicao === "POST") {
            $id = $_POST["id_usuario"] ?? null;
            $ativo = $_POST["ativo"] ?? 0;
            
            if ($id) {
                $this->usuarioDAO->atualizarStatus($id, $ativo);
            }
            header("Location: /code/cipa-t3/usuario/lista");
            exit;
        }
    }

    public function definirAdm($requisicao) {
        if ($requisicao === "POST") {
            $id = $_POST["id_usuario"] ?? null;
            $adm = $_POST["adm"] ?? 0;
            
            if ($id) {
                $this->usuarioDAO->atualizarAdm($id, $adm);
            }
            header("Location: /code/cipa-t3/usuario/lista");
            exit;
        }
    }

    public function gerarCodigosVoto($requisicao) {
        // Verificar se o usuário logado é administrador
        if (!isset($_SESSION["usuario_logado"]) || $_SESSION["usuario_logado"]->getAdmUsuario() != 1) {
            $_SESSION["erro"] = "Acesso negado. Apenas administradores podem gerar códigos de voto.";
            header("Location: /code/cipa-t3/admin/dashboard");
            exit;
        }

        if ($requisicao === "GET") {
            $usuariosSemCodigo = $this->usuarioDAO->listarUsuariosSemCodigo();
            $_SESSION["usuarios_sem_codigo"] = $usuariosSemCodigo;
            include "./view/admin/gerar_codigos_voto.php";
        }

        if ($requisicao === "POST") {
            $idUsuario = $_POST["id_usuario"] ?? null;
            $horasExpiracao = $_POST["horas_expiracao"] ?? 24;

            if (!$idUsuario) {
                $_SESSION["erro"] = "Usuário não selecionado.";
                header("Location: /code/cipa-t3/admin/gerar-codigos-voto");
                exit;
            }

            try {
                $resultado = $this->usuarioDAO->gerarCodigoVoto($idUsuario, $horasExpiracao);
                
                if ($resultado) {
                    $usuario = $this->usuarioDAO->buscarPorId($idUsuario);
                    $_SESSION["sucesso"] = "Código de voto gerado com sucesso para " . $usuario->getNomeCompleto() . 
                                        "!<br>Código: <strong>" . $resultado['codigo'] . "</strong><br>" .
                                        "Expira em: " . date('d/m/Y H:i', strtotime($resultado['data_expiracao']));
                } else {
                    $_SESSION["erro"] = "Erro ao gerar código de voto.";
                }
            } catch (Exception $e) {
                $_SESSION["erro"] = "Erro: " . $e->getMessage();
            }

            header("Location: /code/cipa-t3/admin/gerar-codigos-voto");
            exit;
        }
    }

    public function gerarLoteCodigosVoto($requisicao) {
        // Verificar se o usuário logado é administrador
        if (!isset($_SESSION["usuario_logado"]) || $_SESSION["usuario_logado"]->getAdmUsuario() != 1) {
            $_SESSION["erro"] = "Acesso negado. Apenas administradores podem gerar códigos de voto.";
            header("Location: /code/cipa-t3/admin/dashboard");
            exit;
        }

        if ($requisicao === "POST") {
            $horasExpiracao = $_POST["horas_expiracao"] ?? 24;
            $usuariosSemCodigo = $this->usuarioDAO->listarUsuariosSemCodigo();
            
            $codigosGerados = [];
            $erros = [];

            foreach ($usuariosSemCodigo as $usuario) {
                try {
                    $resultado = $this->usuarioDAO->gerarCodigoVoto($usuario->getIdUsuario(), $horasExpiracao);
                    if ($resultado) {
                        $codigosGerados[] = [
                            'usuario' => $usuario->getNomeCompleto(),
                            'codigo' => $resultado['codigo'],
                            'expira' => $resultado['data_expiracao']
                        ];
                    } else {
                        $erros[] = "Erro ao gerar código para " . $usuario->getNomeCompleto();
                    }
                } catch (Exception $e) {
                    $erros[] = "Erro para " . $usuario->getNomeCompleto() . ": " . $e->getMessage();
                }
            }

            $_SESSION["codigos_gerados"] = $codigosGerados;
            $_SESSION["erros_geracao"] = $erros;
            
            if (!empty($codigosGerados)) {
                $_SESSION["sucesso"] = "Foram gerados " . count($codigosGerados) . " códigos de voto com sucesso!";
            }
            
            if (!empty($erros)) {
                $_SESSION["erro"] = "Ocorreram " . count($erros) . " erros durante a geração.";
            }

            header("Location: /code/cipa-t3/usuario/lista");
            exit;
        }
    }

    public function gerarCodigoIndividual($requisicao) {
        // Verificar se o usuário logado é administrador
        if (!isset($_SESSION["usuario_logado"]) || $_SESSION["usuario_logado"]->getAdmUsuario() != 1) {
            $_SESSION["erro"] = "Acesso negado. Apenas administradores podem gerar códigos de voto.";
            header("Location: /code/cipa-t3/admin/dashboard");
            exit;
        }

        if ($requisicao === "POST") {
            $idUsuario = $_POST["id_usuario"] ?? null;
            $horasExpiracao = $_POST["horas_expiracao"] ?? 24;

            if (!$idUsuario) {
                $_SESSION["erro"] = "Usuário não selecionado.";
                header("Location: /code/cipa-t3/usuario/lista");
                exit;
            }

            try {
                $resultado = $this->usuarioDAO->gerarCodigoVoto($idUsuario, $horasExpiracao);
                
                if ($resultado) {
                    $usuario = $this->usuarioDAO->buscarPorId($idUsuario);
                    $_SESSION["codigo_gerado_individual"] = [
                        'usuario' => $usuario->getNomeCompleto(),
                        'codigo' => $resultado['codigo'],
                        'expira' => $resultado['data_expiracao'],
                        'matricula' => $usuario->getMatriculaUsuario(),
                        'email' => $usuario->getEmailUsuario()
                    ];
                    $_SESSION["sucesso"] = "Código de voto gerado com sucesso!";
                } else {
                    $_SESSION["erro"] = "Erro ao gerar código de voto.";
                }
            } catch (Exception $e) {
                $_SESSION["erro"] = "Erro: " . $e->getMessage();
            }

            header("Location: /code/cipa-t3/usuario/lista");
            exit;
        }
    }
}
