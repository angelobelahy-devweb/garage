<?php
require_once ROOT . '/app/models/avis.php';

function avisController() {
    $title = "avis client";
   
    $avis_clients = findAllAvis();
    require_once ROOT . "/views/layouts/header.php";
    require_once ROOT . "/views/avis/client.php";
    require_once ROOT . "/views/layouts/footer.php";

}