<h1>Lista de Usuários</h1>

<?php if(empty($usuarios)):?>
    <p>Nenhum usuário cadastrado.</p>
<?php else: ?>

    <?php foreach ( $usuarios as $user ): ?>
        <p>
            <strong>Nome: </strong> <?= htmlspecialchars($user->getNome()) ?> 
            <strong>Email: </strong> <?= htmlspecialchars($user->getEmail()) ?>
            <strong>Perfil: </strong> <?= htmlspecialchars($user->getPerfil()) ?><br>
        </p>
    <?php  endforeach; ?>

<?php endif; ?>