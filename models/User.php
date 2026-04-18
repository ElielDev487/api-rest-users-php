<?php

class User {
    private $conn;
    private $table = "users";

    public $id;
    public $nom;
    public $email;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $users;
    }

    public function getOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$this->id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user;
    }

    public function getByEmail() {
        $query = 'SELECT * FROM '. $this->table .' WHERE email = ? LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$this->email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (nom, email) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);

        if($stmt->execute([$this->nom, $this->email])) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . " SET nom = ?, email = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        if($stmt->execute([$this->nom, $this->email, $this->id])) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        if($stmt->execute([$this->id])) {
            return true;
        }
        return false;
    }
}