<?php
    if (isset($_SESSION["lista_usuario"])) {
        $usuarios = $_SESSION["lista_usuario"];
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Gerenciar Usuários</h1>
                <p class="text-muted mb-0">Cadastre, edite e gere códigos de voto.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="/code/cipa-t3/admin/dashboard" class="btn btn-outline-secondary">Voltar ao Dashboard</a>
                <a href="/code/cipa-t3/usuario/cadastro" class="btn btn-primary">Cadastrar Usuário</a>
            </div>
        </div>

        <?php if (isset($_SESSION["sucesso"])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION["sucesso"]; unset($_SESSION["sucesso"]); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION["erro"])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION["erro"]; unset($_SESSION["erro"]); ?>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title">Gerar Códigos de Voto em Lote</h5>
                <p class="text-muted">Para usuários ativos que ainda não possuem código válido.</p>
                <form action="/code/cipa-t3/admin/gerar-lote-codigos-voto" method="POST" class="row g-2 align-items-end js-confirm" data-titulo="Gerar códigos em lote?" data-texto="Deseja gerar códigos para todos os usuários sem código válido?">
                    <div class="col-auto">
                        <label for="horas_expiracao_lote" class="form-label">Expiração (horas)</label>
                        <input type="number" id="horas_expiracao_lote" name="horas_expiracao" value="24" min="1" max="168" class="form-control" style="width: 140px;">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-warning">Gerar Códigos em Lote</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if (empty($usuarios)): ?>
            <div class="alert alert-warning">Não há usuários cadastrados no sistema.</div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nome Completo</th>
                                    <th>Matrícula</th>
                                    <th>E-mail</th>
                                    <th>Contratação</th>
                                    <th>Status</th>
                                    <th>Código de Voto</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($usuarios as $usuario): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($usuario->getNomeUsuario() . " " . $usuario->getSobrenomeUsuario()); ?></td>
                                        <td><?php echo htmlspecialchars($usuario->getMatriculaUsuario()); ?></td>
                                        <td><?php echo htmlspecialchars($usuario->getEmailUsuario()); ?></td>
                                        <td><?php echo $usuario->getDataContratacaoUsuario() ? date("d/m/Y", strtotime($usuario->getDataContratacaoUsuario())) : "-"; ?></td>
                                        <td>
                                            <?php if ($usuario->getAtivoUsuario()): ?>
                                                <span class="badge text-bg-success">Ativo</span>
                                            <?php else: ?>
                                                <span class="badge text-bg-danger">Inativo</span>
                                            <?php endif; ?>
                                            <?php if ($usuario->getAdmUsuario()): ?>
                                                <span class="badge text-bg-primary">ADM</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            if ($usuario->getCodigoVotoUsuario()) {
                                                if ($usuario->getDataCodigoExpiracao() && strtotime($usuario->getDataCodigoExpiracao()) > time()) {
                                                    echo "<span class='badge text-bg-success'>Válido</span><br>";
                                                    echo "<strong class='d-block mt-1' style='font-family: monospace;'>" . htmlspecialchars($usuario->getCodigoVotoUsuario()) . "</strong>";
                                                    echo "<small class='text-muted'>Expira: " . date('d/m H:i', strtotime($usuario->getDataCodigoExpiracao())) . "</small>";
                                                } else {
                                                    echo "<span class='badge text-bg-danger'>Expirado</span><br>";
                                                    echo "<strong class='d-block mt-1' style='font-family: monospace;'>" . htmlspecialchars($usuario->getCodigoVotoUsuario()) . "</strong>";
                                                    echo "<small class='text-muted'>Expirou em: " . date('d/m H:i', strtotime($usuario->getDataCodigoExpiracao())) . "</small>";
                                                }
                                            } else {
                                                echo "<span class='badge text-bg-warning'>Sem código</span>";
                                            }
                                            ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <a href="/code/cipa-t3/usuario/edita?id_usuario=<?php echo $usuario->getIdUsuario();?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                            
                                            <form action="/code/cipa-t3/usuario/ativar-desativar" method="POST" class="d-inline js-confirm" data-titulo="Alterar status do usuário?" data-texto="Deseja confirmar esta alteração?">
                                                <input type="hidden" name="id_usuario" value="<?php echo $usuario->getIdUsuario(); ?>">
                                                <input type="hidden" name="ativo" value="<?php echo $usuario->getAtivoUsuario() ? 0 : 1; ?>">
                                                <button type="submit" class="btn btn-sm <?php echo $usuario->getAtivoUsuario() ? 'btn-outline-danger' : 'btn-outline-success'; ?>">
                                                    <?php echo $usuario->getAtivoUsuario() ? "Desativar" : "Ativar"; ?>
                                                </button>
                                            </form>
                                            
                                            <?php if ($_SESSION["usuario_logado"]->getAdmUsuario()): ?>
                                                <form action="/code/cipa-t3/usuario/definir-adm" method="POST" class="d-inline js-confirm" data-titulo="Alterar perfil ADM?" data-texto="Deseja confirmar esta alteração?">
                                                    <input type="hidden" name="id_usuario" value="<?php echo $usuario->getIdUsuario(); ?>">
                                                    <input type="hidden" name="adm" value="<?php echo $usuario->getAdmUsuario() ? 0 : 1; ?>">
                                                    <button type="submit" class="btn btn-sm <?php echo $usuario->getAdmUsuario() ? 'btn-outline-warning' : 'btn-outline-success'; ?>">
                                                        <?php echo $usuario->getAdmUsuario() ? "Remover ADM" : "Tornar ADM"; ?>
                                                    </button>
                                                </form>
                                                
                                                <?php if ($usuario->getAtivoUsuario() && (!$usuario->getCodigoVotoUsuario() || ($usuario->getDataCodigoExpiracao() && strtotime($usuario->getDataCodigoExpiracao()) <= time()))): ?>
                                                    <form action="/code/cipa-t3/admin/gerar-codigo-individual" method="POST" class="d-inline js-confirm" data-titulo="Gerar código?" data-texto="Deseja gerar um código de voto para este usuário?">
                                                        <input type="hidden" name="id_usuario" value="<?php echo $usuario->getIdUsuario(); ?>">
                                                        <input type="hidden" name="horas_expiracao" value="24">
                                                        <button type="submit" class="btn btn-sm btn-success" title="Gerar código de voto">
                                                            Gerar Código
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif;?>

        <?php if (isset($_SESSION["codigo_gerado_individual"])): ?>
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Código de Voto Gerado com Sucesso</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p><strong>Usuário:</strong> <?php echo htmlspecialchars($_SESSION["codigo_gerado_individual"]['usuario']); ?></p>
                            <p><strong>Matrícula:</strong> <?php echo htmlspecialchars($_SESSION["codigo_gerado_individual"]['matricula']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION["codigo_gerado_individual"]['email']); ?></p>
                        </div>
                        <div class="col-md-6 text-center">
                            <div class="bg-light p-3 rounded-3">
                                <div class="text-muted small mb-2">Código de voto</div>
                                <div class="fs-3 fw-bold" style="font-family: monospace;">
                                    <?php echo htmlspecialchars($_SESSION["codigo_gerado_individual"]['codigo']); ?>
                                </div>
                                <div class="text-muted small mt-2">
                                    Expira em: <?php echo date('d/m/Y H:i', strtotime($_SESSION["codigo_gerado_individual"]['expira'])); ?>
                                </div>
                            </div>
                            <div class="mt-3 d-flex gap-2 justify-content-center">
                                <button onclick="copiarCodigo()" class="btn btn-outline-primary">Copiar</button>
                                <button onclick="imprimirCodigo()" class="btn btn-outline-secondary">Imprimir</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function copiarCodigo() {
                    const codigo = '<?php echo htmlspecialchars($_SESSION["codigo_gerado_individual"]['codigo']); ?>';
                    const info = `CÓDIGO DE VOTO: ${codigo}\nUsuário: <?php echo htmlspecialchars($_SESSION["codigo_gerado_individual"]['usuario']); ?>\nMatrícula: <?php echo htmlspecialchars($_SESSION["codigo_gerado_individual"]['matricula']); ?>\nExpira em: <?php echo date('d/m/Y H:i', strtotime($_SESSION["codigo_gerado_individual"]['expira'])); ?>`;

                    navigator.clipboard.writeText(info).then(function() {
                        Swal.fire({ icon: "success", title: "Copiado!", text: "Código copiado para a área de transferência." });
                    }).catch(function() {
                        const textArea = document.createElement("textarea");
                        textArea.value = info;
                        document.body.appendChild(textArea);
                        textArea.focus();
                        textArea.select();
                        document.execCommand('copy');
                        document.body.removeChild(textArea);
                        Swal.fire({ icon: "success", title: "Copiado!", text: "Código copiado para a área de transferência." });
                    });
                }

                function imprimirCodigo() {
                    const janela = window.open('', '_blank');
                    janela.document.write(`
                        <html>
                        <head>
                            <title>Código de Voto</title>
                            <style>
                                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                                .codigo { font-size: 48px; font-weight: bold; font-family: 'Courier New', monospace; letter-spacing: 5px; margin: 30px 0; }
                                .info { background: #f5f5f5; padding: 20px; border-radius: 8px; margin: 20px 0; }
                                .expiracao { color: #666; font-size: 14px; }
                            </style>
                        </head>
                        <body>
                            <h1>Código de Voto</h1>
                            <div class="info">
                                <p><strong>Usuário:</strong> <?php echo htmlspecialchars($_SESSION["codigo_gerado_individual"]['usuario']); ?></p>
                                <p><strong>Matrícula:</strong> <?php echo htmlspecialchars($_SESSION["codigo_gerado_individual"]['matricula']); ?></p>
                            </div>
                            <div class="codigo"><?php echo htmlspecialchars($_SESSION["codigo_gerado_individual"]['codigo']); ?></div>
                            <div class="expiracao">
                                <p><strong>Expira em:</strong> <?php echo date('d/m/Y H:i', strtotime($_SESSION["codigo_gerado_individual"]['expira'])); ?></p>
                                <p>Este código é de uso único e pessoal.</p>
                            </div>
                            <script>window.onload = function() { window.print(); }</script>
                        </body>
                        </html>
                    `);
                    janela.document.close();
                }
            </script>

            <?php unset($_SESSION["codigo_gerado_individual"]); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION["codigos_gerados"]) && !empty($_SESSION["codigos_gerados"])): ?>
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Códigos Gerados em Lote</h5>
                    <div class="row g-2">
                        <?php foreach ($_SESSION["codigos_gerados"] as $codigo): ?>
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 bg-light">
                                    <strong><?php echo htmlspecialchars($codigo['usuario']); ?></strong><br>
                                    Código: <strong style="font-family: monospace;"><?php echo htmlspecialchars($codigo['codigo']); ?></strong><br>
                                    Expira em: <?php echo date('d/m/Y H:i', strtotime($codigo['expira'])); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php unset($_SESSION["codigos_gerados"]); ?>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll(".js-confirm").forEach(function (form) {
            form.addEventListener("submit", function (event) {
                event.preventDefault();
                Swal.fire({
                    icon: "warning",
                    title: form.dataset.titulo || "Confirmar ação?",
                    text: form.dataset.texto || "Deseja continuar?",
                    showCancelButton: true,
                    confirmButtonText: "Sim, continuar",
                    cancelButtonText: "Cancelar"
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</body>
</html>