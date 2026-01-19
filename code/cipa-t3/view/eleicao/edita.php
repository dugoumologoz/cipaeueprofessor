<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Eleição</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Gerenciar Eleição</h1>
                <p class="text-muted mb-0">Edite os dados e acompanhe os candidatos vinculados.</p>
            </div>
            <a href="/code/cipa-t3/admin/eleicoes" class="btn btn-outline-secondary">Voltar</a>
        </div>

        <?php if (isset($_SESSION["eleicao_editar"])): ?>
            <?php $eleicao = $_SESSION["eleicao_editar"]; ?>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Dados da Eleição</h5>
                            <form action="/code/cipa-t3/admin/eleicoes/editar" method="POST">
                                <input type="hidden" name="id_eleicao" value="<?php echo $eleicao->getIdEleicao(); ?>">

                                <div class="mb-3">
                                    <label for="titulo_eleicao" class="form-label">Título</label>
                                    <input type="text" id="titulo_eleicao" name="titulo_eleicao" class="form-control"
                                           value="<?php echo $eleicao->getTituloEleicao(); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="descricao_eleicao" class="form-label">Descrição</label>
                                    <textarea id="descricao_eleicao" name="descricao_eleicao" rows="4" class="form-control" required><?php echo $eleicao->getDescricaoEleicao(); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="data_inicio_eleicao" class="form-label">Data de Início</label>
                                    <input type="datetime-local" id="data_inicio_eleicao" name="data_inicio_eleicao" class="form-control"
                                           value="<?php echo date("Y-m-d\TH:i", strtotime($eleicao->getDataInicioEleicao())); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="data_fim_eleicao" class="form-label">Data de Fim</label>
                                    <input type="datetime-local" id="data_fim_eleicao" name="data_fim_eleicao" class="form-control"
                                           value="<?php echo date("Y-m-d\TH:i", strtotime($eleicao->getDataFimEleicao())); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="status_eleicao" class="form-label">Status</label>
                                    <select id="status_eleicao" name="status_eleicao" class="form-select">
                                        <option value="Inscrição" <?php echo $eleicao->getStatusEleicao() === "Inscrição" ? "selected" : ""; ?>>Inscrição</option>
                                        <option value="Validação" <?php echo $eleicao->getStatusEleicao() === "Validação" ? "selected" : ""; ?>>Validação</option>
                                        <option value="Votação" <?php echo $eleicao->getStatusEleicao() === "Votação" ? "selected" : ""; ?>>Votação</option>
                                        <option value="Finalizada" <?php echo $eleicao->getStatusEleicao() === "Finalizada" ? "selected" : ""; ?>>Finalizada</option>
                                        <option value="Cancelada" <?php echo $eleicao->getStatusEleicao() === "Cancelada" ? "selected" : ""; ?>>Cancelada</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="data_comunicacao_sindicato" class="form-label">Data de Comunicação ao Sindicato</label>
                                    <input type="date" id="data_comunicacao_sindicato" name="data_comunicacao_sindicato" class="form-control"
                                           value="<?php echo $eleicao->getDataComunicacaoSindicato() ? date("Y-m-d", strtotime($eleicao->getDataComunicacaoSindicato())) : ""; ?>">
                                </div>

                                <div class="form-check mb-2">
                                    <input type="checkbox" name="ativo_eleicao" value="1" class="form-check-input"
                                           <?php echo $eleicao->getAtivoEleicao() ? "checked" : ""; ?> id="ativo_eleicao">
                                    <label class="form-check-label" for="ativo_eleicao">Eleição ativa</label>
                                </div>

                                <div class="form-check mb-3">
                                    <input type="checkbox" name="permite_voto_branco" value="1" class="form-check-input"
                                           <?php echo $eleicao->getPermiteVotoBranco() ? "checked" : ""; ?> id="permite_voto_branco">
                                    <label class="form-check-label" for="permite_voto_branco">Permite voto branco</label>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Atualizar eleição</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white d-flex align-items-center">
                            <i class="bi bi-people-fill text-primary me-2"></i>
                            <strong>Candidatos da eleição</strong>
                        </div>
                        <div class="card-body">
                            <?php if (empty($_SESSION["lista_candidatos_eleicao"])): ?>
                                <div class="alert alert-warning mb-0">Nenhum candidato vinculado a esta eleição.</div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Foto</th>
                                                <th>Nome</th>
                                                <th>Matrícula</th>
                                                <th>Número</th>
                                                <th>Status</th>
                                                <th>Registrado em</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($_SESSION["lista_candidatos_eleicao"] as $candidato): ?>
                                                <tr>
                                                    <td>
                                                        <?php if (!empty($candidato->getFoto_candidato())): ?>
                                                            <img src="/code/cipa-t3/<?php echo $candidato->getFoto_candidato(); ?>" alt="Foto" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                                        <?php else: ?>
                                                            <span class="text-muted">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo $candidato->nome_completo ?? ""; ?></td>
                                                    <td><?php echo $candidato->matricula_usuario ?? "-"; ?></td>
                                                    <td><?php echo $candidato->getNumero_candidato(); ?></td>
                                                    <td><?php echo $candidato->getStatus_candidato(); ?></td>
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
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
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
