<?php
require_once ROOT . '/database/database.php';

function adminFindAllRDV($limit, $offset) {
        $sql = "SELECT r.statut, r.dates, r.times, r.id,
                st.nom AS service,
                g.nom AS garage,
                g.location,
                u.firstname, u.lastname
            FROM reservations r
            JOIN users u ON u.id = r.user_id
            JOIN service_types st ON st.id = r.service_id
            JOIN garages g ON g.id = r.garage_id
            ORDER BY r.id DESC
            LIMIT :limit OFFSET :offset
    ";
    $query = DB()->prepare($sql);
    $query->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll(PDO::FETCH_OBJ);
}

function adminFindRDVById($id) {
        $sql = "SELECT r.statut, r.dates, r.times, r.id, r.modeles, r.messages, r.distances, r.adresses, r.garage_id, r.service_id,
                st.nom AS service,
                g.nom AS garage,
                g.location,
                g.image AS img_garage,
                si.nom, si.description,
                u.firstname, u.lastname, u.photo, u.email, u.phone,
                chef.firstname AS chef_firstname, chef.lastname AS chef_lastname, chef.photo AS chef_photo, chef.email AS chef_email, chef.phone AS chef_phone
            FROM reservations r
            JOIN users u ON u.id = r.user_id
            JOIN service_types st ON st.id = r.service_id
            LEFT JOIN service_items si ON si.id = r.service_item_id
            JOIN garages g ON g.id = r.garage_id
            JOIN users chef 
            JOIN chef_garages cg ON chef.id = cg.chef_id
            WHERE r.id = :id
    ";
    $query = DB()->prepare($sql);
    $query->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ);
}
function confirmeRDV($statut, $id) {
        $sql = "UPDATE reservations 
                SET statut = :statut
                WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':statut' => $statut,
        ':id' => $id
    ]);
    return true;
}
// Supprimer un rendez-vous
function deleteRdvById($id) {
        $sql = "DELETE FROM reservations
                WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return true;
}
function updateAnnuleRDV($statut, $id) {
        $sql = "UPDATE reservations 
                SET statut = :statut
                WHERE id != :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':statut' => $statut,
        ':id' => $id
    ]);
    return true;
}
// -- Selectionnez l'id du celle qu'on confirmer

function findDateRDV($id, $dates, $garage_id, $service_id) {
        $sql = "SELECT *
        FROM reservations 
        WHERE id != :id AND 
                dates = :dates AND 
                garage_id = :garage_id AND 
                service_id = :service_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':dates' => $dates,
        ':garage_id' => $garage_id,
        ':service_id' => $service_id
    ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
function listAllRdvConfirme($dates, $garage_id, $service_id) {
        $sql = "SELECT *
        FROM reservations 
        WHERE
                dates = :dates AND 
                garage_id = :garage_id AND 
                service_id = :service_id AND
                statut = 'confirmer'";
    $query = DB()->prepare($sql);
    $query->execute([
        ':dates' => $dates,
        ':garage_id' => $garage_id,
        ':service_id' => $service_id
    ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Nombre de reservations
function adminCountRDV() {
    $sql = "SELECT count(*) AS nb
            FROM reservations r
            JOIN users u ON u.id = r.user_id";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
function adminCountEnAttenteRDV() {
    $sql = "SELECT count(*) AS nb
            FROM reservations r
            JOIN users u ON u.id = r.user_id
            WHERE r.statut = 'en attente'";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
function adminCountConfirmeRDV() {
    $sql = "SELECT count(*) AS nb
            FROM reservations r
            JOIN users u ON u.id = r.user_id
            WHERE r.statut = 'confirmer'";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
function findConfirmeRDV($dates, $garage_id, $service_id) {
    $sql = "SELECT *
            FROM reservations 
            WHERE statut = 'confirmer' AND 
                        dates = :dates AND 
                        garage_id = :garage_id AND 
                        service_id = :service_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':dates' => $dates,
        ':garage_id' => $garage_id,
        ':service_id' => $service_id
        ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
function adminCountAnnuleRDV() {
    $sql = "SELECT count(*) AS nb
            FROM reservations r
            JOIN users u ON u.id = r.user_id
            WHERE r.statut = 'annuler'";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}