<?php
require_once __DIR__ . '/../../system/DBConfig.php';

class ProjectModel {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = DBConfig::getConnection();
    }

    public function getList(int $user_id = 0, int $archived = 0) {
        try {
            $sql = "SELECT p.id, p.name, p.description, p.created_by, p.status_template_id, p.archived FROM project p";
            $params = [];
            $conditions = [];
            if($user_id > 0){
                $conditions[] = "(p.created_by = :user_id OR p.id IN (SELECT project_id FROM project_member WHERE user_id = :member_id))";
                $params[":user_id"] = $user_id;
                $params[":member_id"] = $user_id;
            }
            $conditions[] = "p.archived = :archived";
            $params[":archived"] = $archived;

            if(count($conditions) > 0){
                $sql .= " WHERE " . implode(" AND ", $conditions);
            }

            $query = $this->pdo->prepare($sql);
            $query -> execute($params);

            return $query -> fetchAll();
        } catch (Exception $e) {
            throw new Exception("Error fetching projects: " . $e->getMessage());
        }
    }

    public function create(array $data) {
        try {
            $query = $this->pdo->prepare(
                "INSERT INTO project (name, description, created_by, status_template_id, archived)
                 VALUES (:name, :description, :created_by, :status_template_id, :archived)"
            );
            $query->execute([
                ":name" => $data["name"],
                ":description" => $data["description"],
                ":created_by" => $data["created_by"],
                ":status_template_id" => $data["status_template_id"],
                ":archived" => $data["archived"]
            ]);

            return (int)$this->pdo->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Error creating project: " . $e->getMessage());
        }
    }

    public function addMember(int $projectId, int $userId) {
        try {
            $query = $this->pdo->prepare(
                "INSERT INTO project_member (project_id, user_id)
                 VALUES (:project_id, :user_id)"
            );
            $query->execute([
                ":project_id" => $projectId,
                ":user_id" => $userId
            ]);
        } catch (Exception $e) {
            throw new Exception("Error adding member to project: " . $e->getMessage());
        }
    }
}