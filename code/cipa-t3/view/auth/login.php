<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Eleições</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php
        require_once __DIR__ . "/../../utils/SiteConfig.php";
        $siteConfig = SiteConfig::get();
        $formDisabled = $siteConfig["site_disabled"] ? "disabled" : "";
    ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <strong>Login</strong>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if ($siteConfig["site_disabled"]): ?>
                            <div class="alert alert-warning">
                                <strong>Sistema desabilitado:</strong> <?php echo htmlspecialchars($siteConfig["disabled_message"]); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_SESSION["erro_login"])): ?>
                            <div class="alert alert-danger">
                                <?php echo $_SESSION["erro_login"]; unset($_SESSION["erro_login"]); ?>
                            </div>
                        <?php endif; ?>

                        <form action="/code/cipa-t3/auth/login" method="POST">
                            <div class="mb-3">
                                <label for="matricula_usuario" class="form-label">Matrícula</label>
                                <input type="text" id="matricula_usuario" name="matricula_usuario" class="form-control" required <?php echo $formDisabled; ?>>
                            </div>
                            <div class="mb-3">
                                <label for="senha_usuario" class="form-label">Senha</label>
                                <input type="password" id="senha_usuario" name="senha_usuario" class="form-control" required <?php echo $formDisabled; ?>>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" <?php echo $formDisabled; ?>>Entrar</button>
                        </form>
                    </div>
                    <div class="card-footer bg-white text-center">
                        <a href="/code/cipa-t3/" class="text-decoration-none">Voltar ao início</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
