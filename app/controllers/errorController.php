<?php

function errorController() {
    $title = 'erreur 404';
    require_once ROOT . "/views/layouts/header.php"; 
    require_once ROOT . "/views/error.php";
    require_once ROOT . "/views/layouts/footer.php"; 

}