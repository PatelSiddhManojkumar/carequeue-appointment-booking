<?php

namespace App\Core;

use PDO;

class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection === null) {
            $db = config('database.database');
            $host = config('database.host');
            $port = config('database.port');
            $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";

            self::$connection = new PDO($dsn, config('database.username'), config('database.password'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }

        return self::$connection;
    }
}
