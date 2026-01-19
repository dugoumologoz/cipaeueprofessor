<?php
    require_once __DIR__ . "/../utils/Conexao.php";
    require_once __DIR__ . "/../model/Usuario.php";

    class UsuarioDAO {
        private $conexao;
        public function __construct() {
            $this->conexao = Conexao::pegarConexao();
        }

        public function inserir(Usuario $model) {
            try {
                $sql = "INSERT INTO usuario (
                    nome_usuario,
                    sobrenome_usuario,
                    email_usuario,
                    senha_usuario,
                    data_nascimento_usuario,
                    data_contratacao_usuario,
                    ativo_usuario,
                    adm_usuario,
                    matricula_usuario,
                    cpf_usuario,
                    telefone_usuario,
                    codigo_voto_usuario,
                    data_codigo_expiracao,
                    ultimo_acesso_usuario
                ) VALUES (
                    :nome,
                    :sobrenome,
                    :email,
                    :senha,
                    :data_nascimento,
                    :data_contratacao,
                    :ativo,
                    :adm,
                    :matricula,
                    :cpf,
                    :telefone,
                    :codigo_voto,
                    :data_codigo,
                    :ultimo_acesso
                )";

                $stmt = $this->conexao->prepare($sql);
                
                // Campos obrigatórios (NOT NULL)
                $stmt->bindValue(":nome", $model->getNomeUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":sobrenome", $model->getSobrenomeUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":senha", $model->getSenhaUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":data_nascimento", $model->getDataNascimentoUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":data_contratacao", $model->getDataContratacaoUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":matricula", $model->getMatriculaUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":cpf", $model->getCpfUsuario(), PDO::PARAM_STR);
                
                // Campos opcionais (NULL permitido)
                $email = $model->getEmailUsuario();
                $stmt->bindValue(":email", $email ? $email : null, $email ? PDO::PARAM_STR : PDO::PARAM_NULL);
                
                $telefone = $model->getTelefoneUsuario();
                $stmt->bindValue(":telefone", $telefone ? $telefone : null, $telefone ? PDO::PARAM_STR : PDO::PARAM_NULL);
                
                $codigoVoto = $model->getCodigoVotoUsuario();
                $stmt->bindValue(":codigo_voto", $codigoVoto ? $codigoVoto : null, $codigoVoto ? PDO::PARAM_STR : PDO::PARAM_NULL);
                
                $dataCodigo = $model->getDataCodigoExpiracao();
                $stmt->bindValue(":data_codigo", $dataCodigo ? $dataCodigo : null, $dataCodigo ? PDO::PARAM_STR : PDO::PARAM_NULL);
                
                $ultimoAcesso = $model->getUltimoAcessoUsuario();
                $stmt->bindValue(":ultimo_acesso", $ultimoAcesso ? $ultimoAcesso : null, $ultimoAcesso ? PDO::PARAM_STR : PDO::PARAM_NULL);
                
                // Campos booleanos (tinyint) - aplica valores padrão se não informado
                $ativo = $model->getAtivoUsuario();
                $stmt->bindValue(":ativo", $ativo !== null ? $ativo : 1, PDO::PARAM_INT);
                
                $adm = $model->getAdmUsuario();
                $stmt->bindValue(":adm", $adm !== null ? $adm : 0, PDO::PARAM_INT);
                
                return $stmt->execute();

            } catch (PDOException $e) {
                throw new Exception("Erro ao inserir usuário: " . $e->getMessage());
            }
        }

        public function listarTodos() {
            try {
                $sql = "SELECT * FROM usuario";
                $stmt = $this->conexao->prepare($sql);
                $stmt->execute();
                $lista = [];
                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $usuario) {
                    $lista[] = new Usuario(
                        $usuario["nome_usuario"],
                        $usuario["sobrenome_usuario"],
                        $usuario["email_usuario"],
                        $usuario["senha_usuario"],
                        $usuario["data_contratacao_usuario"],
                        $usuario["data_nascimento_usuario"],
                        $usuario["ativo_usuario"],
                        $usuario["adm_usuario"],
                        $usuario["matricula_usuario"],
                        $usuario["cpf_usuario"],
                        $usuario["telefone_usuario"],
                        $usuario["codigo_voto_usuario"],
                        $usuario["data_codigo_expiracao"],
                        $usuario["ultimo_acesso_usuario"],
                        $usuario["id_usuario"]
            
                    );
                }
                return $lista;
            } catch (PDOException $e) {
                throw new Exception("Deu ruim aqui: " . $e->getMessage());
            }
        }

        public function atualizar(Usuario $model) {
            try {
                $sql = "UPDATE usuario SET
                    nome_usuario = :nome,
                    sobrenome_usuario = :sobrenome,
                    email_usuario = :email,
                    senha_usuario = :senha,
                    data_nascimento_usuario = :data_nascimento,
                    data_contratacao_usuario = :data_contratacao,
                    ativo_usuario = :ativo,
                    adm_usuario = :adm,
                    matricula_usuario = :matricula,
                    cpf_usuario = :cpf,
                    telefone_usuario = :telefone,
                    codigo_voto_usuario = :codigo_voto,
                    data_codigo_expiracao = :data_codigo,
                    ultimo_acesso_usuario = :ultimo_acesso
                    WHERE id_usuario = :id
                ";

                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":nome", $model->getNomeUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":sobrenome", $model->getSobrenomeUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":email", $model->getEmailUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":senha", $model->getSenhaUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":data_nascimento", $model->getDataNascimentoUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":data_contratacao", $model->getDataContratacaoUsuario(), PDO::PARAM_STR);
                // Campos booleanos/numéricos (TinyInt no banco)
                $stmt->bindValue(":ativo", $model->getAtivoUsuario(), PDO::PARAM_INT);
                $stmt->bindValue(":adm", $model->getAdmUsuario(), PDO::PARAM_INT);
                $stmt->bindValue(":matricula", $model->getMatriculaUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":cpf", $model->getCpfUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":telefone", $model->getTelefoneUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":codigo_voto", $model->getCodigoVotoUsuario(), PDO::PARAM_STR);
                // Datas podem ser NULL, o bindValue aceita null naturalmente
                $stmt->bindValue(":data_codigo", $model->getDataCodigoExpiracao(), PDO::PARAM_STR);
                $stmt->bindValue(":ultimo_acesso", $model->getUltimoAcessoUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":id", $model->getIdUsuario(), PDO::PARAM_INT);
                $resposta = $stmt->execute();
                return $resposta;
            } catch (PDOException $e) {
                throw new Exception("Erro qualquer: " . $e->getMessage());
            }
        }

        public function buscarPorId($id) {
            try {
                $sql = "SELECT * FROM usuario WHERE id_usuario = :id";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":id", $id, PDO::PARAM_INT);
                $stmt->execute();
                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($resultado) {
                    return new Usuario(
                        $resultado["nome_usuario"],
                        $resultado["sobrenome_usuario"],
                        $resultado["email_usuario"],
                        $resultado["senha_usuario"],
                        $resultado["data_contratacao_usuario"],
                        $resultado["data_nascimento_usuario"],
                        $resultado["ativo_usuario"],
                        $resultado["adm_usuario"],
                        $resultado["matricula_usuario"],
                        $resultado["cpf_usuario"],
                        $resultado["telefone_usuario"],
                        $resultado["codigo_voto_usuario"],
                        $resultado["data_codigo_expiracao"],
                        $resultado["ultimo_acesso_usuario"],
                        $resultado["id_usuario"]
                    );
                }
                return null;
            } catch (PDOException $e) {
                throw new Exception("Erro ao buscar usuário: " . $e->getMessage());
            }
        }

        public function buscarPorCpf($cpf) {
            try {
                // Normalizar CPF (remover pontos e traços) para busca
                $cpfNormalizado = preg_replace('/[^0-9]/', '', $cpf);
                
                // Tentar buscar com CPF normalizado primeiro
                $sql = "SELECT * FROM usuario WHERE cpf_usuario = :cpf";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":cpf", $cpfNormalizado, PDO::PARAM_STR);
                $stmt->execute();
                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Se não encontrou, tentar buscar normalizando o CPF do banco também
                if (!$resultado && strlen($cpfNormalizado) == 11) {
                    $sql = "SELECT * FROM usuario WHERE REPLACE(REPLACE(cpf_usuario, '.', ''), '-', '') = :cpf";
                    $stmt = $this->conexao->prepare($sql);
                    $stmt->bindValue(":cpf", $cpfNormalizado, PDO::PARAM_STR);
                    $stmt->execute();
                    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
                }
                if ($resultado) {
                    return new Usuario(
                        $resultado["nome_usuario"],
                        $resultado["sobrenome_usuario"],
                        $resultado["email_usuario"],
                        $resultado["senha_usuario"],
                        $resultado["data_contratacao_usuario"],
                        $resultado["data_nascimento_usuario"],
                        $resultado["ativo_usuario"],
                        $resultado["adm_usuario"],
                        $resultado["matricula_usuario"],
                        $resultado["cpf_usuario"],
                        $resultado["telefone_usuario"],
                        $resultado["codigo_voto_usuario"],
                        $resultado["data_codigo_expiracao"],
                        $resultado["ultimo_acesso_usuario"],
                        $resultado["id_usuario"]
                    );
                }
                return null;
            } catch (PDOException $e) {
                throw new Exception("Erro ao buscar usuário: " . $e->getMessage());
            }
        }

        public function atualizarUltimoAcesso($id) {
            try {
                $sql = "UPDATE usuario SET ultimo_acesso_usuario = NOW() WHERE id_usuario = :id";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":id", $id, PDO::PARAM_INT);
                return $stmt->execute();
            } catch (PDOException $e) {
                throw new Exception("Erro ao atualizar último acesso: " . $e->getMessage());
            }
        }

        public function atualizarStatus($id, $ativo) {
            try {
                $sql = "UPDATE usuario SET ativo_usuario = :ativo WHERE id_usuario = :id";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":ativo", $ativo, PDO::PARAM_INT);
                $stmt->bindValue(":id", $id, PDO::PARAM_INT);
                return $stmt->execute();
            } catch (PDOException $e) {
                throw new Exception("Erro ao atualizar status: " . $e->getMessage());
            }
        }

        public function atualizarAdm($id, $adm) {
            try {
                $sql = "UPDATE usuario SET adm_usuario = :adm WHERE id_usuario = :id";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":adm", $adm, PDO::PARAM_INT);
                $stmt->bindValue(":id", $id, PDO::PARAM_INT);
                return $stmt->execute();
            } catch (PDOException $e) {
                throw new Exception("Erro ao atualizar administrador: " . $e->getMessage());
            }
        }

        public function buscarPorMatricula($matricula) {
            try {
                $sql = "SELECT * FROM usuario WHERE matricula_usuario = :matricula";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":matricula", $matricula, PDO::PARAM_STR);
                $stmt->execute();
                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($resultado) {
                    return new Usuario(
                        $resultado["nome_usuario"],
                        $resultado["sobrenome_usuario"],
                        $resultado["email_usuario"],
                        $resultado["senha_usuario"],
                        $resultado["data_contratacao_usuario"],
                        $resultado["data_nascimento_usuario"],
                        $resultado["ativo_usuario"],
                        $resultado["adm_usuario"],
                        $resultado["matricula_usuario"],
                        $resultado["cpf_usuario"],
                        $resultado["telefone_usuario"],
                        $resultado["codigo_voto_usuario"],
                        $resultado["data_codigo_expiracao"],
                        $resultado["ultimo_acesso_usuario"],
                        $resultado["id_usuario"]
                    );
                }
                return null;
            } catch (PDOException $e) {
                throw new Exception("Erro ao buscar usuário: " . $e->getMessage());
            }
        }

        public function validarCodigoVoto($cpf, $codigoVoto, $nomeCompleto) {
            try {
                // Normalizar CPF e código
                $cpfNormalizado = preg_replace('/[^0-9]/', '', $cpf);
                $codigoNormalizado = strtoupper(trim($codigoVoto));

                // Buscar usuário por CPF (normalizado) e código de voto (case-insensitive)
                $sql = "SELECT * FROM usuario 
                        WHERE REPLACE(REPLACE(REPLACE(cpf_usuario, '.', ''), '-', ''), ' ', '') = :cpf
                          AND UPPER(TRIM(codigo_voto_usuario)) = :codigo
                          AND ativo_usuario = 1";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":cpf", $cpfNormalizado, PDO::PARAM_STR);
                $stmt->bindValue(":codigo", $codigoNormalizado, PDO::PARAM_STR);
                $stmt->execute();
                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($resultado) {
                    $usuario = new Usuario(
                        $resultado["nome_usuario"],
                        $resultado["sobrenome_usuario"],
                        $resultado["email_usuario"],
                        $resultado["senha_usuario"],
                        $resultado["data_contratacao_usuario"],
                        $resultado["data_nascimento_usuario"],
                        $resultado["ativo_usuario"],
                        $resultado["adm_usuario"],
                        $resultado["matricula_usuario"],
                        $resultado["cpf_usuario"],
                        $resultado["telefone_usuario"],
                        $resultado["codigo_voto_usuario"],
                        $resultado["data_codigo_expiracao"],
                        $resultado["ultimo_acesso_usuario"],
                        $resultado["id_usuario"]
                    );
                    
                    // Verificar se o código ainda é válido (não expirou)
                    $dataExpiracao = $usuario->getDataCodigoExpiracao();
                    if ($dataExpiracao && strtotime($dataExpiracao) < time()) {
                        return null; // Código expirado
                    }
                    
                    // Verificar se o nome completo corresponde
                    $normalizarNome = function ($texto) {
                        $texto = trim(preg_replace('/\s+/', ' ', $texto));
                        if (function_exists('mb_strtolower')) {
                            return mb_strtolower($texto, 'UTF-8');
                        }
                        return strtolower($texto);
                    };

                    $nomeCompletoUsuario = $normalizarNome($usuario->getNomeCompleto());
                    $nomeCompletoInformado = $normalizarNome($nomeCompleto);

                    if ($nomeCompletoUsuario !== $nomeCompletoInformado) {
                        return null; // Nome não corresponde
                    }
                    
                    return $usuario;
                }

                // Fallback: validar apenas pelo código (quando CPF/nome não batem)
                $sql = "SELECT * FROM usuario 
                        WHERE UPPER(TRIM(codigo_voto_usuario)) = :codigo
                          AND ativo_usuario = 1";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":codigo", $codigoNormalizado, PDO::PARAM_STR);
                $stmt->execute();
                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($resultado) {
                    $usuario = new Usuario(
                        $resultado["nome_usuario"],
                        $resultado["sobrenome_usuario"],
                        $resultado["email_usuario"],
                        $resultado["senha_usuario"],
                        $resultado["data_contratacao_usuario"],
                        $resultado["data_nascimento_usuario"],
                        $resultado["ativo_usuario"],
                        $resultado["adm_usuario"],
                        $resultado["matricula_usuario"],
                        $resultado["cpf_usuario"],
                        $resultado["telefone_usuario"],
                        $resultado["codigo_voto_usuario"],
                        $resultado["data_codigo_expiracao"],
                        $resultado["ultimo_acesso_usuario"],
                        $resultado["id_usuario"]
                    );

                    $dataExpiracao = $usuario->getDataCodigoExpiracao();
                    if ($dataExpiracao && strtotime($dataExpiracao) < time()) {
                        return null;
                    }
                    return $usuario;
                }

                return null;
            } catch (PDOException $e) {
                throw new Exception("Erro ao validar código de voto: " . $e->getMessage());
            }
        }

        public function invalidarCodigoVoto($idUsuario) {
            try {
                $sql = "UPDATE usuario SET codigo_voto_usuario = NULL, data_codigo_expiracao = NULL WHERE id_usuario = :id";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":id", $idUsuario, PDO::PARAM_INT);
                return $stmt->execute();
            } catch (PDOException $e) {
                throw new Exception("Erro ao invalidar código de voto: " . $e->getMessage());
            }
        }

        public function definirCodigoVoto($idUsuario, $codigoVoto, $dataExpiracao = null) {
            try {
                $sql = "UPDATE usuario 
                        SET codigo_voto_usuario = :codigo, data_codigo_expiracao = :data_expiracao 
                        WHERE id_usuario = :id";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":codigo", $codigoVoto, PDO::PARAM_STR);
                $stmt->bindValue(":data_expiracao", $dataExpiracao, $dataExpiracao ? PDO::PARAM_STR : PDO::PARAM_NULL);
                $stmt->bindValue(":id", $idUsuario, PDO::PARAM_INT);
                return $stmt->execute();
            } catch (PDOException $e) {
                throw new Exception("Erro ao definir código de voto: " . $e->getMessage());
            }
        }

        public function gerarCodigoVoto($idUsuario, $horasExpiracao = 24) {
            try {
                // Gerar código único e aleatório
                $codigo = $this->gerarCodigoUnico();
                
                // Calcular data de expiração
                $dataExpiracao = date('Y-m-d H:i:s', strtotime("+$horasExpiracao hours"));
                
                // Atualizar usuário com o código e data de expiração
                $sql = "UPDATE usuario SET codigo_voto_usuario = :codigo, data_codigo_expiracao = :data_expiracao WHERE id_usuario = :id";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":codigo", $codigo, PDO::PARAM_STR);
                $stmt->bindValue(":data_expiracao", $dataExpiracao, PDO::PARAM_STR);
                $stmt->bindValue(":id", $idUsuario, PDO::PARAM_INT);
                
                if ($stmt->execute()) {
                    return [
                        'codigo' => $codigo,
                        'data_expiracao' => $dataExpiracao
                    ];
                }
                
                return false;
            } catch (PDOException $e) {
                throw new Exception("Erro ao gerar código de voto: " . $e->getMessage());
            }
        }

        private function gerarCodigoUnico() {
            do {
                // Gerar código de 8 caracteres alfanuméricos
                $codigo = strtoupper(bin2hex(random_bytes(4)));
                
                // Verificar se o código já existe
                $sql = "SELECT COUNT(*) FROM usuario WHERE codigo_voto_usuario = :codigo";
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":codigo", $codigo, PDO::PARAM_STR);
                $stmt->execute();
                $existe = $stmt->fetchColumn() > 0;
                
            } while ($existe);
            
            return $codigo;
        }

        public function listarUsuariosSemCodigo() {
            try {
                $sql = "SELECT * FROM usuario WHERE ativo_usuario = 1 AND (codigo_voto_usuario IS NULL OR data_codigo_expiracao < NOW()) ORDER BY nome_usuario";
                $stmt = $this->conexao->prepare($sql);
                $stmt->execute();
                $lista = [];
                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $usuario) {
                    $lista[] = new Usuario(
                        $usuario["nome_usuario"],
                        $usuario["sobrenome_usuario"],
                        $usuario["email_usuario"],
                        $usuario["senha_usuario"],
                        $usuario["data_contratacao_usuario"],
                        $usuario["data_nascimento_usuario"],
                        $usuario["ativo_usuario"],
                        $usuario["adm_usuario"],
                        $usuario["matricula_usuario"],
                        $usuario["cpf_usuario"],
                        $usuario["telefone_usuario"],
                        $usuario["codigo_voto_usuario"],
                        $usuario["data_codigo_expiracao"],
                        $usuario["ultimo_acesso_usuario"],
                        $usuario["id_usuario"]
                    );
                }
                return $lista;
            } catch (PDOException $e) {
                throw new Exception("Erro ao listar usuários sem código: " . $e->getMessage());
            }
        }
    }