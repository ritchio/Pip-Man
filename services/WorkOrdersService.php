<?php
require_once __DIR__ . '/../data/models/WorkOrderModel.php';
require_once __DIR__ . '/../data/models/WorkOrderDetailModel.php';

class WorkOrdersService {
    private $workOrderModel;
    private $workOrderDetailModel;

    public function __construct() {
        $this->workOrderModel = new WorkOrderModel();
        $this->workOrderDetailModel = new WorkOrderDetailModel();
    }

    public function getList() {
        return $this->workOrderModel->getList();
    }

    public function getFormData() {
        return $this->workOrderModel->getFormData();
    }

    public function getById(int $id) {
        if ($id <= 0) {
            throw new InvalidArgumentException("Invalid work order ID.");
        }

        return $this->workOrderModel->getById($id);
    }

    public function create(array $data) {
        $userId = $data["user_id"] ?? null;
        if (!is_numeric($userId) || (int)$userId <= 0) {
            throw new InvalidArgumentException("A valid user is required to create a work order.");
        }

        return $this->workOrderModel->create($this->validate($data) + [
            "user_id" => (int)$userId
        ]);
    }

    public function update(int $id, array $data) {
        if ($id <= 0 || $this->workOrderModel->getById($id) === null) {
            throw new InvalidArgumentException("Work order not found.");
        }

        return $this->workOrderModel->update($id, $this->validate($data));
    }

    public function delete(int $id) {
        if ($id <= 0) {
            throw new InvalidArgumentException("Invalid work order ID.");
        }

        return $this->workOrderModel->delete($id);
    }

    public function getDetailsData(int $id) {
        $workOrder = $this->getById($id);
        if ($workOrder === null) {
            return null;
        }

        return [
            "work_order" => $workOrder,
            "details" => $this->workOrderDetailModel->getListByWorkOrder($id),
            "products" => $this->workOrderDetailModel->getProducts(),
            "materials" => $this->workOrderDetailModel->getMaterials()
        ];
    }

    public function addDetail(int $workOrderId, array $data) {
        if ($workOrderId <= 0 || $this->workOrderModel->getById($workOrderId) === null) {
            throw new InvalidArgumentException("Work order not found.");
        }

        $productId = $data["product_id"] ?? "";
        $materialId = $data["material_id"] ?? "";
        $hasProduct = $productId !== "";
        $hasMaterial = $materialId !== "";
 


        $quantity = $data["quantity"] ?? null;
        if ((!is_string($quantity) && !is_int($quantity) && !is_float($quantity)) ||
            !preg_match('/^\d+(?:\.\d{1,3})?$/D', (string)$quantity) ||
            (float)$quantity <= 0) {
            throw new InvalidArgumentException("Quantity must be a positive number with up to three decimals.");
        }

        $detail = $data["detail"] ?? null;
        if (!is_string($detail) || trim($detail) === "") {
            throw new InvalidArgumentException("Detail description is required.");
        }

        $price = $this->validateAmount($data["price"] ?? null, "Price");

        return $this->workOrderDetailModel->create([
            "work_order_id" => $workOrderId,
            "product_id" => $productId,
            "material_id" => $materialId,
            "quantity" => (string)$quantity,
            "detail" => trim($detail),
            "price" => $price
        ]);
    }

    private function validate(array $data): array {
        $formData = $this->workOrderModel->getFormData();
        $clientId = $this->validateReference($data["client_id"] ?? null, $formData["clients"], "client");
        $orderStatusId = $this->validateReference(
            $data["order_status_id"] ?? null,
            $formData["order_statuses"],
            "order status"
        );
        $paymentMethodId = $this->validateReference(
            $data["payment_method_id"] ?? null,
            $formData["payment_methods"],
            "payment method"
        );
        $paymentStatusId = $this->validateReference(
            $data["payment_status_id"] ?? null,
            $formData["payment_statuses"],
            "payment status"
        );

        $shipping = $data["shipping"] ?? null;
        if ((!is_string($shipping) && !is_int($shipping)) ||
            !in_array((string)$shipping, ["0", "1"], true)) {
            throw new InvalidArgumentException("Invalid shipping selection.");
        }

        $shippingCost = $this->validateAmount($data["shipping_cost"] ?? null, "Shipping cost");
        $totalPrice = $this->validateAmount($data["total_price"] ?? null, "Total price");
        $deliveryDate = $data["delivery_date"] ?? "";
        if (!is_string($deliveryDate)) {
            throw new InvalidArgumentException("Invalid delivery date.");
        }
        $deliveryDate = trim($deliveryDate);
        if ($deliveryDate !== "") {
            $date = DateTime::createFromFormat("!Y-m-d", $deliveryDate);
            if ($date === false || $date->format("Y-m-d") !== $deliveryDate) {
                throw new InvalidArgumentException("Invalid delivery date.");
            }
        }

        return [
            "client_id" => $clientId,
            "order_status_id" => $orderStatusId,
            "payment_method_id" => $paymentMethodId,
            "payment_status_id" => $paymentStatusId,
            "delivery_date" => $deliveryDate !== "" ? $deliveryDate : null,
            "shipping" => (int)$shipping,
            "shipping_cost" => $shippingCost,
            "total_price" => $totalPrice
        ];
    }

    private function validateReference($value, array $options, string $label): int {
        if ((!is_string($value) && !is_int($value)) || !ctype_digit((string)$value) || (int)$value <= 0) {
            throw new InvalidArgumentException("Select a valid " . $label . ".");
        }

        $id = (int)$value;
        foreach ($options as $option) {
            if ((int)$option["id"] === $id) {
                return $id;
            }
        }

        throw new InvalidArgumentException("Select a valid " . $label . ".");
    }

    private function validateAmount($value, string $label): string {
        if ((!is_string($value) && !is_int($value) && !is_float($value)) ||
            !preg_match('/^\d+(?:\.\d{1,2})?$/D', (string)$value)) {
            throw new InvalidArgumentException($label . " must be a non-negative amount with up to two decimals.");
        }

        return (string)$value;
    }
}
