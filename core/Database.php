<?php

namespace Core;

use PDO;
use PDOException;

class Database
{
    private static $connection = null;

    public static function getConnection()
    {
        if (self::$connection === null) {

            $config = require __DIR__ . '/../config/database.php';

            try {

                self::$connection = new PDO(
                    "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset=utf8mb4",
                    $config['username'],
                    $config['password'],
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );

            } catch (PDOException $e) {

                die(
                    "Erro ao conectar com o banco de dados: "
                    . $e->getMessage()
                );
            }
        }

        return self::$connection;
    }
}