<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Eleições</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php
        require_once __DIR__ . "/../utils/SiteConfig.php";
        $siteConfig = SiteConfig::get();
    ?>
    <div class="container py-5">
        <div class="bg-primary text-white rounded-3 p-4 d-flex align-items-center gap-3 shadow-sm">
            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="bi bi-gear-fill fs-4"></i>
            </div>
            <div>
                <h1 class="h4 mb-1">Eleição CIPA 2026</h1>
                <div class="small">Bem-vindo ao sistema de eleições.</div>
            </div>
        </div>

        <?php if ($siteConfig["site_disabled"]): ?>
            <div class="alert alert-warning mt-3">
                <strong>Sistema desabilitado:</strong> <?php echo htmlspecialchars($siteConfig["disabled_message"]); ?>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <?php if (isset($_SESSION["usuario_logado"])): ?>
                    <p class="mb-3">Olá, <?php echo $_SESSION["usuario_logado"]->getNomeCompleto(); ?>!</p>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if ($_SESSION["usuario_logado"]->getAdmUsuario() == 1): ?>
                            <a href="/code/cipa-t3/admin/dashboard" class="btn btn-primary">Painel Administrativo</a>
                        <?php else: ?>
                            <a href="/code/cipa-t3/eleitor/dashboard" class="btn btn-primary">Painel do Eleitor</a>
                        <?php endif; ?>
                        <a href="/code/cipa-t3/auth/logout" class="btn btn-outline-secondary">Sair</a>
                    </div>
                <?php else: ?>
                    <p class="mb-3">Faça login para acessar as funcionalidades.</p>
                    <a href="/code/cipa-t3/auth/login" class="btn btn-primary">Fazer Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>