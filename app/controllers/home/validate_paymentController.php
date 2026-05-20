<?php
function validate_paymentController() {

    
    $title = 'confirmation';
    // Exemple : commande validée
    // Vide le panier
    require_once ROOT . "/views/layouts/header.php";
    require_once ROOT . "/views/shop/confirmed.php";
    require_once ROOT . "/views/layouts/footer.php";
    
    
    
    unset($_SESSION["success"]);
}
