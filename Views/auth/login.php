<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Entrar - Alucar</title>
</head>
<body>
    <h1>Entrar</h1>

    <?php if (!empty($erro)): ?>
        <p style="color: red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="POST" action="/login">
        <p>
            <label>E-mail<br>
            <input type="email" name="email" required></label>
        </p>
        <p>
            <label>Senha<br>
            <input type="password" name="senha" required></label>
        </p>
        <button type="submit">Entrar</button>
    </form>

    <p><a href="/usuarios/create">Criar conta</a></p>
</body>
</html>