<?php
namespace App\Core;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTService
{
    private static string $secret = 'SUPER_SECRET_KEY_123';
    private static string $algo = 'HS256';
    private static int $ttl = 3600; // 1 час

    public static function generate(int $userId): string
    {
        $payload = [
            'uid' => $userId,
            'iat' => time(),
            'exp' => time() + self::$ttl
        ];

        return JWT::encode($payload, self::$secret, self::$algo);
    }

    public static function validate(string $token): ?int
    {
        try {
            $decoded = JWT::decode($token, new Key(self::$secret, self::$algo));
            return $decoded->uid ?? null;
        } catch (\Exception) {
            return null;
        }
    }
}
