<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Solicitud.php';
require_once __DIR__ . '/../models/Taller.php';

class AdminController
{
    private $solicitudModel;
    private $tallerModel;

    public function __construct()
    {
        $database = new Database();
        $db = $database->connect();
        $this->solicitudModel = new Solicitud($db);
        $this->tallerModel = new Taller($db);

    }

    public function solicitudes()
    {
        if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'admin') {
            header('Location: index.php?page=login');
            return;
        }
        $solicitudes = $this->solicitudModel->getAll();
        require __DIR__ . '/../views/admin/solicitudes.php';
    }

    
    public function aprobar()
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'admin') {
            echo json_encode(['success' => false, 'error' => 'No autorizado']);
            return;
        }

        $id_solicitud = $_POST['id_solicitud'] ?? 0;
        $taller_id = $_POST['taller_id'] ?? 0;

        try {
            $this->solicitudModel->aprobar($id_solicitud);
            $this->tallerModel->descontarCupo($taller_id);
            echo json_encode(['success' => true]);

        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }


    public function rechazar()
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'admin') {
            echo json_encode(['success' => false, 'error' => 'No autorizado']);
            return;
        }

        $id_solicitud = $_POST['id_solicitud'] ?? 0;
        $taller_id = $_POST['taller_id'] ?? 0;

        try {
            $this->solicitudModel->rechazar($id_solicitud);
            $this->tallerModel->sumarCupo($taller_id);
            echo json_encode(['success' => true]);

        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}