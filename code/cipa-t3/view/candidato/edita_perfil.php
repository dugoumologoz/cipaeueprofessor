<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>
</head>
<body>
    <h1>Editar Perfil</h1>
    
    <?php if (isset($_SESSION["candidato_editar"])): ?>
        <?php $candidato = $_SESSION["candidato_editar"]; ?>
        
        <form action="/code/cipa-t3/candidato/editar-perfil" method="POST" enctype="multipart/form-data">
            <label for="foto_candidato">Foto:</label><br>
            <?php if ($candidato->getFoto_candidato()): ?>
                <img src="/code/cipa-t3/<?php echo $candidato->getFoto_candidato(); ?>" 
                     alt="Foto atual" style="max-width: 200px;"><br>
            <?php endif; ?>
            <input type="file" id="foto_candidato" name="foto_candidato" accept="image/*"><br><br>

            <label for="senha_usuario">Nova Senha (deixe em branco para não alterar):</label><br>
            <input type="password" id="senha_usuario" name="senha_usuario"><br><br>

            <button type="submit">Atualizar Perfil</button>
        </form>
    <?php endif; ?>
    
    <a href="/code/cipa-t3/candidato/dashboard">Voltar</a>
</body>
</html>
