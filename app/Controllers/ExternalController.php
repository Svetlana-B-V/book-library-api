<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Models\Book;

class ExternalController {
    public function search() {
        $q = $_GET['q'];
        $json = file_get_contents("https://www.googleapis.com/books/v1/volumes?q=$q");
        echo $json;
    }

    public function save() {
        $data = json_decode(file_get_contents("php://input"), true);
        Book::create(Auth::userId(), $data['title'], $data['content']);
        echo json_encode(['status' => 'saved']);
    }
}