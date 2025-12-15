<?php
require_once __DIR__ . '/../models/HotelModel.php';

class HotelController {
    private $model;

    public function __construct() {
        $this->model = new HotelModel();
    }

    public function afficher() {
        $nomRaw = $_POST['nom'] ?? '';
        $villeRaw = $_POST['ville'] ?? '';

        $nom = empty($nomRaw) ? '%' : "%{$nomRaw}%";
        $ville = empty($villeRaw) ? '%' : "%{$villeRaw}%";

        $hotels = $this->model->getHotels($nom, $ville);

        require __DIR__ . '/../views/hotels.php';
    }
}
