<?php
class ContactModel {

    private $pdo;

    public function __construct() {
        $this->pdo = new PDO("mysql:host=localhost;dbname=testa;charset=utf8", "root", "");
    }

    public function enregistrerMessage($nom, $email, $sujet, $message) {
        $query = $this->pdo->prepare("INSERT INTO contact (nom, email, sujet, message) VALUES (?, ?, ?, ?)");
        return $query->execute([$nom, $email, $sujet, $message]);
    }
}
