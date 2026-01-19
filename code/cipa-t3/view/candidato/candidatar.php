
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidatar-se</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php
        require_once __DIR__ . "/../../utils/SiteConfig.php";
        $siteConfig = SiteConfig::get();
        $formDisabled = $siteConfig["site_disabled"] ? "disabled" : "";
    ?>
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Candidatar-se a uma Eleição</h1>
                <p class="text-muted mb-0">Preencha os dados para registrar sua candidatura.</p>
            </div>
            <a href="/code/cipa-t3/candidato/dashboard" class="btn btn-outline-secondary">Voltar</a>
        </div>

        <?php if ($siteConfig["site_disabled"]): ?>
            <div class="alert alert-warning">
                <strong>Sistema desabilitado:</strong> <?php echo htmlspecialchars($siteConfig["disabled_message"]); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION["erro_candidatura"])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION["erro_candidatura"]; unset($_SESSION["erro_candidatura"]); ?>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="/code/cipa-t3/candidato/candidatar" method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-6">
                        <label for="matricula_usuario" class="form-label">Matrícula do Usuário</label>
                        <input type="text" id="matricula_usuario" name="matricula_usuario" class="form-control" required
                               placeholder="Digite a matrícula do usuário" <?php echo $formDisabled; ?>>
                        <div class="form-text">A matrícula será verificada no sistema.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="eleicao_fk" class="form-label">Eleição</label>
                        <select id="eleicao_fk" name="eleicao_fk" class="form-select" required <?php echo $formDisabled; ?>>
                            <option value="">Selecione uma eleição</option>
                            <?php if (isset($_SESSION["lista_eleicoes_ativas"])): ?>
                                <?php foreach ($_SESSION["lista_eleicoes_ativas"] as $eleicao): ?>
                                    <option value="<?php echo $eleicao->getIdEleicao(); ?>">
                                        <?php echo $eleicao->getTituloEleicao(); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="numero_candidato" class="form-label">Número de Candidatura</label>
                        <input type="number" id="numero_candidato" name="numero_candidato" class="form-control" required min="1" <?php echo $formDisabled; ?>>
                    </div>
                    <div class="col-md-8">
                        <label for="foto_candidato" class="form-label">Foto</label>
                        <input type="file" id="foto_candidato" name="foto_candidato" class="form-control" accept="image/*" <?php echo $formDisabled; ?>>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary" <?php echo $formDisabled; ?>>Candidatar-se</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
