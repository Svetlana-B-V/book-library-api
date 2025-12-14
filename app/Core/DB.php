<?php

namespace App\Core;
use PDO;

class DB {
    private static ?PDO $db = null;

    public static function connect(): PDO {
        if (!self::$db) {
            self::$db = new PDO(
                "mysql:host=localhost;dbname=book_library;charset=utf8",
                "root",
                "",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]
            );
        }
        return self::$db;
    }
}
