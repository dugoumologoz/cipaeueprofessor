<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentos da Eleição</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Documentos</h1>
                <?php if (isset($_SESSION["eleicao_documentos"])): ?>
                    <p class="text-muted mb-0">Eleição: <?php echo $_SESSION["eleicao_documentos"]->getTituloEleicao(); ?></p>
                <?php endif; ?>
            </div>
            <a href="/code/cipa-t3/eleitor/dashboard" class="btn btn-outline-secondary">Voltar</a>
        </div>

        <?php if (isset($_SESSION["lista_documentos_eleicao"])): ?>
            <?php if (empty($_SESSION["lista_documentos_eleicao"])): ?>
                <div class="alert alert-warning">Não há documentos disponíveis para esta eleição.</div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Título</th>
                                        <th>Tipo</th>
                                        <th>Data Início</th>
                                        <th>Data Fim</th>
                                        <th>Opções</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($_SESSION["lista_documentos_eleicao"] as $documento): ?>
                                        <tr>
                                            <td><?php echo $documento->getTitulo_documento(); ?></td>
                                            <td><?php echo $documento->getTipo_documento(); ?></td>
                                            <td><?php echo date("d/m/Y", strtotime($documento->getData_inicio_documento())); ?></td>
                                            <td><?php echo date("d/m/Y", strtotime($documento->getData_fim_documento())); ?></td>
                                            <td>
                                                <a href="/code/cipa-t3/documento/visualizar?id_documento=<?php echo $documento->getId_documento(); ?>" class="btn btn-sm btn-outline-primary">Visualizar</a>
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
</body>
</html>
