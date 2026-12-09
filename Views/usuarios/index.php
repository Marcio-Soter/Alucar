<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Usuários - Alucar</title>
</head>
<body>
    <h1>Usuários</h1>

    <?php if (empty($usuarios)): ?>
        <p>Nenhum usuário cadastrado.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Perfil</th>
            </tr>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                   
                    <td><?= htmlspecialchars($u->getNome()) ?></td>
                    <td><?= htmlspecialchars($u->getEmail()) ?></td>
                    <td><?= htmlspecialchars($u->getPerfil()) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>