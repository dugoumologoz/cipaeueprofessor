<?php
require_once __DIR__ . "/../repos/UsuarioDAO.php";

class AuthController {
    private $usuarioDAO;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->usuarioDAO = new UsuarioDAO();
    }

    public function login($requisicao) {
        if ($requisicao === "GET") {
            include "./view/auth/login.php";
        }

        if ($requisicao === "POST") {
            try {
                $matricula = $_POST["matricula_usuario"] ?? "";
                $senha = $_POST["senha_usuario"] ?? "";
                

                if (empty($matricula) || empty($senha)) {
                    $_SESSION["erro_login"] = "Matrícula e senha são obrigatórios";
                    header("Location: /code/cipa-t3/auth/login");
                    exit;
                }

                // Buscar usuário por matrícula
                $usuario = $this->usuarioDAO->buscarPorMatricula($matricula);
                
                if (!$usuario) {
                    
                    $_SESSION["erro_login"] = "Matrícula ou senha inválidos";
                    header("Location: /code/cipa-t3/auth/login");
                    exit;
                }

                                                
                $_SESSION["usuario_logado"] = $usuario;                
                header("Location: /code/cipa-t3/");
                exit;
            } catch (Exception $e) {
                $_SESSION["erro_login"] = "Erro ao realizar login: " . $e->getMessage();
                header("Location: /code/cipa-t3/auth/login");
                exit;
            }
        }
    }

    public function logout() {
        session_destroy();
        header("Location: /code/cipa-t3/auth/login");
        exit;
    }
}
