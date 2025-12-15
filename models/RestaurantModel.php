<?php

class RestaurantModel {

    private $pdo;

    public function __construct() {
        $this->pdo = new PDO("mysql:host=localhost;dbname=testa;charset=utf8", "root", "");
    }

    public function searchRestaurants($nom, $ville) {
        $sql = "SELECT * FROM restaurants WHERE 1=1";

        $params = [];

        if (!empty($nom)) {
            $sql .= " AND nom LIKE ?";
            $params[] = "%$nom%";
        }

        if (!empty($ville)) {
            $sql .= " AND ville LIKE ?";
            $params[] = "%$ville%";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
