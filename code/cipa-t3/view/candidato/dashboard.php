<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Candidato</title>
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
                    <i class="bi bi-person-badge fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-1">Olá, <?php echo $_SESSION["usuario_logado"]->getNomeCompleto(); ?></h1>
                    <div class="small">Painel do candidato</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="/code/cipa-t3/auth/logout" class="btn btn-light btn-sm">Sair</a>
            </div>
        </div>

        <?php if ($siteConfig["site_disabled"]): ?>
            <div class="alert alert-warning mt-3">
                <strong>Sistema desabilitado:</strong> <?php echo htmlspecialchars($siteConfig["disabled_message"]); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION["sucesso_candidatura"])): ?>
            <div class="alert alert-success mt-3">
                <?php echo $_SESSION["sucesso_candidatura"]; unset($_SESSION["sucesso_candidatura"]); ?>
            </div>
        <?php endif; ?>

        <div class="row g-3 mt-1">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Ações rápidas</h5>
                        <div class="d-flex flex-column gap-2">
                            <a href="/code/cipa-t3/candidato/editar-perfil" class="btn btn-outline-primary">Editar Perfil</a>
                            <a href="/code/cipa-t3/candidato/candidatar" class="btn btn-primary">Candidatar-se</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Status da candidatura</h5>
                        <?php if (isset($_SESSION["candidato_logado"])): ?>
                            <p><strong>Status:</strong> <?php echo $_SESSION["candidato_logado"]->getStatus_candidato(); ?></p>
                            <p><strong>Número:</strong> <?php echo $_SESSION["candidato_logado"]->getNumero_candidato(); ?></p>
                            <?php if ($_SESSION["candidato_logado"]->getFoto_candidato()): ?>
                                <img src="/code/cipa-t3/<?php echo $_SESSION["candidato_logado"]->getFoto_candidato(); ?>" 
                                     alt="Foto do candidato" class="img-thumbnail" style="max-width: 180px;">
                            <?php endif; ?>
                        <?php else: ?>
                            <p>Você ainda não se candidatou.</p>
                            <a href="/code/cipa-t3/candidato/candidatar" class="btn btn-outline-primary">Quero me candidatar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
