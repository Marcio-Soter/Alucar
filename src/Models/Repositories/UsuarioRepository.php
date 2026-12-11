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
    public function salvar(Usuario $usuario): void
    {
        $pdo = DB::conectar();

        $stmt = $pdo->prepare(
            'INSERT INTO usuarios (nome, email, senha, perfil) VALUES (:nome, :email, :senha, :perfil)'
        );

        $stmt->execute([
            ':nome'   => $usuario->getNome(),
            ':email'  => $usuario->getEmail(),
            ':senha'  => $usuario->getSenha(),
            ':perfil' => $usuario->getPerfil(),
        ]);
    }
    public function buscarPorEmail($email)
    {
        $stmt = DB::conectar()->prepare(
            'SELECT id, nome, email, perfil FROM usuarios WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $linha = $stmt->fetch();

            if(!$linha){
                return null;
            }

            return new Usuario(
                $linha['nome'],
                $linha['email'],
                $linha['nome'],
                $linha['perfil'],
                (int)$linha['id'],

            );

    }
}