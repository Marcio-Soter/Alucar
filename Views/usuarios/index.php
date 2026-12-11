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
      
            <?php foreach ($usuarios as $u): ?><br>
                    
                    <label><strong>Nome: </strong><?= htmlspecialchars($u->getNome())?>
                    <label for="email"><strong>E-mail: </strong></label><?= htmlspecialchars($u->getEmail()) ?>
                    <label for="tipo"><strong>Tipo: </strong></label><?= htmlspecialchars($u->getPerfil()) ?>
                
            <?php endforeach; ?>
        
    <?php endif; ?>
</body>
</html>