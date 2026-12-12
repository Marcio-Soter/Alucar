<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo ?? 'Alucar - Aluguel de Carros') ?></title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; color: #222; }
        body.home { background: #0b1f3a; color: #fff; }
        body.home main a { color: #f28c28; }

        .topo {
            background: #0b1f3a;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 8px 24px;
            border-bottom: 3px solid #f28c28;
        }
        .marca img { height: 284px; display: block; }
        .menu { display: flex; flex-wrap: wrap; gap: 18px; }
        .menu a, .conta a { color: #fff; text-decoration: none; }
        .menu a:hover, .conta a:hover { color: #f28c28; }
        .conta { display: flex; align-items: center; gap: 12px; color: #fff; }
        .conta button {
            background: #f28c28; color: #fff; border: 0;
            padding: 6px 12px; border-radius: 4px; cursor: pointer;
        }
        main { max-width: 960px; margin: 24px auto; padding: 0 16px; }
    </style>
</head>
<body class="<?= htmlspecialchars($bodyClass ?? '') ?>">>
    <header class="topo">
        <a href="/" class="marca">
            <img src="/assets/img/alucar-logo.png" alt="Alucar - Aluguel de Carros">
        </a>

        <nav class="menu">
            <a href="/">Início</a>
            <a href="/automoveis">Carros</a>
            <a href="/categorias">Categorias</a>
            <a href="/como-alugar">Como alugar</a>
            <a href="/contato">Contato</a>
            <?php if (($_SESSION['usuario_perfil'] ?? '') === 'admin'): ?>
                <a href="/usuarios">Usuários</a>
            <?php endif; ?>
        </nav>

        <div class="conta">
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <span>Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?>!</span>
                <form method="POST" action="/logout" style="margin:0">
                    <button type="submit">Sair</button>
                </form>
            <?php else: ?>
                <a href="/login">Entrar</a>
                <a href="/usuarios/create">Criar conta</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <?= $content ?>
    </main>
    <?php require BASE_PATH . '/Views/layouts/footer.php'; ?>
</>
</html>