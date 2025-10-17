<?php
require_once "Controllers.php";
require_once "models/Category.php";
require_once "models/Book.php";

class BookController extends Controllers
{
    static function index()
    {
        session_start();
        $dataLogin = $_SESSION["is_login"] ?? false;

        $bookModel = new Book();
        $books = $bookModel->getData();

        $categoryModel = new Category();
        $categories = $categoryModel->getData();

        $allData = [
            'book' => $books,
            'categoty' => $categories
        ];

        return self::view("views/book.php", $allData, $dataLogin);
    }

    static function create()
    {
        session_start();
        $data = new Category();
        return self::view("views/admin/create_book.php", $data->getData());
    }

    static function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: /book");
            exit;
        }

        session_start();
        $bookModel = new Book();
        $book = $bookModel->getById($id);

        $categoryModel = new Category();
        $categories = $categoryModel->getData();

        $data = [
            'book' => $book,
            'category' => $categories
        ];

        return self::view("Views/admin/update_book.php", $data);
    }

    static function update($id)
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $category_id = $_POST["category_id"] ?? null;
            $title = $_POST["title"] ?? null;
            $author = $_POST["author"] ?? null;
            $year = $_POST["year"] ?? null;
            $qty = $_POST["qty"] ?? null;

            if ($category_id && $title && $author && $year && $qty) {
                $book = new Book();
                $result = $book->update($id, $category_id, $title, $author, $year, $qty);

                if ($result) {
                    session_start();
                    $_SESSION["SUCCESS"] = "The book has been successfully updated";
                    header("Location: /book");
                    exit;
                } else {
                    session_start();
                    $_SESSION["ERROR"] = "Book failed to update";
                    header("Location: /edit-book?id=$id");
                    exit;
                }
            } else {
                session_start();
                $_SESSION["ERROR"] = "Semua field wajib diisi!";
                header("Location: /edit-book?id=$id");
                exit;
            }
        }
    }

    static function delete()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: /book");
            exit;
        }

        $book = new Book();
        $result = $book->delete($id);

        session_start();
        if ($result) {
            $_SESSION["SUCCESS"] = "Book has removed";
        } else {
            $_SESSION["ERROR"] = "Failed to removed book";
        }

        header("Location: /book");
        exit;
    }

    static function store(){
        if($_SERVER["REQUEST_METHOD"] === "POST") {
            $title = $_POST["title"] ?? null;
            $author = $_POST["author"] ?? null;
            $year = $_POST["year"] ?? null;
            $qty = $_POST["qty"] ?? null;
            $categoty_id = $_POST["categoty_id"] ?? null;

            if ($categoty_id && $title && $author && $year && $qty) {
                $book = new Book();
                $result = $book->addBook($categoty_id, $title, $author, $year, $qty);

                if ($result) {
                    session_start();
                    $_SESSION["SUCCESS"] = "Book added successfully";
                    header("Location: /book");
                    exit;
                } else {
                    session_start();
                    $_SESSION["ERROR"] = "Failed to save book data.";
                    header("Location: /create-book");
                    exit;
                }
            } else {
                session_start();
                $_SESSION["ERROR"] = "Semua field wajib diisi!";
                header("Location: /create-book");
                exit;
            }
        }
    }
}