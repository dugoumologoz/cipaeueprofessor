<?php
require_once __DIR__ . "/../repos/CandidatoDAO.php";
require_once __DIR__ . "/../repos/ListaCandidatosDAO.php";
require_once __DIR__ . "/../model/Candidato.php";
require_once __DIR__ . "/../model/ListaCandidatos.php";

class CandidatoController {
    private $candidatoDAO;
    private $listaCandidatosDAO;

    public function __construct() {
        $this->candidatoDAO = new CandidatoDAO();
        $this->listaCandidatosDAO = new ListaCandidatosDAO();
    }

    public function candidatarSe($requisicao) {
        if ($requisicao === "GET") {
            require_once __DIR__ . "/../repos/EleicaoDAO.php";
            $eleicaoDAO = new EleicaoDAO();
            // Buscar todas as eleições disponíveis no banco de dados
            $eleicoes = $eleicaoDAO->listarTodos();
            $_SESSION["lista_eleicoes_ativas"] = $eleicoes;
            include "./view/candidato/candidatar.php";
        }

        if ($requisicao === "POST") {
            try {
                // Validar matrícula
                $matricula = trim($_POST["matricula_usuario"] ?? "");
                if (empty($matricula)) {
                    $_SESSION["erro_candidatura"] = "Matrícula é obrigatória";
                    header("Location: /code/cipa-t3/candidato/candidatar");
                    exit;
                }

                // Validar eleição
                $eleicao_fk = $_POST["eleicao_fk"] ?? "";
                if (empty($eleicao_fk)) {
                    $_SESSION["erro_candidatura"] = "É necessário selecionar uma eleição";
                    header("Location: /code/cipa-t3/candidato/candidatar");
                    exit;
                }

                // Validar número do candidato
                $numero_candidato = $_POST["numero_candidato"] ?? "";
                if (empty($numero_candidato) || !is_numeric($numero_candidato) || $numero_candidato < 1) {
                    $_SESSION["erro_candidatura"] = "Número do candidato é obrigatório e deve ser um número válido maior que zero";
                    header("Location: /code/cipa-t3/candidato/candidatar");
                    exit;
                }

                // Buscar usuário por matrícula
                require_once __DIR__ . "/../repos/UsuarioDAO.php";
                $usuarioDAO = new UsuarioDAO();
                $usuario = $usuarioDAO->buscarPorMatricula($matricula);
                
                if (!$usuario) {
                    $_SESSION["erro_candidatura"] = "Usuário com matrícula '{$matricula}' não encontrado no sistema";
                    header("Location: /code/cipa-t3/candidato/candidatar");
                    exit;
                }

                // Verificar se já é candidato
                $candidatoExistente = $this->candidatoDAO->buscarPorFuncionario($usuario->getIdUsuario());
                if ($candidatoExistente) {
                    $_SESSION["erro_candidatura"] = "Este usuário já possui uma candidatura cadastrada";
                    header("Location: /code/cipa-t3/candidato/candidatar");
                    exit;
                }

                // Verificar se o número do candidato já está sendo usado na mesma eleição
                require_once __DIR__ . "/../repos/EleicaoDAO.php";
                $eleicaoDAO = new EleicaoDAO();
                $eleicao = $eleicaoDAO->buscarPorId($eleicao_fk);
                if (!$eleicao) {
                    $_SESSION["erro_candidatura"] = "Eleição não encontrada";
                    header("Location: /code/cipa-t3/candidato/candidatar");
                    exit;
                }

                // Verificar se o número já está sendo usado por outro candidato na mesma eleição
                $candidatosEleicao = $this->listaCandidatosDAO->buscarPorEleicao($eleicao_fk);
                foreach ($candidatosEleicao as $listaCand) {
                    $candidatoObj = $this->candidatoDAO->buscarPorId($listaCand->getCandidato_fk());
                    if ($candidatoObj && $candidatoObj->getNumero_candidato() == $numero_candidato) {
                        $_SESSION["erro_candidatura"] = "O número {$numero_candidato} já está sendo usado por outro candidato nesta eleição";
                        header("Location: /code/cipa-t3/candidato/candidatar");
                        exit;
                    }
                }

                // Upload da foto
                $foto = null;
                if (isset($_FILES["foto_candidato"]) && $_FILES["foto_candidato"]["error"] === UPLOAD_ERR_OK) {
                    // Validar tipo de arquivo
                    $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                    $tipoArquivo = $_FILES["foto_candidato"]["type"];
                    $extensao = strtolower(pathinfo($_FILES["foto_candidato"]["name"], PATHINFO_EXTENSION));
                    
                    if (!in_array($tipoArquivo, $tiposPermitidos) && !in_array($extensao, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $_SESSION["erro_candidatura"] = "Formato de arquivo não permitido. Use apenas imagens JPG, PNG ou GIF";
                        header("Location: /code/cipa-t3/candidato/candidatar");
                        exit;
                    }

                    // Validar tamanho do arquivo (máximo 5MB)
                    $tamanhoMaximo = 5 * 1024 * 1024; // 5MB
                    if ($_FILES["foto_candidato"]["size"] > $tamanhoMaximo) {
                        $_SESSION["erro_candidatura"] = "Arquivo muito grande. O tamanho máximo é 5MB";
                        header("Location: /code/cipa-t3/candidato/candidatar");
                        exit;
                    }

                    $uploadDir = __DIR__ . "/../uploads/fotos/";
                    if (!is_dir($uploadDir)) {
                        if (!mkdir($uploadDir, 0777, true)) {
                            $_SESSION["erro_candidatura"] = "Erro ao criar diretório de uploads";
                            header("Location: /code/cipa-t3/candidato/candidatar");
                            exit;
                        }
                    }
                    
                    $nomeArquivo = uniqid() . "." . $extensao;
                    $caminhoCompleto = $uploadDir . $nomeArquivo;
                    
                    if (!move_uploaded_file($_FILES["foto_candidato"]["tmp_name"], $caminhoCompleto)) {
                        $_SESSION["erro_candidatura"] = "Erro ao fazer upload da foto. Verifique as permissões do diretório.";
                        header("Location: /code/cipa-t3/candidato/candidatar");
                        exit;
                    }
                    
                    $foto = "uploads/fotos/" . $nomeArquivo;
                } elseif (isset($_FILES["foto_candidato"]) && $_FILES["foto_candidato"]["error"] !== UPLOAD_ERR_NO_FILE) {
                    // Erro no upload (mas não é "nenhum arquivo")
                    $errosUpload = [
                        UPLOAD_ERR_INI_SIZE => "Arquivo excede o tamanho máximo permitido",
                        UPLOAD_ERR_FORM_SIZE => "Arquivo excede o tamanho máximo do formulário",
                        UPLOAD_ERR_PARTIAL => "Upload parcial do arquivo",
                        UPLOAD_ERR_NO_TMP_DIR => "Diretório temporário não encontrado",
                        UPLOAD_ERR_CANT_WRITE => "Erro ao escrever arquivo no disco",
                        UPLOAD_ERR_EXTENSION => "Upload bloqueado por extensão"
                    ];
                    $codigoErro = $_FILES["foto_candidato"]["error"];
                    $_SESSION["erro_candidatura"] = $errosUpload[$codigoErro] ?? "Erro desconhecido no upload da foto";
                    header("Location: /code/cipa-t3/candidato/candidatar");
                    exit;
                }

                $funcionario_fk = $usuario->getIdUsuario();

                $model = new Candidato(
                    $funcionario_fk,
                    $foto,
                    $numero_candidato,
                    date("Y-m-d H:i:s"),
                    1,
                    "Pendente"
                );

                $resposta = $this->candidatoDAO->inserir($model);
                
                if ($resposta) {
                    // Buscar o candidato recém-criado para pegar o ID
                    $candidato = $this->candidatoDAO->buscarPorFuncionario($funcionario_fk);
                    if ($candidato) {
                        // Adicionar à lista de candidatos da eleição
                        $listaCandidatos = new ListaCandidatos(
                            $candidato->getId_candidato(),
                            $eleicao_fk,
                            date("Y-m-d H:i:s"),
                            0
                        );
                        $resultadoLista = $this->listaCandidatosDAO->inserir($listaCandidatos);
                        
                        if (!$resultadoLista) {
                            // Se falhar ao adicionar na lista, remover o candidato criado
                            // (opcional - você pode querer deixar e corrigir depois)
                            $_SESSION["erro_candidatura"] = "Candidato criado, mas houve erro ao adicionar à eleição. Contate o administrador.";
                            header("Location: /code/cipa-t3/candidato/candidatar");
                            exit;
                        }
                    } else {
                        $_SESSION["erro_candidatura"] = "Erro ao recuperar candidato recém-criado";
                        header("Location: /code/cipa-t3/candidato/candidatar");
                        exit;
                    }

                    // Atualizar código de voto do usuário com o número da candidatura
                    require_once __DIR__ . "/../repos/UsuarioDAO.php";
                    $usuarioDAO = new UsuarioDAO();
                    $usuarioDAO->definirCodigoVoto($usuario->getIdUsuario(), (string) $numero_candidato, null);

                    $_SESSION["candidatura_confirmacao"] = [
                        "usuario" => [
                            "nome" => $usuario->getNomeUsuario(),
                            "sobrenome" => $usuario->getSobrenomeUsuario(),
                            "email" => $usuario->getEmailUsuario(),
                            "matricula" => $usuario->getMatriculaUsuario(),
                            "cpf" => $usuario->getCpfUsuario(),
                            "telefone" => $usuario->getTelefoneUsuario(),
                            "data_nascimento" => $usuario->getDataNascimentoUsuario(),
                            "data_contratacao" => $usuario->getDataContratacaoUsuario(),
                        ],
                        "candidato" => [
                            "id_candidato" => $candidato->getId_candidato(),
                            "numero_candidato" => $candidato->getNumero_candidato(),
                            "status_candidato" => $candidato->getStatus_candidato(),
                            "data_registro_candidato" => $candidato->getData_registro_candidato(),
                            "foto_candidato" => $candidato->getFoto_candidato(),
                        ],
                        "eleicao" => [
                            "id_eleicao" => $eleicao->getIdEleicao(),
                            "titulo" => $eleicao->getTituloEleicao(),
                            "descricao" => $eleicao->getDescricaoEleicao(),
                            "data_inicio" => $eleicao->getDataInicioEleicao(),
                            "data_fim" => $eleicao->getDataFimEleicao(),
                        ],
                    ];
                    $_SESSION["sucesso_candidatura"] = "Candidatura realizada com sucesso!";
                    header("Location: /code/cipa-t3/candidato/confirmacao");
                    exit;
                } else {
                    $_SESSION["erro_candidatura"] = "Erro ao realizar candidatura no banco de dados. Tente novamente.";
                    header("Location: /code/cipa-t3/candidato/candidatar");
                    exit;
                }
            } catch (Exception $e) {
                // Log do erro para debug (remover em produção ou usar sistema de logs)
                error_log("Erro ao processar candidatura: " . $e->getMessage());
                $_SESSION["erro_candidatura"] = "Erro ao processar candidatura: " . $e->getMessage() . ". Verifique os dados e tente novamente.";
                header("Location: /code/cipa-t3/candidato/candidatar");
                exit;
            }
        }
    }

    public function listarTodos($requisicao) {
        if ($requisicao === "GET") {
            $candidatos = $this->candidatoDAO->listarTodos();
            $_SESSION["lista_candidatos"] = $candidatos;
            include "./view/candidato/lista.php";
        }
    }

    public function confirmacao($requisicao) {
        if ($requisicao === "GET") {
            if (!isset($_SESSION["candidatura_confirmacao"])) {
                header("Location: /code/cipa-t3/candidato/dashboard");
                exit;
            }
            include "./view/candidato/confirmacao.php";
        }
    }

    public function editarPerfil($requisicao) {
        if ($requisicao === "GET") {
            $usuario = $_SESSION["usuario_logado"] ?? null;
            if ($usuario) {
                $candidato = $this->candidatoDAO->buscarPorFuncionario($usuario->getIdUsuario());
                if ($candidato) {
                    $_SESSION["candidato_editar"] = $candidato;
                }
            }
            include "./view/candidato/edita_perfil.php";
        }

        if ($requisicao === "POST") {
            $usuario = $_SESSION["usuario_logado"] ?? null;
            if (!$usuario) {
                header("Location: /code/cipa-t3/auth/login");
                exit;
            }

            $candidato = $this->candidatoDAO->buscarPorFuncionario($usuario->getIdUsuario());
            if (!$candidato) {
                header("Location: /code/cipa-t3/candidato/dashboard");
                exit;
            }

            // Upload da nova foto se houver
            $foto = $candidato->getFoto_candidato();
            if (isset($_FILES["foto_candidato"]) && $_FILES["foto_candidato"]["error"] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . "/../uploads/fotos/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                // Remover foto antiga se existir
                if ($foto && file_exists(__DIR__ . "/../" . $foto)) {
                    unlink(__DIR__ . "/../" . $foto);
                }
                $extensao = pathinfo($_FILES["foto_candidato"]["name"], PATHINFO_EXTENSION);
                $nomeArquivo = uniqid() . "." . $extensao;
                $caminhoCompleto = $uploadDir . $nomeArquivo;
                if (move_uploaded_file($_FILES["foto_candidato"]["tmp_name"], $caminhoCompleto)) {
                    $foto = "uploads/fotos/" . $nomeArquivo;
                }
            }

            // Atualizar senha se fornecida
            if (!empty($_POST["senha_usuario"])) {
                require_once __DIR__ . "/../repos/UsuarioDAO.php";
                $usuarioDAO = new UsuarioDAO();
                $senha_hash = password_hash($_POST["senha_usuario"], PASSWORD_DEFAULT);
                $usuarioAtualizado = $usuarioDAO->buscarPorId($usuario->getIdUsuario());
                // Atualizar senha do usuário
                $usuarioAtualizado = new Usuario(
                    $usuarioAtualizado->getNomeUsuario(),
                    $usuarioAtualizado->getSobrenomeUsuario(),
                    $usuarioAtualizado->getEmailUsuario(),
                    $senha_hash,
                    $usuarioAtualizado->getDataContratacaoUsuario(),
                    $usuarioAtualizado->getDataNascimentoUsuario(),
                    $usuarioAtualizado->getAtivoUsuario(),
                    $usuarioAtualizado->getAdmUsuario(),
                    $usuarioAtualizado->getMatriculaUsuario(),
                    $usuarioAtualizado->getCpfUsuario(),
                    $usuarioAtualizado->getTelefoneUsuario(),
                    $usuarioAtualizado->getCodigoVotoUsuario(),
                    $usuarioAtualizado->getDataCodigoExpiracao(),
                    $usuarioAtualizado->getUltimoAcessoUsuario(),
                    $usuario->getIdUsuario()
                );
                $usuarioDAO->atualizar($usuarioAtualizado);
            }

            $model = new Candidato(
                $candidato->getFuncionario_fk(),
                $foto,
                $candidato->getNumero_candidato(),
                $candidato->getData_registro_candidato(),
                $candidato->getAtivo_candidato(),
                $candidato->getStatus_candidato(),
                $candidato->getId_candidato()
            );

            $resposta = $this->candidatoDAO->atualizar($model);
            if ($resposta) {
                header("Location: /code/cipa-t3/candidato/dashboard");
                exit;
            }
        }
    }

    public function atualizarStatus($requisicao) {
        if ($requisicao === "POST") {
            $id = $_POST["id_candidato"] ?? null;
            $status = $_POST["status_candidato"] ?? null;
            
            if ($id && $status) {
                $candidato = $this->candidatoDAO->buscarPorId($id);
                if ($candidato) {
                    $model = new Candidato(
                        $candidato->getFuncionario_fk(),
                        $candidato->getFoto_candidato(),
                        $candidato->getNumero_candidato(),
                        $candidato->getData_registro_candidato(),
                        $candidato->getAtivo_candidato(),
                        $status,
                        $id
                    );
                    $this->candidatoDAO->atualizar($model);
                }
            }
            header("Location: /code/cipa-t3/admin/candidatos");
            exit;
        }
    }

    public function aprovar($requisicao) {
        if ($requisicao === "POST") {
            $id = $_POST["id_candidato"] ?? null;
            if ($id) {
                $candidato = $this->candidatoDAO->buscarPorId($id);
                if ($candidato) {
                    $model = new Candidato(
                        $candidato->getFuncionario_fk(),
                        $candidato->getFoto_candidato(),
                        $candidato->getNumero_candidato(),
                        $candidato->getData_registro_candidato(),
                        $candidato->getAtivo_candidato(),
                        "Aprovado",
                        $id
                    );
                    $this->candidatoDAO->atualizar($model);
                }
            }
            header("Location: /code/cipa-t3/admin/candidatos");
            exit;
        }
    }

    public function remover($requisicao) {
        if ($requisicao === "POST") {
            $id = $_POST["id_candidato"] ?? null;
            if ($id) {
                $candidato = $this->candidatoDAO->buscarPorId($id);
                if ($candidato) {
                    $model = new Candidato(
                        $candidato->getFuncionario_fk(),
                        $candidato->getFoto_candidato(),
                        $candidato->getNumero_candidato(),
                        $candidato->getData_registro_candidato(),
                        0,
                        "Rejeitado",
                        $id
                    );
                    $this->candidatoDAO->atualizar($model);
                }
            }
            header("Location: /code/cipa-t3/admin/candidatos");
            exit;
        }
    }

    public function abortar($requisicao) {
        if ($requisicao === "POST") {
            $id = $_POST["id_candidato"] ?? null;
            if ($id) {
                $candidato = $this->candidatoDAO->buscarPorId($id);
                if ($candidato) {
                    $model = new Candidato(
                        $candidato->getFuncionario_fk(),
                        $candidato->getFoto_candidato(),
                        $candidato->getNumero_candidato(),
                        $candidato->getData_registro_candidato(),
                        0,
                        "Cancelado",
                        $id
                    );
                    $this->candidatoDAO->atualizar($model);
                }
            }
            header("Location: /code/cipa-t3/admin/candidatos");
            exit;
        }
    }
}
