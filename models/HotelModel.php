<?php
// models/HotelModel.php

require_once __DIR__ . '/../config/database.php';

class HotelModel {

    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getHotels($nom = '%', $ville = '%') {
        $sql = "SELECT * FROM hotels WHERE nom LIKE ? AND ville LIKE ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$nom, $ville]);
        return $stmt->fetchAll();
    }
}
?>