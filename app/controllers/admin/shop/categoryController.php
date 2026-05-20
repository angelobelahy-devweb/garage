<?php


// require_once ROOT . '/app/models/admin/category.php';
    require_once ROOT . '/app/models/admin/garage.php';
    require_once ROOT . '/app/models/admin/shop.php';

function categoryController() {

    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $garages = findGaragesAll();

    $title = "Admin Add Category";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        extract($_POST);
        $valid = true;
        $error = [];

        // Nettoyage
        $nom = strtoupper(trim(htmlspecialchars($nom))) ?? '';

        $verif = adminFindCategoryShopExist($nom);

        // Vérifier champs vides
        if (empty($nom)) {
            $valid = false;
            $error['full'] = 'Ce champs ne peux pas être vide';
        }
        if (strlen($nom) > 20) {
            $valid = false;
            $error['full'] = "Le nom est trop long. Maximum 20 charactere";
        }
        
        if ($verif != false) {
            $valid = false;
            $error['full'] = 'Ce category existe déjà';
        }
        // var_dump($verif);die;

        // Si tout est bon
        if ($valid) {

            // Ici tu mets la requête SQL INSERT
            adminInsertCategoryShop($nom);
            $error['create'] = 'Insertion réussi ';
        }
    }

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/shop/category.php';
    require_once ROOT . '/views/admin/layouts/footer.php';

}
// VOIR CATEGORIE
function VoirCategoryController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    $title = "Admin Voir Category";

    $category_garage = findCategoryGarageAdmin();
    $nbr_category_garage = totalCategoryInGarage();

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/shop/voir_category.php';
    require_once ROOT . '/views/admin/layouts/footer.php';

    unset($_SESSION['delete-category']);

}
// Modifier un category
function ModifierCategoryController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    $id = isset($_GET['category']) ? (int) $_GET['category'] : '';
    $title = "Admin Modifier Category";

    $category = RecupCategoryShopById($id);

    if (!$category) {
        header('Location: /?url=admin/voir-category');
        exit;
    }

    if (isset($_POST['btn-category'])) {
        $valid = (bool) true;
        $error = [];

        $nom = strtoupper(trim(htmlspecialchars($_POST['nom']))) ?? '';

        if ($category->nom != $nom) {
            $verif = adminFindCategoryShopExist($nom);
        }

        if (empty($nom)) {
            $valid = false;
            $error['full'] = "Veuillez remplir le champs";
        }
        if (strlen($nom) > 20) {
            $valid = false;
            $error['full'] = "Le nom est trop long. Maximum 20 charactere";
        }

        elseif (isset($verif) && $verif != false) {
            $valid = false;
            $error['full'] = "Desolé ce category exist déjà";
        }

        if ($valid) {
            updateCategoryShop($id, $nom);
            $_SESSION['create'] = "Votre modification a été réussi";
            header('Location: /?url=admin/modify-category&category='.$id);
            exit;
        }

    }

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/shop/modifier_category.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);

}

// SUPPRIMER UN CATEGORIE
function adminDeleteCategory() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $id = (int) $_POST['id'];
    // Récupérer le nom de l'ancienne image de l'utilisateur
    $ancienne_image = getAncienneImageProduit($id);
    // Supprimer l'ancienne image si elle existe
    if ($ancienne_image) {
        $ancien_chemin = ROOT . '/public/uploads/image/shop/' . $ancienne_image;
        if (file_exists($ancien_chemin)) {
            unlink($ancien_chemin); // Supprimer l'ancienne image
        }
    }
    deleteCategoryProduit($id);
    $_SESSION['delete-category'] = "Votre suppression a été un succes";
    // 🔥 rester sur la page actuelle
    header('Location: /?url=admin/voir-category');
    exit;
}