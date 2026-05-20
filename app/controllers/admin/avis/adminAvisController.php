<?php
require_once ROOT . '/app/models/admin/utilisateur.php';

function adminAvisController()
{
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    $title = "Admin Avis";

    // Statistiques
    $avis_count  = adminAvisCount();

    // Pagination
    $limit = 10;
    // Priorité à la recherche par numéro de page
    if (isset($_GET['nbr_page']) && is_numeric($_GET['nbr_page']) && $_GET['nbr_page'] > 0) {
        $page = (int) $_GET['nbr_page'];
    } else {
        $page = isset($_GET['page']) && $_GET['page'] > 0
            ? (int) $_GET['page']
            : 1;
    }

    // Nombre total d'utilisateurs selon filtre
    $totalPages = max(1, ceil($avis_count / $limit));

    // Sécurisation du numéro de page
    if ($page > $totalPages) {
        $page = $totalPages;
    }

    if ($page < 1) {
        $page = 1;
    }

    // Offset SQL
    $offset = ($page - 1) * $limit;

    //Récupération des utilisateurs (pagination + filtre)
    $user_all = adminFindAllAvis($limit, $offset);

    // Chargement des vues
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/avis/avis.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['delete-avis']);
}

function adminVoirAvisController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Voir Avis";
    $id = (int) $_GET['id'];
    $user_one = adminfindAvisById($id);
    
    if (isset($_POST['affiche_avis'])) {
        if ($user_one->is_display == '1') {
            afficheAvis(0, $user_one->id);
            header("Location: /?url=admin/voir-avis&id=$user_one->id");
        } else {
            afficheAvis(1, $user_one->id);
            header("Location: /?url=admin/voir-avis&id=$user_one->id");

        }
    }
    if ($user_one->id == false) {
        header('Location: /?url=admin/avis');
        exit;
    }
    
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/avis/voir_avis.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['delete-avis']);
}
// Supprimer un avis
function adminDeleteAvis() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $id = (int) $_POST['id'];
    if (isset($_POST['supprime_avis'])) {
        adminDeleteAvisById($id);
        $_SESSION['delete-avis'] = "Votre suppression a été un succes";
        // rester sur la page actuelle
        header('Location: /?url=admin/avis');
        exit;
    }
}

