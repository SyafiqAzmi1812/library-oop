<?php 
require_once "Model.php";

class Book extends Model {
    private $id, $title, $author, $year, $qty, $categoty_id;

    public function addBook($title, $author, $year, $qty, $categoty_id) {
        try {
            $query = $this->connect();
            $data = "INSERT INTO book (title, author, year, qty, categoty_id) VALUES ('$title', '$author', '$year', '$qty', '$categoty_id')";
            $query->exec($data);
            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }

    public function getData() {
        try {
            $query = $this->connect();
            $data = $query->query("SELECT book.*, categoty.category_name FROM book JOIN categoty ON book.category_id = categoty_id");
            return $data->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $th) {
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $query = $this->connect();
            $data = $query->query("SELECT * FROM book WHERE id = $id");
            return $data->fetch(PDO::FETCH_ASSOC);
        } catch (\Throwable $th) {
            return null;
        }
    }

    public function update($id, $title, $author, $year, $qty, $categoty_id){
        try {
            $query = $this->connect();
            $data = "UPDATE book SET
                    title = '$title',
                    author = '$author',
                    year = '$year',
                    qty = '$qty',
                    categoty_id = '$categoty_id'
                    WHERE id = $id ";

            $query->exec($data);
            return true;
        } catch (\Throwable $th){
            return false;
        }
    }

    public function delete($id)
    {
        try {
            $query = $this->connect();
            $data = "DELETE FROM book WHERE id = $id";
            $query->exec($data);
            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }
}