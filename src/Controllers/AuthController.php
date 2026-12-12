<?php

namespace Marcio\Alucar\Controllers;

use Marcio\Alucar\Models\Repositories\UsuarioRepository;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        // $erro = null;
        // require BASE_PATH . '/views/auth/login.php';
        $this->view('auth/login', ['titulo' => 'Entrar - Alucar', 'erro' => null]);
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $usuario = (new UsuarioRepository())->buscarPorEmail($email);

        if ($usuario === null || !password_verify($senha, $usuario->getSenha())) {
            // $erro = 'E-mail ou senha inválidos.';
            // require BASE_PATH . '/views/auth/login.php';
            $this->view('auth/login', ['título' => 'Entrar - Alucar',
                                'erro'=>'Email ou senha inválidos.'
                        ]);
                        return;
        }

        session_regenerate_id(true);
        // $_SESSION['usuario_id'] = $usuario->getId();
        $_SESSION['usuario_nome'] = $usuario->getNome();
        $_SESSION['usuario_perfil'] = $usuario->getPerfil();

        header('Location: /');
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: /login');
        exit;
    }
}