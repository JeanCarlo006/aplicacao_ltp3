<?php
require_once '../config/Database.php';
require_once '../models/Produto.php';

class ProdutoDAO {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create(Produto $produto) {
        $query = "INSERT INTO produtos (nome, categoria, quantidade) VALUES (:nome, :categoria, :quantidade)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(":nome", $produto->getNome());
        $stmt->bindValue(":categoria", $produto->getCategoria());
        $stmt->bindValue(":quantidade", $produto->getQuantidade());
        return $stmt->execute();
    }

    public function readAll() {
        $query = "SELECT * FROM produtos ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne($id) {
        $query = "SELECT * FROM produtos WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update(Produto $produto) {
        $query = "UPDATE produtos SET nome = :nome, categoria = :categoria, quantidade = :quantidade WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(":nome", $produto->getNome());
        $stmt->bindValue(":categoria", $produto->getCategoria());
        $stmt->bindValue(":quantidade", $produto->getQuantidade());
        $stmt->bindValue(":id", $produto->getId());
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM produtos WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(":id", $id);
        return $stmt->execute();
    }
}
?>