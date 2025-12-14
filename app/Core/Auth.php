<?php
namespace App\Core;
class Auth {
    public static function generateToken(int $userId): string {
        return base64_encode($userId . '|' . time());
    }

    public static function userId(): ?int {
        $headers = getallheaders();
        if (!isset($headers['Authorization'])) return null;

        $token = str_replace('Bearer ', '', $headers['Authorization']);
        $data = base64_decode($token);
        if (!$data) return null;

        [$userId] = explode('|', $data);
        return (int)$userId;
    }
}
