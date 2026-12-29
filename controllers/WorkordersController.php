<?php
require_once __DIR__ . '/../services/WorkOrdersService.php';
require_once __DIR__ . '/../system/Controller.php';

class WorkOrdersController extends Controller {
    private $workOrdersService;

    public function __construct() {
        $this->workOrdersService = new WorkOrdersService();
    }

    public function index() {
        try {
            return $this->view(data:$this->workOrdersService->getList());
        } catch (Exception $ex) {
            echo $ex;
        }
    }

    public function create($data = null) {
        try {
            if ($data != null) {
                $data["user_id"] = $_SESSION["user_id"] ?? null;
                $this->workOrdersService->create($data);
                return $this->index();
            }

            return $this->view(data:$this->workOrdersService->getFormData());
        } catch (Exception $ex) {
            echo $ex;
        }
    }

    public function edit($id = null, $data = null) {
        try {
            if ($id == null || !is_numeric($id) || (int)$id <= 0) {
                return $this->notFound();
            }

            $workOrder = $this->workOrdersService->getById((int)$id);
            if ($workOrder == null) {
                return $this->notFound();
            }

            if ($data != null) {
                $this->workOrdersService->update((int)$id, $data);
                return $this->index();
            }

            $formData = $this->workOrdersService->getFormData();
            $formData["work_order"] = $workOrder;
            return $this->view(data:$formData);
        } catch (Exception $ex) {
            echo $ex;
        }
    }

    public function details($id = null) {
        try {
            if ($id == null || !is_numeric($id) || (int)$id <= 0) {
                return $this->notFound();
            }

            $data = $this->workOrdersService->getDetailsData((int)$id);
            if ($data == null) {
                return $this->notFound();
            }

            return $this->view(data:$data);
        } catch (Exception $ex) {
            echo $ex;
        }
    }

    public function addDetail($id = null, $data = null) {
        try {
            if ($id == null || !is_numeric($id) || (int)$id <= 0) {
                return $this->notFound();
            }

            if ($data != null) {
                $this->workOrdersService->addDetail((int)$id, $data);
            }

            return $this->details((int)$id);
        } catch (Exception $ex) {
            echo $ex;
        }
    }

    public function delete($id = null) {
        try {
            if ($id != null && is_numeric($id) && (int)$id > 0) {
                $this->workOrdersService->delete((int)$id);
            }

            return $this->index();
        } catch (Exception $ex) {
            echo $ex;
        }
    }
}
