<?php
namespace Models;

use Config\Database;
use PDO;

class Usuario {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    public function getAll() { 
        $stmt = $this->conn->prepare("SELECT * FROM usuarios");
        $stmt->execute();
        return $stmt;
        // return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO usuarios (nombre, paterno, materno, ci) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$data['nombre'], $data['paterno'], $data['materno'], $data['ci']]);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE usuarios SET nombre=?, paterno=?, materno=?, ci=? WHERE id=?");
        return $stmt->execute([$data['nombre'], $data['paterno'], $data['materno'], $data['ci'], $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
