<?php

require_once '../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\BookController;
use App\Controllers\ExternalController;

$uri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$method = $_SERVER['REQUEST_METHOD'];

header('Content-Type: application/json');

match ($uri[1] ?? '') {
    'login' => (new AuthController)->login(),
    'register' => (new AuthController)->register(),
    'books' => match ($method) {
        'GET' => (new BookController)->index(),
        'POST' => (new BookController)->create()
    },
    'book' => (new BookController)->show($uri[2]),
    'search' => (new ExternalController)->search(),
    default => http_response_code(404)
};
