<?php
require_once __DIR__ . '/../../system/DBConfig.php';

class WorkOrderModel {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = DBConfig::getConnection();
    }

    public function getList() {
        try {
            $query = $this->pdo->prepare(
                "SELECT wo.id, wo.client_id, c.name AS client_name, c.last_name AS client_last_name,
                    wo.order_status_id, os.name AS order_status,
                    wo.payment_method_id, pm.name AS payment_method,
                    wo.payment_status_id, ps.name AS payment_status,
                    wo.created_at, wo.delivery_date, wo.shipping, wo.shipping_cost,
                    wo.total_price, wo.user_id, u.username
                FROM work_order wo
                INNER JOIN client c ON c.id = wo.client_id
                INNER JOIN order_status os ON os.id = wo.order_status_id
                INNER JOIN payment_method pm ON pm.id = wo.payment_method_id
                INNER JOIN payment_status ps ON ps.id = wo.payment_status_id
                INNER JOIN user u ON u.id = wo.user_id
                ORDER BY wo.id DESC"
            );
            $query->execute();

            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error fetching work orders: " . $e->getMessage());
        }
    }

    public function getById(int $id) {
        try {
            $query = $this->pdo->prepare(
                "SELECT id, client_id, order_status_id, payment_method_id, payment_status_id,
                    created_at, delivery_date, shipping, shipping_cost, total_price, user_id
                FROM work_order WHERE id = :id"
            );
            $query->execute([":id" => $id]);

            return $query->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            throw new Exception("Error fetching work order: " . $e->getMessage());
        }
    }

    public function getFormData() {
        try {
            $queries = [
                "clients" => "SELECT id, name, last_name FROM client ORDER BY name, last_name",
                "order_statuses" => "SELECT id, name FROM order_status ORDER BY name",
                "payment_methods" => "SELECT id, name FROM payment_method ORDER BY name",
                "payment_statuses" => "SELECT id, name FROM payment_status ORDER BY name"
            ];
            $data = [];
            foreach ($queries as $key => $sql) {
                $query = $this->pdo->prepare($sql);
                $query->execute();
                $data[$key] = $query->fetchAll(PDO::FETCH_ASSOC);
            }

            return $data;
        } catch (Exception $e) {
            throw new Exception("Error fetching work order options: " . $e->getMessage());
        }
    }

    public function create(array $data) {
        try {
            $query = $this->pdo->prepare(
                "INSERT INTO work_order
                    (client_id, order_status_id, payment_method_id, payment_status_id,
                    created_at, delivery_date, shipping, shipping_cost, total_price, user_id)
                VALUES
                    (:client_id, :order_status_id, :payment_method_id, :payment_status_id,
                    CURRENT_TIMESTAMP, :delivery_date, :shipping, :shipping_cost, :total_price, :user_id)"
            );
            $query->execute([
                ":client_id" => $data["client_id"],
                ":order_status_id" => $data["order_status_id"],
                ":payment_method_id" => $data["payment_method_id"],
                ":payment_status_id" => $data["payment_status_id"],
                ":delivery_date" => $data["delivery_date"],
                ":shipping" => $data["shipping"],
                ":shipping_cost" => $data["shipping_cost"],
                ":total_price" => $data["total_price"],
                ":user_id" => $data["user_id"]
            ]);

            return (int)$this->pdo->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Error creating work order: " . $e->getMessage());
        }
    }

    public function update(int $id, array $data) {
        try {
            $query = $this->pdo->prepare(
                "UPDATE work_order SET
                    client_id = :client_id,
                    order_status_id = :order_status_id,
                    payment_method_id = :payment_method_id,
                    payment_status_id = :payment_status_id,
                    delivery_date = :delivery_date,
                    shipping = :shipping,
                    shipping_cost = :shipping_cost,
                    total_price = :total_price
                WHERE id = :id"
            );
            $query->execute([
                ":id" => $id,
                ":client_id" => $data["client_id"],
                ":order_status_id" => $data["order_status_id"],
                ":payment_method_id" => $data["payment_method_id"],
                ":payment_status_id" => $data["payment_status_id"],
                ":delivery_date" => $data["delivery_date"],
                ":shipping" => $data["shipping"],
                ":shipping_cost" => $data["shipping_cost"],
                ":total_price" => $data["total_price"]
            ]);

            return $query->rowCount() > 0;
        } catch (Exception $e) {
            throw new Exception("Error updating work order: " . $e->getMessage());
        }
    }

    public function delete(int $id) {
        try {
            $this->pdo->beginTransaction();
            $detailQuery = $this->pdo->prepare(
                "DELETE FROM work_order_detail WHERE work_order_id = :id"
            );
            $detailQuery->execute([":id" => $id]);

            $query = $this->pdo->prepare("DELETE FROM work_order WHERE id = :id");
            $query->execute([":id" => $id]);
            $deleted = $query->rowCount() > 0;
            $this->pdo->commit();

            return $deleted;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw new Exception("Error deleting work order: " . $e->getMessage());
        }
    }

    public function updateTotalPrice(int $workOrderId) {
        try {
            $query = $this->pdo->prepare(
                "UPDATE work_order wo
                JOIN (
                    SELECT work_order_id, SUM(quantity * price) AS total_price
                    FROM work_order_detail
                    WHERE work_order_id = :work_order_id_1
                    GROUP BY work_order_id
                ) AS wod ON wod.work_order_id = wo.id
                SET wo.total_price = (wod.total_price + wo.shipping_cost)
                WHERE wo.id = :work_order_id_2"
            );
            $query->execute([
                ":work_order_id_1" => $workOrderId,
                ":work_order_id_2" => $workOrderId
            ]);
        } catch (Exception $e) {
            throw new Exception("Error updating work order total price: " . $e->getMessage());
        }
    }
}
