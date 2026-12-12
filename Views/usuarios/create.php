
    <h1>Novo Cadastro</h1>


    <?php if (!empty($erro)): ?>
        <p style="color: red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="POST" action="/usuarios/store">
        <label for="nome">Nome: 
        <input type="text" name="nome" required>
        </label>

        <label for="email">Email: 
        <input type="email" name="email" required>
        </label>

        <label for="senha">Senha: 
        <input type="password" name="senha" required>
        </label>
        <button type="submit">Cadastrar</button>
    </form>
    <p> <a href="/usuarios"> Voltar para a lista</a></p>
    