<?php

namespace Marcio\Alucar\Controllers;

use Marcio\Alucar\Models\Entities\Usuario;
use Marcio\Alucar\Models\Repositories\UsuarioRepository;

class UsuarioController 
{
    public function index() 
    {
        // echo "Lista de usuarios....";
        $repo = new UsuarioRepository();
        $usuarios = $repo->todos();  
        
        // var_dump(count($usuarios));
        require BASE_PATH . '/views/usuarios/index.php';
    }
    public function create()
    {
        $erro = null;
        require BASE_PATH . '/views/usuarios/create.php';
    }

     public function store()
    {
        // var_dump($_POST);
        // echo "Criando um novo usuário...";
        $nome = trim($_POST['nome']?? '');
        $email = trim($_POST['email']?? '');
        $senha = trim($_POST['senha']?? '');

        if ($nome === '' || $email === '' || $senha === ''){
            $erro = "Preencha todos os campos";
            require BASE_PATH . 'views/usuarios/create.php';
            return;
        }
        $usuario = new Usuario($nome, $email, password_hash($senha, PASSWORD_ARGON2I), 'cliente');

        try {
            (new UsuarioRepository())->salvar($usuario);
            } catch (\Exception $e) {
                 $erro = 'Não foi possível cadastrar (o e-mail pode já estar em uso).';
                require BASE_PATH . '/views/usuarios/create.php';
                return;
            }
            header('Location: /usuarios');
            exit;
        }
    

    public function show($id)
    {
        echo "Detalhes do usuário $id...";
    } 
   
}