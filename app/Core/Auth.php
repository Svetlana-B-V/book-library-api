<?php
namespace App\Core;
class Auth
{
    public static function userId(): ?int
    {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            return null;
        }

        $token = str_replace('Bearer ', '', $headers['Authorization']);
        return JWTService::validate($token);
    }
}
