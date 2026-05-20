<?php
require_once ROOT . '/app/models/admin/garage.php';

function garageController() {

    $title = 'Garage';
    $garages = findGaragesAll();
    // Nombre de garage
    $garage_count = garageCount();
    
    $garage = (int) $_GET['garage'];
    // Trouver un garage
    $g = findGarageById($garage);
    // Sécurité
    if (!$g) {
        header("Location: /?url=erreur");
        exit;
    }
    // Trouver un service dans un garage
    $services = findServiceGarageById($garage);
    // Trouver un chef dans un garage
    $chef = findChefServiceGarageById($garage);
    // Affiche un employée dans un garage
    $employee = findEmployeeChefGarageById($garage);
    // var_dump($equipes);die;
    require_once ROOT . "/views/layouts/header.php"; 
    require_once ROOT . "/views/garage.php";
    require_once ROOT . "/views/layouts/footer.php";
}