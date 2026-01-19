<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Documento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <?php if (isset($_SESSION["documento_visualizar"])): ?>
            <?php $documento = $_SESSION["documento_visualizar"]; ?>
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1"><?php echo $documento->getTitulo_documento(); ?></h1>
                    <p class="text-muted mb-0"><?php echo $documento->titulo_eleicao ?? ""; ?></p>
                </div>
                <a href="/code/cipa-t3/eleitor/documentos" class="btn btn-outline-secondary">Voltar</a>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <p><strong>Tipo:</strong> <?php echo $documento->getTipo_documento(); ?></p>
                    <p><strong>Período:</strong> 
                        <?php echo date("d/m/Y", strtotime($documento->getData_inicio_documento())); ?> 
                        até <?php echo date("d/m/Y", strtotime($documento->getData_fim_documento())); ?>
                    </p>
                    <?php if ($documento->getArquivo_documento()): ?>
                        <div class="ratio ratio-16x9">
                            <iframe src="/code/cipa-t3/<?php echo $documento->getArquivo_documento(); ?>"></iframe>
                        </div>
                        <div class="mt-3">
                            <a href="/code/cipa-t3/<?php echo $documento->getArquivo_documento(); ?>" download class="btn btn-primary">Baixar Documento</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
