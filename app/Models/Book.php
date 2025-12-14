<?php

namespace App\Models;

use App\Core\DB;
use PDO;

class Book {
    public static function byUser(int $userId): array {
        $stmt = DB::connect()->prepare(
            "SELECT id, title FROM books WHERE user_id = ? AND deleted_at IS NULL"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create(int $userId, string $title, string $content): int {
        $stmt = DB::connect()->prepare(
            "INSERT INTO books (user_id, title, content) VALUES (?, ?, ?)"
        );
        $stmt->execute([$userId, $title, $content]);
        return (int)DB::connect()->lastInsertId();
    }

    public static function find(int $id) {
        $stmt = DB::connect()->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update(int $id, string $title, string $content) {
        DB::connect()->prepare(
            "UPDATE books SET title=?, content=? WHERE id=?"
        )->execute([$title, $content, $id]);
    }

    public static function delete(int $id) {
        DB::connect()->prepare(
            "UPDATE books SET deleted_at = NOW() WHERE id=?"
        )->execute([$id]);
    }

    public static function restore(int $id) {
        DB::connect()->prepare(
            "UPDATE books SET deleted_at = NULL WHERE id=?"
        )->execute([$id]);
    }
}
