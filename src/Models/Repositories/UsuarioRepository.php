<?php

namespace Marcio\Alucar\Models\Repositories;

use Marcio\Alucar\DatabaseHandler\DB;
use Marcio\Alucar\Models\Entities\Usuario;

class UsuarioRepository
{
    /** @return Usuario[] */
    public function todos(): array
    {
        $pdo = DB::conectar();
        $linhas = $pdo->query('SELECT id, nome, email, senha, perfil FROM usuarios')->fetchAll();

        $usuarios = [];
        foreach ($linhas as $linha) {
            $usuarios[] = new Usuario(
                $linha['nome'],
                $linha['email'],
                $linha['senha'],
                $linha['perfil'],
            );
        }

        return $usuarios;
    }
}