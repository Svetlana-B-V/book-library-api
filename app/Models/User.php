<?php
namespace App\Models;
use App\Core\DB;
use PDO;

class User {
    public static function findByLogin(string $login) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->execute([$login]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create(string $login, string $hash): int {
        $db = DB::connect();
        $stmt = $db->prepare("INSERT INTO users (login, password_hash) VALUES (?, ?)");
        $stmt->execute([$login, $hash]);
        return (int)$db->lastInsertId();
    }

    public static function all(): array {
        return DB::connect()
            ->query("SELECT id, login FROM users")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}
