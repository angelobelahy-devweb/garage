<?php
require_once ROOT . '/app/models/admin/utilisateur.php';
require_once ROOT . '/app/models/admin/garage.php';
require_once ROOT . '/app/models/admin/shop.php';


function adminDashboardController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) 
    {
        header('Location: /?url=login');
        exit;
    }

    $title = "Admin Dashboard";
    // Compter les nombres d'utilisateurs
    $user_count = userCount();
    // Compter les nombres d'admin
    $admin_count = adminCount();
    // Compter les nombres de garages
    $garage_count = garageCount();
    // Compter les nombres de chefs
    $chef_count = chefCount();
    // Compter les nombres d'employée
    $employee_count = employeeCount();
    // Compter les nombres des services
    $service_count = serviceCount();
    // Compter les nombres d'utilisateurs en ligne
    $user_actif = findUserByStatut();

    // TOUT LES UTILISATEURS
    $user_all_limit = selectUserAllWithLimit();

    // TOUT LES PRODUITS (izy)
    $produit_all_limit = adminFindProduitsWithLimit();

    // $garages = selectGarageAllWithLimit();
    $garages = findGaragesAllWithLimit();

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/dashboard.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}

// Supprimer un utilisateur
function adminDelete() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    $id = (int) $_POST['id'];
    if (isset($_POST['supprime_user'])) {
        
        $ancienne_image = findAncienneImage('photo', 'users', $id);
        // Supprimer l'ancienne image si elle existe
        if (isset($ancienne_image) && $ancienne_image != 'profil-default.png') {
            unlink(ROOT . '/public/uploads/image/profil/' . $ancienne_image); // Supprimer l'ancienne image
        }
        adminDeleteUserById($id);

        $_SESSION['delete'] = "<i class='fas fa-check-circle'></i>&nbsp;&nbsp; Votre suppression a été un succes";

        // 🔥 rester sur la page actuelle
        header('Location: /?url=admin/utilisateur');
        // header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
    
}
