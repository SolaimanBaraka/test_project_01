<?php

class Item {
    private $db;

    public function __construct($db) {
        $this->db = $db->getDb();
    }

    public function getAll() {
        $sql = "SELECT * FROM items ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM items WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create($name, $description, $image = null) {
        $sql = "INSERT INTO items (name, description, image) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$name, $description, $image]);
        return $this->db->lastInsertId();
    }

    public function delete($id) {
        $sql = "DELETE FROM items WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
