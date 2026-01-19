<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Documento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Criar Documento</h1>
                <p class="text-muted mb-0">Cadastre o documento e vincule a uma eleição.</p>
            </div>
            <a href="/code/cipa-t3/admin/documentos" class="btn btn-outline-secondary">Voltar</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="/code/cipa-t3/admin/documentos/criar" method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-6">
                        <label for="eleicao_fk" class="form-label">Eleição</label>
                        <select id="eleicao_fk" name="eleicao_fk" class="form-select" required>
                            <option value="">Selecione uma eleição</option>
                            <?php if (isset($_SESSION["lista_eleicoes"])): ?>
                                <?php foreach ($_SESSION["lista_eleicoes"] as $eleicao): ?>
                                    <option value="<?php echo $eleicao->getIdEleicao(); ?>">
                                        <?php echo $eleicao->getTituloEleicao(); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="tipo_documento" class="form-label">Tipo</label>
                        <select id="tipo_documento" name="tipo_documento" class="form-select" required>
                            <option value="Edital">Edital</option>
                            <option value="Ata">Ata</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label for="titulo_documento" class="form-label">Título</label>
                        <input type="text" id="titulo_documento" name="titulo_documento" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="arquivo_documento" class="form-label">Arquivo PDF</label>
                        <input type="file" id="arquivo_documento" name="arquivo_documento" class="form-control" accept=".pdf" required>
                    </div>
                    <div class="col-md-6">
                        <label for="data_inicio_documento" class="form-label">Data de Início</label>
                        <input type="date" id="data_inicio_documento" name="data_inicio_documento" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="data_fim_documento" class="form-label">Data de Fim</label>
                        <input type="date" id="data_fim_documento" name="data_fim_documento" class="form-control" required>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Criar Documento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
