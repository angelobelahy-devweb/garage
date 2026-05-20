<?php
require_once ROOT . '/app/models/user.php';

function aboutController() {

    $title = 'about';
    $garages = findGaragesAll();
    $garage_count = garageCount();
    require_once ROOT . "/views/layouts/header.php"; 
    require_once ROOT . "/views/about.php";
    require_once ROOT . "/views/layouts/footer.php";

}