<?php
require_once __DIR__ . '/../../system/DBConfig.php';

class MaterialModel {
    private $pdo;

    public function __construct() {
        $this->pdo = DBConfig::getConnection();
    }

    public function getList() {
        try {
            $query = $this->pdo->prepare("SELECT id, name FROM material ORDER BY id");
            $query->execute();

            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error fetching materials: " . $e->getMessage());
        }
    }

    public function getById(int $id) {
        try {
            $query = $this->pdo->prepare("SELECT id, name FROM material WHERE id = :id");
            $query->execute([":id" => $id]);

            return $query->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            throw new Exception("Error fetching material: " . $e->getMessage());
        }
    }

    public function create(array $data) {
        try {
            $query = $this->pdo->prepare("INSERT INTO material (name) VALUES (:name)");
            $query->execute([":name" => $data["name"]]);

            return (int)$this->pdo->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Error creating material: " . $e->getMessage());
        }
    }

    public function update(int $id, array $data) {
        try {
            $query = $this->pdo->prepare("UPDATE material SET name = :name WHERE id = :id");
            $query->execute([
                ":id" => $id,
                ":name" => $data["name"]
            ]);

            return $query->rowCount() > 0;
        } catch (Exception $e) {
            throw new Exception("Error updating material: " . $e->getMessage());
        }
    }

    public function delete(int $id) {
        try {
            $query = $this->pdo->prepare("DELETE FROM material WHERE id = :id");
            $query->execute([":id" => $id]);

            return $query->rowCount() > 0;
        } catch (Exception $e) {
            throw new Exception("Error deleting material: " . $e->getMessage());
        }
    }
}
