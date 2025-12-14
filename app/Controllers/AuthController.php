<?php
namespace App\Controllers;
use App\Models\User;
use App\Core\JWTService;

class AuthController {
    public function login() {
        $data = json_decode(file_get_contents("php://input"), true);
        $user = User::findByLogin($data['login']);

        if (!$user || !password_verify($data['password'], $user['password_hash'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
            return;
        }

        echo json_encode([
            'token' => JWTService::generate($user['id'])
        ]);
    }

    public function register() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (User::findByLogin($data['login'])) {
            http_response_code(409);
            echo json_encode(['error' => 'Login exists']);
            return;
        }

        $id = User::create(
            $data['login'],
            password_hash($data['password'], PASSWORD_DEFAULT)
        );

        echo json_encode([
            'token' => JWTService::generate($id)
        ]);

    }
}
