<?php

// 



namespace Marcio\Alucar\DatabaseHandler;

use PDO;
use PDOException;

class DB
{
    private static ?PDO $conexao = null;

    public static function conectar(): PDO
    {
        if (self::$conexao === null) {
            require_once dirname(__DIR__, 2) . '/config.php';

            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME;

            try {
                self::$conexao = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                die('Erro ao conectar no banco: ' . $e->getMessage());
            }
        }

        return self::$conexao;
    }
}