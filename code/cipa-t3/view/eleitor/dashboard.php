<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Eleitor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php
        require_once __DIR__ . "/../../repos/EleicaoDAO.php";
        require_once __DIR__ . "/../../utils/SiteConfig.php";
        $eleicaoDAO = new EleicaoDAO();
        $eleicoes = $eleicaoDAO->listarAtivas();
        $eleicaoPrincipal = !empty($eleicoes) ? $eleicoes[0] : null;
        $siteConfig = SiteConfig::get();
    ?>

    <div class="container py-4">
        <div class="bg-primary text-white rounded-3 p-4 d-flex align-items-center justify-content-between shadow-sm">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-gear-fill fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-1">Eleição CIPA 2026</h1>
                    <div class="small">Bem-vindo, <?php echo $_SESSION["usuario_logado"]->getNomeCompleto(); ?></div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="/code/cipa-t3/eleitor/documentos" class="btn btn-outline-light btn-sm">Documentos</a>
                <a href="/code/cipa-t3/auth/logout" class="btn btn-light btn-sm">Sair</a>
            </div>
        </div>

        <?php if (isset($_SESSION["erro"])): ?>
            <div class="alert alert-danger mt-3">
                <?php echo $_SESSION["erro"]; unset($_SESSION["erro"]); ?>
            </div>
        <?php endif; ?>

        <?php if ($siteConfig["site_disabled"]): ?>
            <div class="alert alert-warning mt-3">
                <strong>Sistema desabilitado:</strong> <?php echo htmlspecialchars($siteConfig["disabled_message"]); ?>
            </div>
        <?php endif; ?>

        <div class="row g-3 mt-1">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex gap-3">
                        <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-check2-square fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Status da votação</div>
                            <div class="fw-semibold">
                                <?php echo $eleicaoPrincipal ? "Você ainda não votou" : "Sem eleição ativa"; ?>
                            </div>
                            <div class="small text-muted">
                                <?php echo $eleicaoPrincipal ? $eleicaoPrincipal->getTituloEleicao() : "Aguarde novas eleições."; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex gap-3">
                        <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-people-fill fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Candidatos</div>
                            <div class="fw-semibold">Ver lista completa</div>
                            <div class="small text-muted">Disponível durante a votação.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex gap-3">
                        <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-journal-text fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Regras da eleição</div>
                            <div class="fw-semibold">Consulte os documentos</div>
                            <div class="small text-muted">Atas, comunicados e regulamento.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <?php
                $votarLink = $siteConfig["site_disabled"] ? "#" : "/code/cipa-t3/eleitor/eleicoes";
                $votarClasses = "btn btn-primary px-5 py-2" . ($siteConfig["site_disabled"] ? " disabled" : "");
            ?>
            <a href="<?php echo $votarLink; ?>" class="<?php echo $votarClasses; ?>" <?php echo $siteConfig["site_disabled"] ? "aria-disabled='true'" : ""; ?>>VOTAR AGORA</a>
        </div>

        <div class="mt-5">
            <h2 class="h5 mb-3">Eleições ativas</h2>
            <?php if (empty($eleicoes)): ?>
                <div class="alert alert-warning">Não há eleições ativas no momento.</div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($eleicoes as $eleicao): ?>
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
                                        <a href="/code/cipa-t3/voto/autenticar" class="btn btn-sm btn-primary">Votar</a>
                                        <a href="/code/cipa-t3/voto/grafico?id_eleicao=<?php echo $eleicao->getIdEleicao(); ?>" class="btn btn-sm btn-outline-secondary">Resultados</a>
                                        <a href="/code/cipa-t3/documento/listar?eleicao_fk=<?php echo $eleicao->getIdEleicao(); ?>" class="btn btn-sm btn-outline-secondary">Documentos</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <footer class="text-center text-muted mt-5">
            Desenvolvido por Angelo &amp; William
        </footer>
    </div>
</body>
</html>
