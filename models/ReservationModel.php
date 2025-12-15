<?php
// models/ReservationModel.php

require_once __DIR__ . '/../config/database.php';

class ReservationModel {

    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function enregistrerReservation($vol_id, $source, $destination, $date, $voyageurs, $prix) {

        $sql = "INSERT INTO reservations 
                (vol_id, source, destination, date_vol, voyageurs, prix, date_reservation)
                VALUES (?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $vol_id,
            $source,
            $destination,
            $date,
            $voyageurs,
            $prix
        ]);
    }
}
