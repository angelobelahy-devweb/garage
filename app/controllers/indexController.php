<?php
require_once ROOT . '/app/models/user.php';
require_once ROOT . '/app/models/avis.php';
function indexController() {
    $title = 'index';
    $avis_clients = findAllAvis();
    if (isset($_SESSION['user'])) {
        $user_one = findUserById( $_SESSION['user']['id']);
    } elseif (isset($_SESSION['admin'])) {
        $user_one = findUserById( $_SESSION['admin']['id']);
    }

    $garages = findGaragesAll();
    $garage_count = garageCount();
    require_once ROOT . "/views/layouts/header.php"; 
    require_once ROOT . "/views/index.php";
    require_once ROOT . "/views/layouts/footer.php";
}
function mentionsLegalesController() {
    require_once ROOT . '/include/number.php';
    require_once ROOT . '/app/models/parameter.php';
    require_once ROOT . '/app/models/admin/garage.php';
    $nos_services = userListServiceType();
    $info_site = userSelectInfoServiceClient();
    $service_client = userSelectServiceClientInSite();
    $garages = findGaragesAll();

    $garage = nomGarage();

    $garage_count = garageCount();

    $heures = footerTimeGarageAll();
    require_once ROOT . "/views/mention.php";
}

