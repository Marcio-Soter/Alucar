<?php

use Marcio\Alucar\Controllers\UsuarioController;

$router->add('GET', '/', function () {
    echo '
           <h1>Alucar</h1>
          <p>Página inicial.</p>
          
          ';
});


$router->add('GET', '/Usuarios', function () {
    (new UsuarioController())->index();
});