<?php
require_once dirname(__DIR__) . '/config/database.php';

class ConnexionModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function trouverParEmail($email) {
        $sql = "SELECT * FROM inscription WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifierConnexion($email, $password) {
        $user = $this->trouverParEmail($email);
       
        if ($user) {
          
            try {
                $sql = "INSERT INTO connexion (inscription_id, email_tente, succes, adresse_ip) VALUES (?, ?, ?, ?)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$user['id'], $email, 1, $_SERVER['REMOTE_ADDR']]);
            } catch (Exception $e) {
               
            }
            return $user;
        } else {
            
            try {
                $sql = "INSERT INTO connexion (inscription_id, email_tente, succes, adresse_ip) VALUES (?, ?, ?, ?)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([null, $email, 0, $_SERVER['REMOTE_ADDR']]);
            } catch (Exception $e) {
                
            }
            return false;
        }
    }
}
