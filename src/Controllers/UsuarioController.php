<?php

namespace Marcio\Alucar\Controllers;
use Marcio\Alucar\Models\Repositories\UsuarioRepository;

class UsuarioController 
{
    public function index() 
    {
        // echo "Lista de usuarios....";
        $repo = new UsuarioRepository();
        $usuarios = $repo->todos();  
        
        var_dump(count($usuarios));
        require BASE_PATH . '/views/usuarios/index.php';

    }


    public function show($id)
    {
        echo "Detalhes do usuário $id...";
    } 
    public function store()
    {
        echo "Criando um novo usuário...";
    }
}