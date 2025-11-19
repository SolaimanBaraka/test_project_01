<?php

class Music {
    private $db;

    public function __construct($db) {
        $this->db = $db->getDb();
    }

    public function getAll() {
        $sql = "SELECT * FROM music ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM music WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create($name, $description, $audio = null) {
        $sql = "INSERT INTO music (name, description, audio) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$name, $description, $audio]);
        return $this->db->lastInsertId();
    }

    public function delete($id) {
        $sql = "DELETE FROM music WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
