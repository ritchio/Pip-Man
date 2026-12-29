<?php
require_once __DIR__ . '/../services/MaterialsService.php';
require_once __DIR__ . '/../system/Controller.php';

class MaterialsController extends Controller {
    private $materialsService;

    public function __construct() {
        $this->materialsService = new MaterialsService();
    }

    public function index() {
        try {
            return $this->view(data:$this->materialsService->getList());
        } catch (Exception $ex) {
            echo $ex;
        }
    }

    public function create($data = null) {
        try {
            if ($data != null) {
                $this->materialsService->create($data);
                return $this->index();
            }

            return $this->view();
        } catch (Exception $ex) {
            echo $ex;
        }
    }

    public function edit($id = null, $data = null) {
        try {
            if ($id == null || !is_numeric($id) || (int)$id <= 0) {
                return $this->notFound();
            }

            $material = $this->materialsService->getById((int)$id);
            if ($material == null) {
                return $this->notFound();
            }

            if ($data != null) {
                $this->materialsService->update((int)$id, $data);
                return $this->index();
            }

            return $this->view(data:$material);
        } catch (Exception $ex) {
            echo $ex;
        }
    }

    public function delete($id = null) {
        try {
            if ($id != null && is_numeric($id) && (int)$id > 0) {
                $this->materialsService->delete((int)$id);
            }

            return $this->index();
        } catch (Exception $ex) {
            echo $ex;
        }
    }
}
