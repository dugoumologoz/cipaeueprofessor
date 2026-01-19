<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Eleição</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Criar Nova Eleição</h1>
                <p class="text-muted mb-0">Cadastre os dados da eleição.</p>
            </div>
            <a href="/code/cipa-t3/admin/eleicoes" class="btn btn-outline-secondary">Voltar</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="/code/cipa-t3/admin/eleicoes/criar" method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label for="titulo_eleicao" class="form-label">Título</label>
                        <input type="text" id="titulo_eleicao" name="titulo_eleicao" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="status_eleicao" class="form-label">Status</label>
                        <select id="status_eleicao" name="status_eleicao" class="form-select">
                            <option value="Inscrição">Inscrição</option>
                            <option value="Validação">Validação</option>
                            <option value="Votação">Votação</option>
                            <option value="Finalizada">Finalizada</option>
                            <option value="Cancelada">Cancelada</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="descricao_eleicao" class="form-label">Descrição</label>
                        <textarea id="descricao_eleicao" name="descricao_eleicao" rows="4" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="data_inicio_eleicao" class="form-label">Data de Início</label>
                        <input type="datetime-local" id="data_inicio_eleicao" name="data_inicio_eleicao" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="data_fim_eleicao" class="form-label">Data de Fim</label>
                        <input type="datetime-local" id="data_fim_eleicao" name="data_fim_eleicao" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="data_comunicacao_sindicato" class="form-label">Data de Comunicação ao Sindicato</label>
                        <input type="date" id="data_comunicacao_sindicato" name="data_comunicacao_sindicato" class="form-control">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" name="ativo_eleicao" value="1" class="form-check-input" checked id="ativo_eleicao">
                            <label class="form-check-label" for="ativo_eleicao">Eleição ativa</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="permite_voto_branco" value="1" class="form-check-input" id="permite_voto_branco">
                            <label class="form-check-label" for="permite_voto_branco">Permite voto branco</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Criar Eleição</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
