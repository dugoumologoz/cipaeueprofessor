<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerar Códigos de Voto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #333;
        }
        .alert {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }
        .btn:hover {
            opacity: 0.9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .codigo-display {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin: 10px 0;
            font-family: monospace;
            font-size: 14px;
        }
        .codigo-item {
            margin: 10px 0;
            padding: 10px;
            background-color: white;
            border-left: 4px solid #007bff;
        }
        .voltar {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="voltar">
            <a href="/code/cipa-t3/admin/dashboard" class="btn btn-primary">← Voltar ao Dashboard</a>
        </div>

        <h1>Gerenciar Códigos de Voto</h1>

        <?php if (isset($_SESSION["sucesso"])): ?>
            <div class="alert alert-success">
                <?php 
                echo $_SESSION["sucesso"]; 
                unset($_SESSION["sucesso"]);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION["erro"])): ?>
            <div class="alert alert-error">
                <?php 
                echo $_SESSION["erro"]; 
                unset($_SESSION["erro"]);
                ?>
            </div>
        <?php endif; ?>

        <!-- Formulário para gerar código individual -->
        <div class="form-section">
            <h2>Gerar Código Individual</h2>
            <form method="POST" action="/code/cipa-t3/admin/gerar-codigos-voto">
                <div class="form-group">
                    <label for="id_usuario">Selecionar Usuário:</label>
                    <select name="id_usuario" id="id_usuario" required>
                        <option value="">-- Selecione um usuário --</option>
                        <?php if (isset($_SESSION["usuarios_sem_codigo"])): ?>
                            <?php foreach ($_SESSION["usuarios_sem_codigo"] as $usuario): ?>
                                <option value="<?php echo $usuario->getIdUsuario(); ?>">
                                    <?php echo htmlspecialchars($usuario->getNomeCompleto()); ?> 
                                    (<?php echo htmlspecialchars($usuario->getMatriculaUsuario()); ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="horas_expiracao">Tempo de Expiração (horas):</label>
                    <input type="number" name="horas_expiracao" id="horas_expiracao" value="24" min="1" max="168" required>
                </div>
                
                <button type="submit" class="btn btn-success">Gerar Código</button>
            </form>
        </div>

        <!-- Formulário para gerar códigos em lote -->
        <div class="form-section">
            <h2>Gerar Códigos em Lote</h2>
            <p>Gerar códigos para todos os usuários ativos que ainda não possuem código válido.</p>
            
            <form method="POST" action="/code/cipa-t3/admin/gerar-lote-codigos-voto">
                <div class="form-group">
                    <label for="horas_expiracao_lote">Tempo de Expiração (horas):</label>
                    <input type="number" name="horas_expiracao" id="horas_expiracao_lote" value="24" min="1" max="168" required>
                </div>
                
                <button type="submit" class="btn btn-warning" onclick="return confirm('Tem certeza que deseja gerar códigos para todos os usuários sem código?')">
                    Gerar Códigos em Lote
                </button>
            </form>
        </div>

        <!-- Lista de usuários sem código -->
        <div class="usuarios-section">
            <h2>Usuários Sem Código de Voto</h2>
            
            <?php if (isset($_SESSION["usuarios_sem_codigo"])): ?>
                <?php if (empty($_SESSION["usuarios_sem_codigo"])): ?>
                    <p>Todos os usuários ativos já possuem códigos de voto válidos.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Matrícula</th>
                                <th>Email</th>
                                <th>CPF</th>
                                <th>Status do Código</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION["usuarios_sem_codigo"] as $usuario): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($usuario->getNomeCompleto()); ?></td>
                                    <td><?php echo htmlspecialchars($usuario->getMatriculaUsuario()); ?></td>
                                    <td><?php echo htmlspecialchars($usuario->getEmailUsuario()); ?></td>
                                    <td><?php echo htmlspecialchars($usuario->getCpfUsuario()); ?></td>
                                    <td>
                                        <?php 
                                        if ($usuario->getCodigoVotoUsuario()) {
                                            if ($usuario->getDataCodigoExpiracao() && strtotime($usuario->getDataCodigoExpiracao()) > time()) {
                                                echo "<span style='color: green;'>Válido até " . date('d/m/Y H:i', strtotime($usuario->getDataCodigoExpiracao())) . "</span>";
                                            } else {
                                                echo "<span style='color: red;'>Expirado</span>";
                                            }
                                        } else {
                                            echo "<span style='color: orange;'>Sem código</span>";
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Códigos gerados recentemente -->
        <?php if (isset($_SESSION["codigos_gerados"]) && !empty($_SESSION["codigos_gerados"])): ?>
            <div class="codigos-gerados">
                <h2>Códigos Gerados Recentemente</h2>
                <div class="codigo-display">
                    <?php foreach ($_SESSION["codigos_gerados"] as $codigo): ?>
                        <div class="codigo-item">
                            <strong><?php echo htmlspecialchars($codigo['usuario']); ?></strong><br>
                            Código: <strong><?php echo htmlspecialchars($codigo['codigo']); ?></strong><br>
                            Expira em: <?php echo date('d/m/Y H:i', strtotime($codigo['expira'])); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php unset($_SESSION["codigos_gerados"]); ?>
            </div>
        <?php endif; ?>

        <!-- Erros na geração -->
        <?php if (isset($_SESSION["erros_geracao"]) && !empty($_SESSION["erros_geracao"])): ?>
            <div class="erros-geracao">
                <h2>Erros na Geração</h2>
                <div class="alert alert-error">
                    <?php foreach ($_SESSION["erros_geracao"] as $erro): ?>
                        <p><?php echo htmlspecialchars($erro); ?></p>
                    <?php endforeach; ?>
                </div>
                <?php unset($_SESSION["erros_geracao"]); ?>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>
