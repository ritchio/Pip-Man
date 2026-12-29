<?php
require_once __DIR__ . '/../../system/DBConfig.php';

class WorkOrderDetailModel {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = DBConfig::getConnection();
    }

    public function getListByWorkOrder(int $workOrderId) {
        try {
            $query = $this->pdo->prepare(
                "SELECT wod.id, wod.work_order_id, wod.product_id,
                    wod.quantity, wod.detail, wod.price, p.name AS product_name
                FROM work_order_detail wod
                LEFT JOIN product p ON p.id = wod.product_id
                WHERE wod.work_order_id = :work_order_id
                ORDER BY wod.id"
            );
            $query->execute([":work_order_id" => $workOrderId]);

            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error fetching work order details: " . $e->getMessage());
        }
    }

    public function getProducts() {
        try {
            $query = $this->pdo->prepare("SELECT id, name FROM product WHERE active = 1 ORDER BY name");
            $query->execute();

            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error fetching products for work order details: " . $e->getMessage());
        }
    }

    public function validateProductId($id): int {
        if ((!is_string($id) && !is_int($id)) || !ctype_digit((string)$id) || (int)$id <= 0) {
            throw new InvalidArgumentException("Select a valid product.");
        }

        $query = $this->pdo->prepare("SELECT id FROM product WHERE id = :id AND active = 1");
        $query->execute([":id" => (int)$id]);
        if ($query->fetchColumn() === false) {
            throw new InvalidArgumentException("Select a valid active product.");
        }

        return (int)$id;
    }

    public function create(array $data) {
        try {
            $query = $this->pdo->prepare(
                "INSERT INTO work_order_detail
                    (work_order_id, product_id, quantity, detail, price)
                VALUES
                    (:work_order_id, :product_id, :quantity, :detail, :price)"
            );
            $query->execute([
                ":work_order_id" => $data["work_order_id"],
                ":product_id" => $data["product_id"],
                ":quantity" => $data["quantity"],
                ":detail" => $data["detail"],
                ":price" => $data["price"]
            ]);
			
			
            $orderDetailId = (int)$this->pdo->lastInsertId();
            //update total price
            if($orderDetailId > 0){
				
			}
            
            return $orderDetailId;
            
        } catch (Exception $e) {
            throw new Exception("Error adding work order detail: " . $e->getMessage());
        }
    }
}
