<?php
    require_once ROOT . '/app/models/admin/garage.php';
    require_once ROOT . '/app/models/admin/shop.php';

function indexAdminController()
{
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = 'Admin Shop';
     // Nombre de category
    $nbr_category = countCategoryAdmin();
     // Nombre de produit
    $nbr_produit = countProduitAdmin();
    // Nombre de commande en attente
    $commande_attente = adminCountEnAttenteCommande();
    // Nombre de commande confirmer
    $commande_confirme = adminCountConfirmeCommande();
    // Nombre de commande annuler
    $commande_annule = adminCountAnnuleCommande();

    $garages = findGaragesAll();

    require_once ROOT . "/views/admin/layouts/header.php";
    require_once ROOT . "/views/admin/shop/index.php";
    require_once ROOT . "/views/admin/layouts/footer.php";
}
// Liste des commandes
function adminCommandeController()
{
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = 'Admin Commande';

    $id = $_GET['garage'] ?? null;

    if (!$id) {
        header("Location: /?url=admin/shop");
        exit;
    }
    $verif_garage = verifGarageById($id);

    if (!$verif_garage) {
        header("Location: /?url=admin/shop");
        exit;
    }
    

    // Le nombre de commande dans un garage
    $count_commande = adminCountCommandeById($id);

    $limit = 10;
    // Page actuelle 
    $page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
    // Offset
    $offset = ($page - 1) * $limit;
    $totalPages = ceil($count_commande / $limit);
    $commande_all = getAllCommandeAdmin($id, $limit, $offset);

    $commande_garage_id = getAllCommandeByGarageAdmin($id);

    // Si aucune commande n'est trouvée, on passe une variable à la vue
    $no_commande = empty($commande_all);
    
    require_once ROOT . "/views/admin/layouts/header.php";
    require_once ROOT . "/views/admin/shop/commande.php";
    require_once ROOT . "/views/admin/layouts/footer.php";
    unset($_SESSION['delete-commande']);
}
// Voir un seule commande
function adminVoirCommandeController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Voir Commande";

    // Vérifie que l'ID de la commande est passé dans l'URL
    $commande_id = isset($_GET['id']) ? (int) $_GET['id'] : null;
    
    // Si l'ID est manquant, rediriger
    if (!$commande_id) {
        header("Location: /?url=admin/shop");
        exit;
    }

    // Rechercher les détails de la commande à partir de l'ID
    $commande = voirAllCommandeByGarageAdmin($commande_id); // Remarque : on passe $commande_id ici
    // Calcul des quantité des produits
    
    // Si la commande n'existe pas, rediriger
    if (!$commande) {
        header("Location: /?url=admin/shop");
        exit;
    }

    if (isset($_POST['confirme_commande'])) {
        if ($commande->statut == 'en attente' || $commande->statut == 'annuler') {
            confirmeCommande('confirmer', $commande->id);
            $quantite_total = $commande->quantite_produit - $commande->quantite;
            updateQuantiteProduit($quantite_total, $commande->produit_id);
            header("Location: /?url=admin/voir-commande&id=$commande->id");
        } else {
            confirmeCommande('annuler', $commande->id);
            header("Location: /?url=admin/voir-commande&id=$commande->id");
        }
    } elseif (isset($_POST['annule_commande'])) {
        confirmeCommande('annuler', $commande->id);
        $quantite_total = $commande->quantite_produit + $commande->quantite;
        updateQuantiteProduit($quantite_total, $commande->produit_id);
        header("Location: /?url=admin/voir-commande&id=$commande->id");
    }

    // Afficher les détails de la commande
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/shop/voir_commande.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}

// SUPPRIMER UN COMMANDE
function adminDeleteCommande() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $id = (int) $_POST['id'];


    // Récupérer le nom de l'ancienne image de l'utilisateur
    $capture = getAncienneImageCapture($id);
    // Supprimer l'ancienne image si elle existe
    if ($capture) {
        $chemin_capture = ROOT . '/public/uploads/image/capture/' . $capture;
        if (file_exists($chemin_capture)) {
            unlink($chemin_capture); // Supprimer l'ancienne image
        }
    }
    $cin = getAncienneImageCIN($id);

    if ($cin) {
        $chemin_cin = ROOT . '/public/uploads/image/cin/' . $cin;
        if (file_exists($chemin_cin)) {
            unlink($chemin_cin); // Supprimer l'ancienne image
        }
    }
    deleteCommandeShop($id);
    $_SESSION['delete-commande'] = "Votre suppression a été un succes";
    // 🔥 rester sur la page actuelle
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}