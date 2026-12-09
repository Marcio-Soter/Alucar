<?php

// declare(strict_types=1);

define('BASE_PATH', __DIR__);

require BASE_PATH . '/vendor/autoload.php';

use Marcio\Alucar\RouterHandler\RouterHandler;

$router = new RouterHandler();
require BASE_PATH . '/routes.php';

$router->handle(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);




// include_once __DIR__ . '/vendor/autoload.php';

// use Marcio\Alucar\Controllers\UsuarioController;
// use Marcio\Alucar\Models\Entities\Usuario;

// $ROTA = $_SERVER['REQUEST_METHOD'] . "|" . $_SERVER['REQUEST_URI'];

// $userController = new UsuarioController();

// if ($ROTA == 'GET|/Usuarios'){
//     $userController->index() ;  
// } elseif ($ROTA == 'GET|/Usuarios') {
//     $userController->show($_GET['id']);    
// } else {
//     echo "Rota não encontrada: $ROTA";
// }
// // echo "<pre>";
// // var_dump($ROTA);

// echo "<pre>" ;
// $u = new Usuario('Marcio Vieira', 'teste@alucar.com', 'hash-de-exemplo', 'Gerente');
// echo $u->getNome() . ' - ' . $u->getEmail() . ' - ' . $u->getSenha(). ' - ' .$u->getPerfil();






