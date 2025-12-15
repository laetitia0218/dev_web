<?php
require_once "models/ConnexionModel.php";

class ConnexionController {

    private $model;

    public function __construct() {
        $this->model = new ConnexionModel();
    }

    public function afficher() {
        require "views/connexion.php";
    }

    public function connecter() {

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email)) {
            $error = "Email requis.";
            require "views/connexion.php";
            return;
        }

        $user = $this->model->verifierConnexion($email, $password);

        if ($user) {
            $_SESSION['email'] = $email;
            $_SESSION['user'] = $user;

            header("Location: index.php?page=acceuil");
            exit;
        } else {
            $error = "Email non trouvé. Veuillez créer un compte.";
            require "views/connexion.php";
        }
    }

    public function deconnecter() {
        session_destroy();
        header("Location: index.php?page=acceuil");
        exit;
    }
}
?>
