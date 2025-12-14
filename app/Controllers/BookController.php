<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Models\Book;
use App\Models\LibraryAccess;

class BookController {
    public function index() {
       $userId = Auth::userId();

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);
        $id = Book::create(Auth::userId(), $data['title'], $data['content'] ?? '');
        echo json_encode(['id' => $id]);
    }

    public function show($id) {
        $book = Book::find($id);
        if (!$book) {
            http_response_code(404);
            return;
        }

        if ($book['user_id'] !== Auth::userId() &&
            !LibraryAccess::allowed($book['user_id'], Auth::userId())
        ) {
            http_response_code(403);
            return;
        }

        echo json_encode($book);
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        Book::update($id, $data['title'], $data['content']);
        echo json_encode(['status' => 'updated']);
    }

    public function delete($id) {
        Book::delete($id);
        echo json_encode(['status' => 'deleted']);
    }

    public function restore($id) {
        Book::restore($id);
        echo json_encode(['status' => 'restored']);
    }
}