<?php

require_once 'models/RestaurantModel.php';

class RestaurantController {

    private $model;

    public function __construct() {
        $this->model = new RestaurantModel();
    }

    public function rechercher() {
        $nom = $_POST['nom'] ?? '';
        $ville = $_POST['ville'] ?? '';
        return $this->model->searchRestaurants($nom, $ville);
    }
}
