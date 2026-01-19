<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprovante de Voto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php $comprovante = $_SESSION["comprovante_voto"]; ?>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <strong>Comprovante de Voto</strong>
                    </div>
                    <div class="card-body">
                        <p><strong>Eleição:</strong> <?php echo $comprovante["eleicao"]->getTituloEleicao(); ?></p>
                        <p><strong>Eleitor:</strong> <?php echo $comprovante["eleitor"]->getNomeCompleto(); ?></p>
                        <p><strong>CPF:</strong> <?php echo $comprovante["eleitor"]->getCpfUsuario(); ?></p>
                        <p><strong>Data/Hora:</strong> <?php echo date("d/m/Y H:i:s", strtotime($comprovante["data_hora"])); ?></p>
                        <p><strong>Voto:</strong>
                            <?php
                            if ($comprovante["tipo_voto"] === "candidato" && $comprovante["candidato"]) {
                                echo "Candidato " . $comprovante["candidato"]->getNumero_candidato();
                            } elseif ($comprovante["tipo_voto"] === "branco") {
                                echo "Voto Branco";
                            } elseif ($comprovante["tipo_voto"] === "nulo") {
                                echo "Voto Nulo";
                            }
                            ?>
                        </p>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between">
                        <a href="/code/cipa-t3/eleitor/dashboard" class="btn btn-outline-secondary">Voltar ao Dashboard</a>
                        <button class="btn btn-primary" onclick="window.print()">Imprimir</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php unset($_SESSION["comprovante_voto"]); ?>
</body>
</html>
