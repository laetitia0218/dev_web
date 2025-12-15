<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/VolModel.php';

class VolController {

    private $model;

    public function __construct() {
        $pdo = Database::getConnection();
        $this->model = new VolModel($pdo);
    }

    public function index() {
        $resultats = [];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $source = trim($_POST['source'] ?? '');
            $destination = trim($_POST['destination'] ?? '');
            $date = trim($_POST['date'] ?? '');
            $voyageurs = (int) ($_POST['voyageurs'] ?? 1);

            if ($source !== '' && $destination !== '' && $date !== '') {
                $resultats = $this->model->chercherVols($source, $destination, $date);
            } else {
                $error = 'Veuillez renseigner la source, la destination et la date.';
            }
        }

        require __DIR__ . '/../views/vols.php';
    }
}
