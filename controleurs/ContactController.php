<?php
require_once "models/ContactModel.php";

class ContactController {

    public function envoyer() {
        $model = new ContactModel();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $nom = $_POST['nom'] ?? '';
            $email = $_POST['email'] ?? '';
            $sujet = $_POST['sujet'] ?? '';
            $message = $_POST['message'] ?? '';

            $ok = $model->enregistrerMessage($nom, $email, $sujet, $message);

            if ($ok) {
                $success = "Votre message a bien été envoyé ! Nous vous répondrons par email.";
            } else {
                $success = "Erreur lors de l’envoi du message.";
            }
        }

        require "views/contact.php";
    }
}
