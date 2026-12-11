<?php


use Marcio\Alucar\RouterHandler\Router;
use Marcio\Alucar\Controllers\HomeController;
use Marcio\Alucar\Controllers\UsuarioController;
use Marcio\Alucar\Controllers\AuthController;

// $router->add('GET', '/', function () {
//     echo '
//            <h1>Alucar</h1>
//           <p>Página inicial.</p>
          
//           ';
// });




Router::get('/', HomeController::class, 'index');
Router::get('/Usuarios', UsuarioController::class, 'index');
Router::get('/usuarios/create', UsuarioController::class, 'create');
Router::post('/usuarios/store', UsuarioController::class, 'store');


Router::get('/login', AuthController::class, 'loginForm');
Router::post('/login', AuthController::class, 'login');
Router::post('/logout', AuthController::class, 'logout');



