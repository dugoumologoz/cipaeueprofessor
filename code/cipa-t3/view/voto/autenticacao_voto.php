<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autenticação para Votação</title>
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
                            <i class="bi bi-shield-lock"></i>
                            <strong>Autenticação para Votação</strong>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Informe seus dados para acessar a cédula eletrônica.</p>

                        <?php if ($siteConfig["site_disabled"]): ?>
                            <div class="alert alert-warning">
                                <strong>Sistema desabilitado:</strong> <?php echo htmlspecialchars($siteConfig["disabled_message"]); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_SESSION["erro_votacao"])): ?>
                            <div class="alert alert-danger">
                                <?php echo $_SESSION["erro_votacao"]; unset($_SESSION["erro_votacao"]); ?>
                            </div>
                        <?php endif; ?>

                        <form action="/code/cipa-t3/voto/autenticar" method="POST">
                            <div class="mb-3">
                                <label for="codigo_voto" class="form-label">Código de Voto</label>
                                <input type="text" id="codigo_voto" name="codigo_voto" class="form-control" required
                                       placeholder="Digite seu código de voto" <?php echo $formDisabled; ?>>
                            </div>
                            <div class="mb-3">
                                <label for="cpf_usuario" class="form-label">CPF</label>
                                <input type="text" id="cpf_usuario" name="cpf_usuario" class="form-control" required
                                       placeholder="000.000.000-00" maxlength="14" <?php echo $formDisabled; ?>>
                            </div>
                            <div class="mb-3">
                                <label for="nome_completo" class="form-label">Nome Completo</label>
                                <input type="text" id="nome_completo" name="nome_completo" class="form-control" required
                                       placeholder="Digite seu nome completo" <?php echo $formDisabled; ?>>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" <?php echo $formDisabled; ?>>Autenticar e Votar</button>
                        </form>

                        <div class="alert alert-info mt-3 mb-0">
                            <strong>Importante:</strong> o código de voto será invalidado após o voto ser confirmado.
                        </div>
                    </div>
                    <div class="card-footer bg-white text-center">
                        <a href="/code/cipa-t3/eleitor/dashboard" class="text-decoration-none">Voltar ao painel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('cpf_usuario').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                e.target.value = value;
            }
        });
    </script>
</body>
</html>
