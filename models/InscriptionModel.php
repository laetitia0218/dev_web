<?php
require_once dirname(__DIR__) . '/config/database.php';

class InscriptionModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    
    public function emailExiste($email) {
        $sql = "SELECT id FROM inscription WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

   
    public function inscrire($email, $passwordHash) {
        $sql = "INSERT INTO inscription (email, mot_de_passe) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$email, $passwordHash]);
    }
}
