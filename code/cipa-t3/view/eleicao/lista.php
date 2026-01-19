<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Eleições</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Gerenciar Eleições</h1>
                <p class="text-muted mb-0">Crie e acompanhe as eleições do sistema.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="/code/cipa-t3/admin/dashboard" class="btn btn-outline-secondary">Voltar</a>
                <a href="/code/cipa-t3/admin/eleicoes/criar" class="btn btn-primary">Criar Nova Eleição</a>
            </div>
        </div>

        <?php if (isset($_SESSION["lista_eleicoes"])): ?>
            <?php if (empty($_SESSION["lista_eleicoes"])): ?>
                <div class="alert alert-warning">Não há eleições cadastradas.</div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Título</th>
                                        <th>Descrição</th>
                                        <th>Data Início</th>
                                        <th>Data Fim</th>
                                        <th>Status</th>
                                        <th>Opções</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($_SESSION["lista_eleicoes"] as $eleicao): ?>
                                        <tr>
                                            <td><?php echo $eleicao->getTituloEleicao(); ?></td>
                                            <td><?php echo $eleicao->getDescricaoEleicao(); ?></td>
                                            <td><?php echo date("d/m/Y", strtotime($eleicao->getDataInicioEleicao())); ?></td>
                                            <td><?php echo date("d/m/Y", strtotime($eleicao->getDataFimEleicao())); ?></td>
                                            <td><?php echo $eleicao->getStatusEleicao(); ?></td>
                                            <td class="text-nowrap">
                                                <a href="/code/cipa-t3/admin/eleicoes/editar?id_eleicao=<?php echo $eleicao->getIdEleicao(); ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                                <a href="/code/cipa-t3/admin/funcionarios-sem-voto?eleicao_fk=<?php echo $eleicao->getIdEleicao(); ?>" class="btn btn-sm btn-outline-secondary">Ver sem voto</a>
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
