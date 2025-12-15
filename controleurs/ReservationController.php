<?php

require_once __DIR__ . '/../models/ReservationModel.php';

class ReservationController {

    public function afficher() {
        require __DIR__ . '/../views/reservation.php';
    }

    public function enregistrer() {

        $data = [
            'type' => $_POST['type'] ?? 'vol',
            'nom_client' => $_POST['nom_client'],
            'email'      => $_POST['email'],
            'telephone'  => $_POST['telephone'],
            'observations' => $_POST['observations'] ?? null,
            'vol_id'      => $_POST['vol_id'] ?? null,
            'source'      => $_POST['source'] ?? null,
            'destination' => $_POST['destination'] ?? null,
            'date_vol'    => $_POST['date'] ?? null,
            'voyageurs'   => $_POST['voyageurs'] ?? null,
            'prix'        => $_POST['prix'] ?? 0,
            'hotel_id' => $_POST['hotel_id'] ?? null,
            'checkin'  => $_POST['checkin'] ?? null,
            'checkout' => $_POST['checkout'] ?? null,
            'chambres' => $_POST['chambres'] ?? null,
            'adultes'  => $_POST['adultes'] ?? null,
            'enfants'  => $_POST['enfants'] ?? null,
            'restaurant_id' => $_POST['restaurant_id'] ?? null,
            'date_restaurant' => $_POST['date'] ?? null,
            'heure' => $_POST['heure'] ?? null,
            'personnes' => $_POST['personnes'] ?? null,
            'ville' => $_POST['ville'] ?? null,
            'nom_etablissement' => $_POST['nom'] ?? null
        ];

        $model = new ReservationModel();
        $model->enregistrerReservation($data);

        header("Location: index.php?page=reservation_success");
        exit;
    }
}
