<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votar - <?php echo $_SESSION["eleicao_votacao"]->getTituloEleicao(); ?></title>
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
                    <h1 class="h4 mb-1"><?php echo $_SESSION["eleicao_votacao"]->getTituloEleicao(); ?></h1>
                    <div class="small"><?php echo $_SESSION["eleicao_votacao"]->getDescricaoEleicao(); ?></div>
                </div>
            </div>
            <a href="/code/cipa-t3/eleitor/dashboard" class="btn btn-light btn-sm">Voltar</a>
        </div>

        <?php if ($siteConfig["site_disabled"]): ?>
            <div class="alert alert-warning mt-3">
                <strong>Sistema desabilitado:</strong> <?php echo htmlspecialchars($siteConfig["disabled_message"]); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION["erro"])): ?>
            <div class="alert alert-danger mt-3">
                <?php echo $_SESSION["erro"]; unset($_SESSION["erro"]); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION["candidatos_eleicao"]) && !empty($_SESSION["candidatos_eleicao"])): ?>
            <div class="row g-3 mt-2">
                <?php foreach ($_SESSION["candidatos_eleicao"] as $candidato): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <?php if ($candidato->getFoto_candidato()): ?>
                                    <img src="/code/cipa-t3/<?php echo htmlspecialchars($candidato->getFoto_candidato()); ?>" 
                                         alt="<?php echo htmlspecialchars($candidato->nome_completo ?? ''); ?>" 
                                         class="rounded-circle mb-3" style="width: 96px; height: 96px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3" style="width: 96px; height: 96px;">
                                        <span class="text-muted">Sem foto</span>
                                    </div>
                                <?php endif; ?>
                                <h5 class="mb-1"><?php echo htmlspecialchars($candidato->nome_completo ?? ''); ?></h5>
                                <div class="text-primary fw-semibold mb-3">Nº <?php echo htmlspecialchars($candidato->getNumero_candidato()); ?></div>
                                <button type="button" class="btn btn-primary w-100 btn-votar"
                                        data-id="<?php echo $candidato->getId_candidato(); ?>"
                                        data-nome="<?php echo htmlspecialchars($candidato->nome_completo ?? ''); ?>"
                                        data-numero="<?php echo htmlspecialchars($candidato->getNumero_candidato()); ?>"
                                        data-foto="<?php echo htmlspecialchars($candidato->getFoto_candidato() ?? ''); ?>"
                                        <?php echo $siteConfig["site_disabled"] ? "disabled" : ""; ?>>
                                    Votar
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning mt-3">Não há candidatos aprovados nesta eleição.</div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body text-center">
                <h5 class="card-title">Outras opções</h5>
                <div class="d-flex flex-wrap gap-2 justify-content-center mt-3">
                    <?php if ($_SESSION["eleicao_votacao"]->getPermiteVotoBranco()): ?>
                        <button type="button" class="btn btn-outline-primary" id="btnVotoBranco" <?php echo $siteConfig["site_disabled"] ? "disabled" : ""; ?>>Voto Branco</button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-outline-danger" id="btnVotoNulo" <?php echo $siteConfig["site_disabled"] ? "disabled" : ""; ?>>Voto Nulo</button>
                </div>
            </div>
        </div>

        <form id="formVoto" method="POST" action="/code/cipa-t3/voto/votar">
            <input type="hidden" name="eleicao_fk" value="<?php echo $_SESSION["eleicao_votacao"]->getIdEleicao(); ?>">
            <input type="hidden" name="tipo_voto" id="tipo_voto_input">
            <input type="hidden" name="candidato_fk" id="candidato_fk_input">
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const siteDisabled = <?php echo $siteConfig["site_disabled"] ? "true" : "false"; ?>;

        function bloquearSeDesabilitado() {
            if (siteDisabled) {
                Swal.fire({
                    icon: "warning",
                    title: "Sistema desabilitado",
                    text: "<?php echo htmlspecialchars($siteConfig["disabled_message"]); ?>"
                });
                return true;
            }
            return false;
        }

        function confirmarVoto({ tipo, candidatoId, nome, numero, foto }) {
            if (bloquearSeDesabilitado()) return;

            let html = "";
            if (tipo === "candidato") {
                const fotoHtml = foto ? `<img src="/code/cipa-t3/${foto}" alt="${nome}" style="width:64px;height:64px;border-radius:50%;object-fit:cover;">` 
                                      : `<div style="width:64px;height:64px;border-radius:50%;background:#eee;display:flex;align-items:center;justify-content:center;">Sem foto</div>`;
                html = `
                    <div class="d-flex align-items-center justify-content-center gap-3">
                        ${fotoHtml}
                        <div class="text-start">
                            <div class="fw-semibold">${nome}</div>
                            <div class="text-muted">Nº ${numero}</div>
                        </div>
                    </div>
                    <p class="text-muted mt-3 mb-0">Após confirmar, seu código de voto será invalidado.</p>
                `;
            } else if (tipo === "branco") {
                html = `<div class="fw-semibold text-primary">Voto Branco</div>`;
            } else {
                html = `<div class="fw-semibold text-danger">Voto Nulo</div>`;
            }

            Swal.fire({
                icon: "question",
                title: "Confirmar voto?",
                html: html,
                showCancelButton: true,
                confirmButtonText: "Confirmar",
                cancelButtonText: "Cancelar"
            }).then(function (result) {
                if (result.isConfirmed) {
                    document.getElementById("tipo_voto_input").value = tipo;
                    document.getElementById("candidato_fk_input").value = candidatoId || "";
                    document.getElementById("formVoto").submit();
                }
            });
        }

        document.querySelectorAll(".btn-votar").forEach(function (btn) {
            btn.addEventListener("click", function () {
                confirmarVoto({
                    tipo: "candidato",
                    candidatoId: btn.dataset.id,
                    nome: btn.dataset.nome,
                    numero: btn.dataset.numero,
                    foto: btn.dataset.foto
                });
            });
        });

        const btnBranco = document.getElementById("btnVotoBranco");
        if (btnBranco) {
            btnBranco.addEventListener("click", function () {
                confirmarVoto({ tipo: "branco" });
            });
        }
        document.getElementById("btnVotoNulo").addEventListener("click", function () {
            confirmarVoto({ tipo: "nulo" });
        });
    </script>
</body>
</html>
