<?php

namespace App\Models;

use App\Core\DB;

class LibraryAccess {
    public static function grant(int $owner, int $viewer) {
        DB::connect()->prepare(
            "INSERT IGNORE INTO library_access (owner_id, viewer_id) VALUES (?, ?)"
        )->execute([$owner, $viewer]);
    }

    public static function allowed(int $owner, int $viewer): bool {
        $stmt = DB::connect()->prepare(
            "SELECT 1 FROM library_access WHERE owner_id=? AND viewer_id=?"
        );
        $stmt->execute([$owner, $viewer]);
        return (bool)$stmt->fetch();
    }
}