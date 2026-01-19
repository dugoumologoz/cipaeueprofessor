<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php
        require_once __DIR__ . "/../../repos/UsuarioDAO.php";
        require_once __DIR__ . "/../../repos/EleicaoDAO.php";
        require_once __DIR__ . "/../../repos/CandidatoDAO.php";
        require_once __DIR__ . "/../../utils/SiteConfig.php";

        $usuarioDAO = new UsuarioDAO();
        $eleicaoDAO = new EleicaoDAO();
        $candidatoDAO = new CandidatoDAO();

        $totalUsuarios = count($usuarioDAO->listarTodos());
        $totalEleicoes = count($eleicaoDAO->listarTodos());
        $totalCandidatos = count($candidatoDAO->listarTodos());
        $siteConfig = SiteConfig::get();
    ?>

    <div class="container py-4">
        <div class="bg-primary text-white rounded-3 p-4 d-flex align-items-center justify-content-between shadow-sm">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-gear-fill fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-1">Painel Administrativo</h1>
                    <div class="small">Gestão completa das eleições e usuários.</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="/code/cipa-t3/auth/logout" class="btn btn-light btn-sm">Sair</a>
            </div>
        </div>

        <?php if (isset($_SESSION["sucesso"])): ?>
            <div class="alert alert-success mt-3">
                <?php echo $_SESSION["sucesso"]; unset($_SESSION["sucesso"]); ?>
            </div>
        <?php endif; ?>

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
            <div class="col-md-3">
                <a href="/code/cipa-t3/admin/usuarios" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex gap-3">
                            <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-people-fill fs-4"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Usuários</div>
                                <div class="fw-semibold"><?php echo $totalUsuarios; ?> cadastrados</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="/code/cipa-t3/admin/eleicoes" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex gap-3">
                            <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-calendar-event fs-4"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Eleições</div>
                                <div class="fw-semibold"><?php echo $totalEleicoes; ?> registradas</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="/code/cipa-t3/admin/candidatos" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex gap-3">
                            <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-person-badge fs-4"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Candidatos</div>
                                <div class="fw-semibold"><?php echo $totalCandidatos; ?> inscritos</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="/code/cipa-t3/admin/documentos" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex gap-3">
                            <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-journal-text fs-4"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Documentos</div>
                                <div class="fw-semibold">Gerenciar arquivos</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <strong>Ações rápidas</strong>
                    </div>
                    <div class="card-body d-flex flex-wrap gap-2">
                        <a href="/code/cipa-t3/usuario/cadastro" class="btn btn-primary">Novo usuário</a>
                        <a href="/code/cipa-t3/admin/eleicoes/criar" class="btn btn-outline-primary">Nova eleição</a>
                        <a href="/code/cipa-t3/admin/candidatos" class="btn btn-outline-secondary">Ver candidatos</a>
                        <a href="/code/cipa-t3/admin/gerar-codigos-voto" class="btn btn-outline-secondary">Gerar códigos</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex align-items-center justify-content-between">
                        <strong>Disponibilidade do sistema</strong>
                        <span class="badge <?php echo $siteConfig["site_disabled"] ? "bg-danger" : "bg-success"; ?>">
                            <?php echo $siteConfig["site_disabled"] ? "Desabilitado" : "Habilitado"; ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <form id="formSiteStatus" action="/code/cipa-t3/admin/site-status" method="POST">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="site_disabled" id="site_disabled"
                                       <?php echo $siteConfig["site_disabled"] ? "checked" : ""; ?>>
                                <label class="form-check-label" for="site_disabled">Desabilitar formulários do site</label>
                            </div>
                            <div class="mb-3">
                                <label for="disabled_message" class="form-label">Mensagem para o usuário</label>
                                <textarea class="form-control" name="disabled_message" id="disabled_message" rows="3"><?php echo htmlspecialchars($siteConfig["disabled_message"]); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Salvar configuração</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <footer class="text-center text-muted mt-5">
            Desenvolvido por Angelo &amp; William
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById("formSiteStatus").addEventListener("submit", function (event) {
            event.preventDefault();
            Swal.fire({
                icon: "warning",
                title: "Confirmar alteração",
                text: "Deseja atualizar o status do sistema?",
                showCancelButton: true,
                confirmButtonText: "Sim, atualizar",
                cancelButtonText: "Cancelar"
            }).then(function (result) {
                if (result.isConfirmed) {
                    event.target.submit();
                }
            });
        });
    </script>
</body>
</html>
