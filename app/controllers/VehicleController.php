<?php
// app/controllers/VehicleController.php
declare(strict_types=1);

require_once __DIR__ . '/../models/Vehicle.php';

class VehicleController extends Controller {
    private Vehicle $vehicle;

    public function __construct() {
        $this->vehicle = new Vehicle();
    }

    public function index(): void {
        $this->requireLogin();

        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'type' => trim($_GET['type'] ?? ''),
            'availability' => trim($_GET['availability'] ?? ''),
            'max_price' => trim($_GET['max_price'] ?? ''),
        ];

        $vehicles = $this->vehicle->all($filters);
        $this->view('vehicles/index', ['vehicles'=>$vehicles, 'filters'=>$filters, 'csrf'=>$this->csrfToken()]);
    }

    public function create(): void {
        $this->requireLogin();
        $this->view('vehicles/create', ['csrf'=>$this->csrfToken()]);
    }

    public function store(): void {
        $this->requireLogin();
        $this->verifyCsrf();

        $data = [
            'type' => $_POST['type'] ?? 'car',
            'name' => trim($_POST['name'] ?? ''),
            'brand' => trim($_POST['brand'] ?? ''),
            'model' => trim($_POST['model'] ?? ''),
            'plate_no' => trim($_POST['plate_no'] ?? ''),
            'price_per_day' => $_POST['price_per_day'] ?? '0',
            'status' => $_POST['status'] ?? 'available',
        ];

        if ($data['name']==='' || $data['brand']==='' || $data['model']==='' || $data['plate_no']==='') {
            $this->view('vehicles/create', ['error'=>'Please fill required fields', 'csrf'=>$this->csrfToken()]);
            return;
        }

        try {
            $this->vehicle->create($data);
            $this->redirect("index.php?url=vehicle/index");
        } catch (Throwable $e) {
            $this->view('vehicles/create', ['error'=>'Could not save. Plate may already exist.', 'csrf'=>$this->csrfToken()]);
        }
    }

    public function edit(): void {
        $this->requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $vehicle = $this->vehicle->find($id);
        if (!$vehicle) exit("Vehicle not found");
        $this->view('vehicles/edit', ['vehicle'=>$vehicle, 'csrf'=>$this->csrfToken()]);
    }

    public function update(): void {
        $this->requireLogin();
        $this->verifyCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'type' => $_POST['type'] ?? 'car',
            'name' => trim($_POST['name'] ?? ''),
            'brand' => trim($_POST['brand'] ?? ''),
            'model' => trim($_POST['model'] ?? ''),
            'plate_no' => trim($_POST['plate_no'] ?? ''),
            'price_per_day' => $_POST['price_per_day'] ?? '0',
            'status' => $_POST['status'] ?? 'available',
        ];

        try {
            $this->vehicle->update($id, $data);
            $this->redirect("index.php?url=vehicle/index");
        } catch (Throwable $e) {
            $vehicle = $this->vehicle->find($id);
            $this->view('vehicles/edit', ['vehicle'=>$vehicle, 'error'=>'Update failed (plate may exist).', 'csrf'=>$this->csrfToken()]);
        }
    }

    public function delete(): void {
        $this->requireLogin();
        $this->verifyCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $this->vehicle->delete($id);
        $this->redirect("index.php?url=vehicle/index");
    }

    // Ajax autocomplete
    public function ajaxAutocomplete(): void {
        $this->requireLogin();
        header('Content-Type: application/json; charset=utf-8');
        $term = trim($_GET['term'] ?? '');
        if ($term === '') { echo json_encode([]); return; }
        echo json_encode($this->vehicle->autocomplete($term));
    }
}
