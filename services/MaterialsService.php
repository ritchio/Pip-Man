<?php
require_once __DIR__ . '/../data/models/MaterialModel.php';

class MaterialsService {
    private $materialModel;

    public function __construct() {
        $this->materialModel = new MaterialModel();
    }

    public function getList() {
        return $this->materialModel->getList();
    }

    public function getById(int $id) {
        if ($id <= 0) {
            throw new InvalidArgumentException("Invalid material ID.");
        }

        return $this->materialModel->getById($id);
    }

    public function create(array $data) {
        return $this->materialModel->create($this->validate($data));
    }

    public function update(int $id, array $data) {
        if ($id <= 0 || $this->materialModel->getById($id) === null) {
            throw new InvalidArgumentException("Material not found.");
        }

        return $this->materialModel->update($id, $this->validate($data));
    }

    public function delete(int $id) {
        if ($id <= 0) {
            throw new InvalidArgumentException("Invalid material ID.");
        }

        return $this->materialModel->delete($id);
    }

    private function validate(array $data): array {
        $name = $data["name"] ?? null;

        if (!is_string($name) || trim($name) === "") {
            throw new InvalidArgumentException("Material name is required.");
        }

        return ["name" => trim($name)];
    }
}
