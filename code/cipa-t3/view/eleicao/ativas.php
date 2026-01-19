<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eleições Ativas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php
        require_once __DIR__ . "/../../utils/SiteConfig.php";
        $siteConfig = SiteConfig::get();
    ?>
    <div class="container py-4">
        <div class="bg-primary text-white rounded-3 p-4 d-flex align-items-center justify-content-between shadow-sm">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-gear-fill fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-1">Eleições CIPA 2026</h1>
                    <div class="small">Escolha uma eleição ativa para votar.</div>
                </div>
            </div>
            <a href="/code/cipa-t3/eleitor/dashboard" class="btn btn-light btn-sm">Voltar</a>
        </div>

        <?php if ($siteConfig["site_disabled"]): ?>
            <div class="alert alert-warning mt-3">
                <strong>Sistema desabilitado:</strong> <?php echo htmlspecialchars($siteConfig["disabled_message"]); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION["lista_eleicoes_ativas"])): ?>
            <?php if (empty($_SESSION["lista_eleicoes_ativas"])): ?>
                <div class="alert alert-warning mt-3">Não há eleições ativas no momento.</div>
            <?php else: ?>
                <div class="row g-3 mt-1">
                    <?php foreach ($_SESSION["lista_eleicoes_ativas"] as $eleicao): ?>
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $eleicao->getTituloEleicao(); ?></h5>
                                    <p class="text-muted"><?php echo $eleicao->getDescricaoEleicao(); ?></p>
                                    <div class="small mb-3">
                                        Período: <?php echo date("d/m/Y", strtotime($eleicao->getDataInicioEleicao())); ?>
                                        até <?php echo date("d/m/Y", strtotime($eleicao->getDataFimEleicao())); ?>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="<?php echo $siteConfig["site_disabled"] ? "#" : "/code/cipa-t3/voto/autenticar"; ?>" class="btn btn-sm btn-primary <?php echo $siteConfig["site_disabled"] ? "disabled" : ""; ?>">Votar</a>
                                        <a href="/code/cipa-t3/voto/grafico?id_eleicao=<?php echo $eleicao->getIdEleicao(); ?>" class="btn btn-sm btn-outline-secondary">Resultados</a>
                                        <a href="/code/cipa-t3/documento/listar?eleicao_fk=<?php echo $eleicao->getIdEleicao(); ?>" class="btn btn-sm btn-outline-secondary">Documentos</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
