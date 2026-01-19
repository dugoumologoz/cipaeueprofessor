<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionários sem Voto</title>
</head>
<body>
    <h1>Funcionários que não votaram</h1>
    
    <?php if (isset($_SESSION["eleicao_sem_voto"])): ?>
        <h2>Eleição: <?php echo $_SESSION["eleicao_sem_voto"]->getTituloEleicao(); ?></h2>
    <?php endif; ?>
    
    <a href="/code/cipa-t3/admin/dashboard">Voltar</a>
    
    <?php if (isset($_SESSION["funcionarios_sem_voto"])): ?>
        <?php if (empty($_SESSION["funcionarios_sem_voto"])): ?>
            <p>Todos os funcionários já votaram nesta eleição.</p>
        <?php else: ?>
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Matrícula</th>
                        <th>Email</th>
                        <th>CPF</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION["funcionarios_sem_voto"] as $funcionario): ?>
                        <tr>
                            <td><?php echo $funcionario->getNomeCompleto(); ?></td>
                            <td><?php echo $funcionario->getMatriculaUsuario(); ?></td>
                            <td><?php echo $funcionario->getEmailUsuario(); ?></td>
                            <td><?php echo $funcionario->getCpfUsuario(); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
