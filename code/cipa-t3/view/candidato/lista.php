<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Candidatos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Gerenciar Candidatos</h1>
                <p class="text-muted mb-0">Lista completa com dados do candidato e do usuário.</p>
            </div>
            <a href="/code/cipa-t3/admin/dashboard" class="btn btn-outline-secondary">Voltar</a>
        </div>
        
        <?php if (isset($_SESSION["lista_candidatos"])): ?>
            <?php if (empty($_SESSION["lista_candidatos"])): ?>
                <div class="alert alert-warning">Não há candidatos cadastrados.</div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Foto</th>
                                        <th>ID Usuário</th>
                                        <th>Nome</th>
                                        <th>Matrícula</th>
                                        <th>E-mail</th>
                                        <th>CPF</th>
                                        <th>Telefone</th>
                                        <th>Nascimento</th>
                                        <th>Contratação</th>
                                        <th>Adm</th>
                                        <th>Ativo usuário</th>
                                        <th>Número</th>
                                        <th>Status</th>
                                        <th>Ativo</th>
                                        <th>Código voto</th>
                                        <th>Expiração</th>
                                        <th>Último acesso</th>
                                        <th>Registrado em</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($_SESSION["lista_candidatos"] as $candidato): ?>
                                        <tr>
                                            <td>
                                                <?php if (!empty($candidato->getFoto_candidato())): ?>
                                                    <img src="/code/cipa-t3/<?php echo $candidato->getFoto_candidato(); ?>" alt="Foto" class="rounded-circle" style="width: 42px; height: 42px; object-fit: cover;">
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $candidato->getFuncionario_fk(); ?></td>
                                            <td><?php echo $candidato->nome_completo ?? ""; ?></td>
                                            <td><?php echo $candidato->matricula_usuario ?? "-"; ?></td>
                                            <td><?php echo $candidato->email_usuario ?? "-"; ?></td>
                                            <td><?php echo $candidato->cpf_usuario ?? "-"; ?></td>
                                            <td><?php echo $candidato->telefone_usuario ?? "-"; ?></td>
                                            <td><?php echo !empty($candidato->data_nascimento_usuario) ? date("d/m/Y", strtotime($candidato->data_nascimento_usuario)) : "-"; ?></td>
                                            <td><?php echo !empty($candidato->data_contratacao_usuario) ? date("d/m/Y", strtotime($candidato->data_contratacao_usuario)) : "-"; ?></td>
                                            <td><?php echo isset($candidato->adm_usuario) ? ($candidato->adm_usuario ? "Sim" : "Não") : "-"; ?></td>
                                            <td><?php echo isset($candidato->ativo_usuario) ? ($candidato->ativo_usuario ? "Sim" : "Não") : "-"; ?></td>
                                            <td><?php echo $candidato->getNumero_candidato(); ?></td>
                                            <td><?php echo $candidato->getStatus_candidato(); ?></td>
                                            <td><?php echo $candidato->getAtivo_candidato() ? "Sim" : "Não"; ?></td>
                                            <td><?php echo $candidato->codigo_voto_usuario ?? "-"; ?></td>
                                            <td><?php echo !empty($candidato->data_codigo_expiracao) ? date("d/m/Y", strtotime($candidato->data_codigo_expiracao)) : "-"; ?></td>
                                            <td><?php echo !empty($candidato->ultimo_acesso_usuario) ? date("d/m/Y H:i", strtotime($candidato->ultimo_acesso_usuario)) : "-"; ?></td>
                                            <td><?php echo date("d/m/Y H:i", strtotime($candidato->getData_registro_candidato())); ?></td>
                                            <td class="text-nowrap">
                                                <?php if ($candidato->getStatus_candidato() !== "Aprovado"): ?>
                                                    <form action="/code/cipa-t3/admin/candidatos/aprovar" method="POST" class="d-inline">
                                                        <input type="hidden" name="id_candidato" value="<?php echo $candidato->getId_candidato(); ?>">
                                                        <button type="submit" class="btn btn-sm btn-success">Aprovar</button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <?php if ($candidato->getStatus_candidato() !== "Rejeitado"): ?>
                                                    <form action="/code/cipa-t3/admin/candidatos/remover" method="POST" class="d-inline js-confirm" data-titulo="Remover candidatura?" data-texto="Esta ação rejeita a candidatura.">
                                                        <input type="hidden" name="id_candidato" value="<?php echo $candidato->getId_candidato(); ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remover</button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <form action="/code/cipa-t3/admin/candidatos/abortar" method="POST" class="d-inline js-confirm" data-titulo="Abortar candidatura?" data-texto="Esta ação marca a candidatura como cancelada.">
                                                    <input type="hidden" name="id_candidato" value="<?php echo $candidato->getId_candidato(); ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-warning">Abortar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll(".js-confirm").forEach(function (form) {
            form.addEventListener("submit", function (event) {
                event.preventDefault();
                Swal.fire({
                    icon: "warning",
                    title: form.dataset.titulo || "Confirmar ação?",
                    text: form.dataset.texto || "Deseja continuar?",
                    showCancelButton: true,
                    confirmButtonText: "Sim, continuar",
                    cancelButtonText: "Cancelar"
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</body>
</html>
