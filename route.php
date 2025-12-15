<?php
$page = $_GET['page'] ?? 'acceuil';

switch ($page) {

    case 'vols':
        require_once __DIR__ . '/controleurs/VolController.php';
        $controller = new VolController();
        $controller->index();
        break;

    case 'hotels':
        require_once __DIR__ . '/controleurs/HotelController.php';
        $controller = new HotelController();
        $controller->afficher();
        break;

    case 'restaurants':
        require 'controleurs/RestaurantController.php';
        $controller = new RestaurantController();
        $restaurants = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $restaurants = $controller->rechercher();
        }

        require 'views/restaurants.php';
        break;

    case 'contact':
        require_once "controleurs/ContactController.php";
        $controller = new ContactController();
        $controller->envoyer();
        break;

    case 'login':
        require_once "controleurs/ConnexionController.php";
        $controller = new ConnexionController();
        $controller->afficher();
        break;

    case 'login_action':
        require_once "controleurs/ConnexionController.php";
        $controller = new ConnexionController();
        $controller->connecter();
        break;

    case 'logout':
        require_once "controleurs/ConnexionController.php";
        $controller = new ConnexionController();
        $controller->deconnecter();
        break;

    case 'register':
        require_once "controleurs/InscriptionController.php";
        $controller = new InscriptionController();
        $controller->afficher();
        break;

    case 'register_action':
        require_once "controleurs/InscriptionController.php";
        $controller = new InscriptionController();
        $controller->inscrire();
        break;

    case 'reservation':
        require_once __DIR__ . '/controleurs/ReservationController.php';
        $controller = new ReservationController();
        $controller->afficher();
        break;

    case 'acceuil':
    default:
        require __DIR__ . '/views/acceuil.php';
        break;
}
