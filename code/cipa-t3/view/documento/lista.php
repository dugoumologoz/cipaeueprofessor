<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Documentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Gerenciar Documentos</h1>
                <p class="text-muted mb-0">Cadastre e organize os documentos da eleição.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="/code/cipa-t3/admin/dashboard" class="btn btn-outline-secondary">Voltar</a>
                <a href="/code/cipa-t3/admin/documentos/criar" class="btn btn-primary">Criar Novo Documento</a>
            </div>
        </div>

        <?php if (isset($_SESSION["lista_documentos"])): ?>
            <?php if (empty($_SESSION["lista_documentos"])): ?>
                <div class="alert alert-warning">Não há documentos cadastrados.</div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Título</th>
                                        <th>Tipo</th>
                                        <th>Eleição</th>
                                        <th>Data Início</th>
                                        <th>Data Fim</th>
                                        <th>Opções</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($_SESSION["lista_documentos"] as $documento): ?>
                                        <tr>
                                            <td><?php echo $documento->getTitulo_documento(); ?></td>
                                            <td><?php echo $documento->getTipo_documento(); ?></td>
                                            <td><?php echo $documento->titulo_eleicao ?? ""; ?></td>
                                            <td><?php echo date("d/m/Y", strtotime($documento->getData_inicio_documento())); ?></td>
                                            <td><?php echo date("d/m/Y", strtotime($documento->getData_fim_documento())); ?></td>
                                            <td class="text-nowrap">
                                                <a href="/code/cipa-t3/<?php echo $documento->getArquivo_documento(); ?>" target="_blank" class="btn btn-sm btn-outline-primary">Visualizar</a>
                                                <form action="/code/cipa-t3/admin/documentos/excluir" method="POST" class="d-inline js-confirm" data-titulo="Excluir documento?" data-texto="Esta ação não poderá ser desfeita.">
                                                    <input type="hidden" name="id_documento" value="<?php echo $documento->getId_documento(); ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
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
