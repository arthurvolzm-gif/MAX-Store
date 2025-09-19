<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Criar Conta</title>
    <link rel="stylesheet" href="login.css"> <!-- mesmo estilo do login -->
</head>
<body>
<div class="container">
    <h1>Criar Conta</h1>
    <form method="post" action="register_logic.php">
        <input type="text" name="usuario" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Cadastrar</button>
    </form>
    <a href="login.php">Já tem conta? Faça login</a>
</div>
</body>
</html>