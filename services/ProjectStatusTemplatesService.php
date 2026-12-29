<?php
include_once("../data/models/ProjectStatusTemplateModel.php");
class ProjectStatusTemplatesService {
    private ProjectStatusTemplateModel $statusTemplateModel;

    public function __construct() {
        $this->statusTemplateModel = new ProjectStatusTemplateModel();
    }

    public function getList() {
        return $this->statusTemplateModel->getList();
    }

    public function getById(int $id) {
        return $this->statusTemplateModel->getById($id);
    }

    public function create(array $data) {
        return $this->statusTemplateModel->create($data);
    }

    public function update(int $id, array $data) {
        return $this->statusTemplateModel->update($id, $data);
    }

    public function delete(int $id) {
        return $this->statusTemplateModel->delete($id);
    }
}