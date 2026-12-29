<?php
include_once("../system/DBConfig.php");
class ProjectStatusTemplateModel {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = DBConfig::getConnection();
    }

    public function getList() {
        try {
            $query = $this->pdo->prepare("SELECT id, name FROM project_status_template");
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error fetching project status templates: " . $e->getMessage());
        }
    }
    public function getById(int $id) {
        try {
            $query = $this->pdo->prepare("SELECT id, name FROM project_status_template WHERE id = :id");
            $query->execute([":id" => $id]);
            return $query->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            throw new Exception("Error fetching project status template: " . $e->getMessage());
        }
    }
    public function create(array $data) {
        try {
            $query = $this->pdo->prepare("INSERT INTO project_status_template (name) VALUES (:name)");
            $query->execute([":name" => $data["name"]]);
            return (int)$this->pdo->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Error creating project status template: " . $e->getMessage());
        }
    }
    public function update(int $id, array $data) {
        try {
            $query = $this->pdo->prepare("UPDATE project_status_template SET name = :name WHERE id = :id");
            $query->execute([":name" => $data["name"], ":id" => $id]);
            return $query->rowCount();
        } catch (Exception $e) {
            throw new Exception("Error updating project status template: " . $e->getMessage());
        }
    }

    public function delete(int $id) {
        try {
            $query = $this->pdo->prepare("DELETE FROM project_status_template WHERE id = :id");
            $query->execute([":id" => $id]);
            return $query->rowCount();
        } catch (Exception $e) {
            throw new Exception("Error deleting project status template: " . $e->getMessage()); 
            }
    }

}
