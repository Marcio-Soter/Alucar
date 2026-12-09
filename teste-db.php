<?php

require __DIR__ . '/vendor/autoload.php';

use Marcio\Alucar\DatabaseHandler\DB;

$pdo = DB::conectar();
echo 'Conectado ao banco! Versão: ' . $pdo->query('SELECT VERSION()')->fetchColumn();