<?php

namespace Marcio\Alucar\Models\Entities;

class Usuario{

    private string $nome;
    private string $email;
    private string $senha;
    private string $perfil;

    public function __construct( string $nome, string $email, string $senha, string $perfil){

        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
        $this->perfil = $perfil;

        // throw new \Exception('Not implemented');
    }

    public function getNome(){
        return $this->nome;
    }
    
    public function getEmail(){
        return $this->email;
    }

    public function getSenha(){
        return $this->senha;
    }
    public function getPerfil(){
        return $this->perfil;
    }
}