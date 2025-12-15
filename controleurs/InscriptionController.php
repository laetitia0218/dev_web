<?php
require_once "models/InscriptionModel.php";

class InscriptionController {

    private $model;

    public function __construct() {
        $this->model = new InscriptionModel();
    }

    public function afficher() {
        require "views/inscription.php";
    }

    public function inscrire() {

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';

        if ($password !== $password2) {
            $error = "Les mots de passe ne correspondent pas.";
            require "views/inscription.php";
            return;
        }

        if ($this->model->emailExiste($email)) {
            $error = "Un compte avec cet email existe déjà.";
            require "views/inscription.php";
            return;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);

        if ($this->model->inscrire($email, $hash)) {
            $success = "Compte créé ! Vous pouvez vous connecter.";
            require "views/connexion.php";
        } else {
            $error = "Erreur lors de l'inscription.";
            require "views/inscription.php";
        }
    }
}
