<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados - <?php echo $_SESSION["eleicao_grafico"]->getTituloEleicao(); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Resultados da Eleição</h1>
                <p class="text-muted mb-0"><?php echo $_SESSION["eleicao_grafico"]->getTituloEleicao(); ?></p>
            </div>
            <a href="/code/cipa-t3/eleitor/dashboard" class="btn btn-outline-secondary">Voltar</a>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <canvas id="graficoVotos" height="120"></canvas>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Detalhamento</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Candidato</th>
                                <th>Número</th>
                                <th>Votos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION["candidatos_grafico"] as $candidato): ?>
                                <tr>
                                    <td><?php echo $candidato->nome_completo ?? ""; ?></td>
                                    <td><?php echo $candidato->getNumero_candidato(); ?></td>
                                    <td><?php echo $candidato->quantidade_votos ?? 0; ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($_SESSION["branco_nulo_grafico"]): ?>
                                <tr>
                                    <td>Votos Brancos</td>
                                    <td>-</td>
                                    <td><?php echo $_SESSION["branco_nulo_grafico"]->getQuantidade_branco(); ?></td>
                                </tr>
                                <tr>
                                    <td>Votos Nulos</td>
                                    <td>-</td>
                                    <td><?php echo $_SESSION["branco_nulo_grafico"]->getQuantidade_nulo(); ?></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('graficoVotos').getContext('2d');
        const candidatos = <?php echo json_encode(array_map(function($c) {
            return [
                'nome' => $c->nome_completo ?? 'Candidato ' . $c->getNumero_candidato(),
                'votos' => $c->quantidade_votos ?? 0
            ];
        }, $_SESSION["candidatos_grafico"])); ?>;
        
        const brancoNulo = <?php echo json_encode([
            'branco' => $_SESSION["branco_nulo_grafico"] ? $_SESSION["branco_nulo_grafico"]->getQuantidade_branco() : 0,
            'nulo' => $_SESSION["branco_nulo_grafico"] ? $_SESSION["branco_nulo_grafico"]->getQuantidade_nulo() : 0
        ]); ?>;

        const labels = candidatos.map(c => c.nome).concat(['Votos Brancos', 'Votos Nulos']);
        const dados = candidatos.map(c => c.votos).concat([brancoNulo.branco, brancoNulo.nulo]);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Votos',
                    data: dados,
                    backgroundColor: 'rgba(13, 110, 253, 0.5)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
