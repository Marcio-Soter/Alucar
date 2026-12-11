<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro - Alucar</title>
</head>
<body>
    <h1>Novo Cadastro</h1>


    <?php if (!empty($erro)): ?>
        <p style="color: red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="POST" action="/usuarios/store">
        <label for="nome">Nome: 
        <input type="text" name="nome" required>
        </label>

        <label for="email">Email: 
        <input type="text" name="email" required>
        </label>

        <label for="senha">Senha: 
        <input type="password" name="senha" required>
        </label>
        <button type="submit">Cadastrar</button>
    </form>
    <p> <a href="/usuarios"></a> Voltar para a lista</p>
    
</body>
</html>