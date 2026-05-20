<?php

require_once ROOT . '/app/models/admin/shop.php';
require_once ROOT . '/app/models/admin/garage.php';

// SHOP

// 1

function shopController() {
    if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    $title = 'shop';

    $categories   = adminFindCategoryShopAll();
    $user_garages = findGaragesAll();

    if (isset($_GET['search'])) {

        $category  = $_GET['category'] ?? 'all';
        $garage  = $_GET['garage'] ?? 'all';
        $filtre  = $_GET['filtre'] ?? NULL;
        $produits = findAllProduitWithFiltre($category, $garage, $filtre);
        // Trouver un garage
        $g = findGarageById($garage);
        // Category_shop by id
        $c = findCategoryShopById($category);
        $filtre_verif = ['prix_decroissant', 'prix_croissant', 'nom_alpha'];
        // Sécurité
        if (!$g && $garage != 'all' || 
            !$c && $category != 'all' ||
            isset($filtre) && !in_array($filtre, $filtre_verif) 
        ) {
            header("Location: /?url=erreur");
            exit;
        }
       
    } else {
        $produits = findAllProduit();
    }
    
    $cartCount = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $c) {
            $cartCount += $c['qty'];
        }
    }

    

    require ROOT . "/views/layouts/header.php";
    require ROOT . "/views/shop/vente.php";
    require ROOT . "/views/layouts/footer.php";
    // unset($_SESSION['cart']);
}
function voirPieceController() {
    // Sécurité
    if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = 'voir piece';
    $id = (int)$_GET['id'];
    $produit = getProduitById($id);
    // Tout les garages
    // $garages = userFindAllGarages();

    if (!$produit) {
        header("Location: /?url=shop");
        exit;
    }
    require ROOT . "/views/layouts/header.php";
    require ROOT . "/views/shop/voir_piece.php";
    require ROOT . "/views/layouts/footer.php";
}
// 2 AJOUT AU PANIER 

function addToCartController() {
    $id = (int)$_GET['id'];
    $product = getProduitById($id);

    if (!$product) {
        header("Location: /?url=shop");
        exit;
    }

    if (isset($_SESSION['cart'][$id])) {
        header("Location: /?url=shop");
        exit;
    }

    $_SESSION['cart'][$id] = [
        'id'      => $product->id,
        'title'   => $product->nom,
        'price'   => $product->price,
        'picture' => $product->picture,
        'garage' => $product->location,
        'garage_id' => $product->garage_id,
        'quantite' => $product->quantite,
        'qty'     => 1
    ];

    header("Location: /?url=shop");
    exit;
}
    //  AUGMENTER QUANTITÉ

function cartIncreaseController() {
    $id = intval($_GET['id']);
    
    // Récupérer le produit à partir de la base de données
    $product = getQuantiteProduit($id);
    
    // Vérifier si le produit existe
    if (!$product) {
        header("Location: /?url=shop");
        exit;
    }
    // Vérifier si la quantité dans le panier dépasse celle disponible en stock
    if (isset($_SESSION['cart'][$id]) && $_SESSION['cart'][$id]['qty'] < $product->quantite) {
        $_SESSION['cart'][$id]['qty']++;
    } 
    else {
        // Si la quantité demandée est supérieure à celle en stock, afficher un message d'erreur
        echo "<script>alert('Désolé, il n\'y a pas assez de stock disponible pour ce produit.'); window.location='/?url=shop';</script>";
        exit;
    }
    
    // Rediriger vers la page de shop
    header("Location: /?url=shop");
    exit;
}
//  DIMINUER QUANTITÉ
function cartDecreaseController() {
    $id = intval($_GET['id']);

    // Si la quantité est supérieure à 1, la réduire
    if (isset($_SESSION['cart'][$id]) && $_SESSION['cart'][$id]['qty'] > 1) {
        $_SESSION['cart'][$id]['qty']--;
    } 
    else {
        // Sinon, supprimer l'élément du panier
        unset($_SESSION['cart'][$id]);
    }

    // Rediriger vers la page de shop
    header("Location: /?url=shop");
    exit;
}
    //  SUPPRIMER PRODUIT
function cartRemoveController() {
    $id = intval($_GET['id']);

    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }

    header("Location: /?url=shop");
    exit;
}
//  VIDER PANIER
function clearCartController() {
    unset($_SESSION['cart']);
    header("Location: /?url=shop");
    exit;
}
//  AFFICHER CHECKOUT
function checkoutController() {
    //  Sécurité
    if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = 'checkout';
    if (empty($_SESSION['cart'])) {
        header("Location: /?url=shop");
        exit;
    }

    $cart = $_SESSION['cart'];
    $total = 0;
    foreach ($cart as $item) {
        $total += $item["price"] * $item["qty"];
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $valid = true;
        $error = [];

        // Récupération sécurisée
        $nom = ucfirst(htmlspecialchars(trim($_POST['nom'] ?? '')));
        $numero = htmlspecialchars(trim($_POST['numero'] ?? ''));
        $methode = $_POST['methode_paiement'] ?? '';

        $capture = $_FILES['capture'] ?? null;
        $cin     = $_FILES['cin'] ?? null;

        
        // Vérification du numéro de téléphone
        $valid_phone = ['032', '033', '034', '038'];
        $verif_phone = substr($numero, 0, 3);
        
        

        // Vérification champs vides
        if (empty($nom) || empty($numero) 
            || empty($capture['name']) || empty($cin['name'])) {
            
            $valid = false;
            $error['full'] = "Veuillez compléter tous les champs.";
        }

        

        // Vérification du nom
        elseif (!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/", $nom)) {
            $valid = false;
            $error['full'] = "Votre nom n'est pas valide";
        }
        elseif (strlen($nom) > 20) {
            $valid = false;
            $error['full'] = "Votre nom est trop long";
        }

        // Vérification du numéro de téléphone
        elseif (
            !in_array($verif_phone, $valid_phone) || 
            strlen($numero) > 10 || 
            strlen($numero) < 10 || 
            is_numeric($numero) == false
        ) {
            $valid = false;
            $error['full'] = 'Votre numéro n\'est pas valid';
        }
        // Vérif méthode de paiement ENUM
        elseif (!in_array($methode, ['telma','orange','airtel'])) {
            $valid = false;
            $error['full'] = "Veuillez choisir une méthode de paiement valide.";
        }
        // CAPTURE
        elseif (!empty($capture['name']) && !empty($cin['name'])) {
            $extension_valid_capture = ['jpg', 'jpeg', 'png'];

            // Récupération infos image
            $path_capture = pathinfo($capture['name']);
            $extension_capture = strtolower($path_capture['extension']);

            $tailleMaxCapture = 2 * 1024 * 1024;
            if (!in_array($extension_capture, $extension_valid_capture)) {
                $valid = false;
                $error['full'] = 'Extension du capture de paiement invalide (jpg/jpeg/png)';
            }
            elseif ($capture['size'] > $tailleMaxCapture) {
                $valid = false;
                $error['full'] = "La taille de l'image est trop volumineux";
            }
                
            // CIN
            $extension_valid_cin = ['jpg', 'jpeg', 'png'];
            // Récupération infos image
            $path_cin = pathinfo($cin['name']);
            $extension_cin = strtolower($path_cin['extension']);
            $tailleMaxCin = 2 * 1024 * 1024;
            if (!in_array($extension_cin, $extension_valid_cin)) {
                $valid = false;
                $error['full'] = 'Extension du CIN invalide (jpg/jpeg/png)';
            }
            elseif ($cin['size'] > $tailleMaxCin) {
                $valid = false;
                $error['full'] = "La taille de l'image est trop volumineux";
            }
        }
        // Vérification du méthode de paiement
        if ($verif_phone == "032" && $methode != "orange") {
            $valid = false;
            $error['full'] = "Veuillez choisir le méthode de paiement par Orange.";
        }
        if ($verif_phone == "033" && $methode != "airtel") {
            $valid = false;
            $error['full'] = "Veuillez choisir le méthode de paiement par Airtel.";
        }
        if ($verif_phone == "034" || $verif_phone == "038" && $methode != "telma") {
            $valid = false;
            $error['full'] = "Veuillez choisir le méthode de paiement par Mvola.";
        }
        

        // Si tout est OK
        if ($valid) {

 
            $nom_capture = rand() . "-" . $path_capture['filename'] . '.' . $extension_capture;
            $nom_cin = rand() . "-" . $path_cin['filename'] . '.' . $extension_cin;

            move_uploaded_file($capture["tmp_name"], ROOT . "/public/uploads/image/capture/" . $nom_capture);
            move_uploaded_file($cin["tmp_name"], ROOT . "/public/uploads/image/cin/" . $nom_cin);
            foreach ($_SESSION['cart'] as $item) {
                insertCommandeShop($_SESSION['user']['id'],
                    $item['garage_id'],
                    $item['id'],
                    $nom,
                    $numero,
                    $methode,
                    $nom_capture,
                    $nom_cin,
                    $item['qty'],
                    $item['price'] * $item['qty']);
            }

            $_SESSION["success"] = "Votre commande a été enregistrée. Vous allez bientôt recevoir une confirmation.";
            unset($_SESSION['cart']);
            header("Location: /?url=confirmed");
            exit;
        }
    }

    
    require ROOT . "/views/layouts/header.php";
    require ROOT . "/views/shop/checkout.php";
    require ROOT . "/views/layouts/footer.php";
}
// Voir commande des produits
function UserCommande() {
    if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    if (isset($_SESSION['admin'])) {
        header('Location: /?url=profil');
        exit;
    }
    $title = "Commande";

    $limit = 4;

    $count_commande = userCountCommande($_SESSION['user']['id']);

    $page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;

    $offset = ($page - 1) * $limit;

    $totalPages = ceil($count_commande / $limit);

    // All Rendez vous
    $all_commande = userAllCommande($_SESSION['user']['id'], $limit, $offset);

    require_once ROOT . '/views/layouts/header.php';
    require_once ROOT . '/views/shop/commande.php';
    require_once ROOT . '/views/layouts/footer.php';
}
// Voir un commande
function UserVoirCommande() {
    if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Voir commande";
    // Vérifie que l'ID de la commande est passé dans l'URL
    $commande_id = isset($_GET['id']) ? (int) $_GET['id'] : null;
    
    // Si l'ID est manquant, rediriger
    if (!$commande_id) {
        header("Location: /?url=admin/shop");
        exit;
    }

    // Rechercher les détails de la commande à partir de l'ID
    $commande = UserVoirAllCommandeByGarage($commande_id); // Remarque : on passe $commande_id ici
    // var_dump($commande->methode_paiement);die;
    // Si la commande n'existe pas, rediriger
    if (!$commande) {
        header("Location: /?url=admin/shop");
        exit;
    }

    require_once ROOT . '/views/layouts/header.php';
    require_once ROOT . '/views/shop/voir_commande.php';
    require_once ROOT . '/views/layouts/footer.php';
}

