<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Candidatura</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php
        $dados = $_SESSION["candidatura_confirmacao"];
        $usuario = $dados["usuario"];
        $candidato = $dados["candidato"];
        $eleicao = $dados["eleicao"];
        unset($_SESSION["candidatura_confirmacao"]);
    ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <strong>Confirmação de Candidatura</strong>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">
                            Sua candidatura foi registrada com sucesso. Aguarde a validação do administrador.
                        </p>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <h6 class="text-uppercase text-muted">Dados do Candidato</h6>
                                <ul class="list-unstyled mb-0">
                                    <li><strong>Nome:</strong> <?php echo $usuario["nome"] . " " . $usuario["sobrenome"]; ?></li>
                                    <li><strong>Matrícula:</strong> <?php echo $usuario["matricula"]; ?></li>
                                    <li><strong>E-mail:</strong> <?php echo $usuario["email"]; ?></li>
                                    <li><strong>Telefone:</strong> <?php echo $usuario["telefone"] ?: "-"; ?></li>
                                    <li><strong>CPF:</strong> <?php echo $usuario["cpf"] ?: "-"; ?></li>
                                    <li><strong>Nascimento:</strong> <?php echo $usuario["data_nascimento"] ? date("d/m/Y", strtotime($usuario["data_nascimento"])) : "-"; ?></li>
                                    <li><strong>Contratação:</strong> <?php echo $usuario["data_contratacao"] ? date("d/m/Y", strtotime($usuario["data_contratacao"])) : "-"; ?></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-uppercase text-muted">Detalhes da Candidatura</h6>
                                <ul class="list-unstyled mb-0">
                                    <li><strong>ID:</strong> <?php echo $candidato["id_candidato"]; ?></li>
                                    <li><strong>Número:</strong> <?php echo $candidato["numero_candidato"]; ?></li>
                                    <li><strong>Status:</strong> <?php echo $candidato["status_candidato"]; ?></li>
                                    <li><strong>Registrado em:</strong> <?php echo date("d/m/Y H:i", strtotime($candidato["data_registro_candidato"])); ?></li>
                                    <li><strong>Eleição:</strong> <?php echo $eleicao["titulo"]; ?></li>
                                    <li><strong>Período:</strong> <?php echo date("d/m/Y", strtotime($eleicao["data_inicio"])) . " a " . date("d/m/Y", strtotime($eleicao["data_fim"])); ?></li>
                                </ul>
                            </div>
                        </div>

                        <?php if (!empty($candidato["foto_candidato"])): ?>
                            <div class="mt-4">
                                <h6 class="text-uppercase text-muted">Foto</h6>
                                <img src="/code/cipa-t3/<?php echo $candidato["foto_candidato"]; ?>" alt="Foto do candidato" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end gap-2">
                        <a href="/code/cipa-t3/candidato/dashboard" class="btn btn-outline-secondary">Voltar ao painel</a>
                        <a href="/code/cipa-t3/eleitor/dashboard" class="btn btn-primary">Ir para eleições</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: "success",
            title: "Candidatura enviada!",
            text: "<?php echo $_SESSION["sucesso_candidatura"] ?? "Candidatura realizada com sucesso!"; ?>",
            confirmButtonText: "Ok"
        });
    </script>
    <?php unset($_SESSION["sucesso_candidatura"]); ?>
</body>
</html>
