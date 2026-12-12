<?php

namespace Marcio\Alucar\Controllers;

use PDOException;
use Marcio\Alucar\Models\Entities\Usuario;
use Marcio\Alucar\Models\Repositories\UsuarioRepository;

class UsuarioController extends Controller
{
    public function index() 
    {
        // echo "Lista de usuarios....";
        // $repo = new UsuarioRepository();
        // $usuarios = $repo->todos();  
        
        // var_dump(count($usuarios));
        // require BASE_PATH . '/views/usuarios/index.php';

        $usuarios = (new UsuarioRepository())->todos();
        $this->view('usuarios/index', ['tÍtulo' => 'Usuarios Alucar', 
                                     'usuarios'=> $usuarios,
                                     ]);
    }
    public function create()
    {
        // $erro = null;
        // require BASE_PATH . '/views/usuarios/create.php';
         $this->view('usuarios/create', [
            'titulo' => 'Criar conta - Alucar',
            'erro'   => null,
        ]);
    }

     public function store()
    {
        // var_dump($_POST);
        // echo "Criando um novo usuário...";
        // $nome = trim($_POST['nome']?? '');
        // $email = trim($_POST['email']?? '');
        // $senha = trim($_POST['senha']?? '');

        // if ($nome === '' || $email === '' || $senha === ''){
        //     $erro = "Preencha todos os campos";
        //     require BASE_PATH . 'views/usuarios/create.php';
        //     return;
        // }
        // $usuario = new Usuario($nome, $email, password_hash($senha, PASSWORD_ARGON2I), 'cliente');

        // try {
        //     (new UsuarioRepository())->salvar($usuario);
        //     } catch (\Exception $e) {
        //          $erro = 'Não foi possível cadastrar (o e-mail pode já estar em uso).';
        //         require BASE_PATH . '/views/usuarios/create.php';
        //         return;
        //     }
        //     header('Location: /usuarios');
        //     exit;

             $nome  = trim($_POST['nome'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $senha = $_POST['senha'] ?? '';

                if ($nome === '' || $email === '' || $senha === '') {
                    $this->view('usuarios/create', [
                        'titulo' => 'Criar conta - Alucar',
                        'erro'   => 'Preencha todos os campos.',
                    ]);
                    return;
                }

                $usuario = new Usuario($nome, $email, password_hash($senha, PASSWORD_DEFAULT), 'cliente');

                try {
                    (new UsuarioRepository())->salvar($usuario);
                } catch (PDOException $e) {
                    $this->view('usuarios/create', [
                        'titulo' => 'Criar conta - Alucar',
                        'erro'   => 'Não foi possível cadastrar (o e-mail pode já estar em uso).',
                    ]);
                    return;
                }

                header('Location: /login');
                exit;
            
    }
    

    public function show($id)
    {
        echo "Detalhes do usuário $id...";
    } 
   
}