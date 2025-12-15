<?php
// models/VolModel.php

class VolModel {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

   
    public function chercherVols(string $source, string $destination, string $date): array {
        $sql = "SELECT * FROM vols
                WHERE source = :source
                  AND destination = :destination
                  AND date = :date
                ORDER BY depart ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':source' => $source,
            ':destination' => $destination,
            ':date' => $date
        ]);
        return $stmt->fetchAll();
    }
}
