<?php
require_once ROOT . '/app/models/avis.php';
function donnezavisController() {
    //  Sécurité
    if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Donnez votre avis";
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $message = trim(htmlspecialchars($_POST['message']));
        $star = $_POST['star'] ?? '';
        $error = [];
        $valid = (bool) true;
        if (empty($message) ||
            empty($star)) {
            $valid = false;
            $error['full'] = 'Veuillez completer tout les champs';
        }
        if (strlen($message) > 40) {
            $valid = false;
            $error['full'] = 'Votre texte ne doit pas dépasser le 40 caractère';
        }
        if (!empty($star)) {
            $star_tab = [1, 2, 3, 4, 5];
            if (!in_array($star, $star_tab)) {
                $valid = false;
                $error['full'] = 'Veuillez entrer des étoiles valid';
            }
        }
        
        
        if ($valid) {
            insertAvisClient($_SESSION['user']['id'], $message, $star);
            $error['succes'] = 'Votre avis a été envoyez avec succes';
        }
    }
    require_once ROOT . "/views/layouts/header.php";
    require_once ROOT . "/views/avis/avis.php";
    require_once ROOT . "/views/layouts/footer.php";

}