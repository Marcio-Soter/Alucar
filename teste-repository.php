<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/vendor/autoload.php';

use Marcio\Alucar\Models\Repositories\UsuarioRepository;

$repo = new UsuarioRepository();
$usuarios = $repo->todos();

echo 'Total de usuários: ' . count($usuarios) . '<br>';

foreach ($usuarios as $u) {
    echo $u->getNome() . ' - ' . $u->getEmail() . ' - ' . $u->getPerfil() . '<br>';
}