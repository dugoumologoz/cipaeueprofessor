<?php
    $usuarioEditar = $_SESSION["usuario_editar"] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Editar Usuário</h1>
                <p class="text-muted mb-0">Atualize os dados do usuário.</p>
            </div>
            <a href="/code/cipa-t3/usuario/lista" class="btn btn-outline-secondary">Voltar</a>
        </div>

        <?php if ($usuarioEditar): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="/code/cipa-t3/usuario/edita" method="POST" class="row g-3">
                        <input type="hidden" name="id_usuario" value="<?php echo $usuarioEditar->getIdUsuario(); ?>">
                        
                        <div class="col-md-6">
                            <label for="nome_usuario" class="form-label">Nome</label>
                            <input type="text" id="nome_usuario" name="nome_usuario" class="form-control"
                                   value="<?php echo $usuarioEditar->getNomeUsuario(); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="sobrenome_usuario" class="form-label">Sobrenome</label>
                            <input type="text" id="sobrenome_usuario" name="sobrenome_usuario" class="form-control"
                                   value="<?php echo $usuarioEditar->getSobrenomeUsuario(); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email_usuario" class="form-label">E-mail</label>
                            <input type="email" id="email_usuario" name="email_usuario" class="form-control"
                                   value="<?php echo $usuarioEditar->getEmailUsuario(); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="senha_usuario" class="form-label">Nova Senha (opcional)</label>
                            <input type="password" id="senha_usuario" name="senha_usuario" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="matricula_usuario" class="form-label">Matrícula</label>
                            <input type="text" id="matricula_usuario" name="matricula_usuario" class="form-control"
                                   value="<?php echo $usuarioEditar->getMatriculaUsuario(); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="telefone_usuario" class="form-label">Telefone</label>
                            <input type="tel" id="telefone_usuario" name="telefone_usuario" class="form-control"
                                   value="<?php echo $usuarioEditar->getTelefoneUsuario(); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="data_nascimento_usuario" class="form-label">Data de Nascimento</label>
                            <input type="date" id="data_nascimento_usuario" name="data_nascimento_usuario" class="form-control"
                                   value="<?php echo $usuarioEditar->getDataNascimentoUsuario(); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="data_contratacao_usuario" class="form-label">Data de Contratação</label>
                            <input type="date" id="data_contratacao_usuario" name="data_contratacao_usuario" class="form-control"
                                   value="<?php echo $usuarioEditar->getDataContratacaoUsuario(); ?>">
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Atualizar Usuário</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Usuário não encontrado.</div>
        <?php endif; ?>
    </div>
</body>
</html>
