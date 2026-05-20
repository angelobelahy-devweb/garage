<?php


// require_once ROOT . '/app/models/admin/category.php';
    require_once ROOT . '/app/models/admin/garage.php';
    require_once ROOT . '/app/models/admin/shop.php';

function info_categoryController() {

    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Add Produit";
   
    $garages = findGaragesAll();

    $categories = adminFindCategoryShopAll();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $valid = true;
        $error = [];

        // Nettoyage
        $titre = ucfirst(trim(htmlspecialchars($_POST['titre']))) ?? '';
        $prix = trim(htmlspecialchars((int)$_POST['prix'])) ?? '';
        $qtt = isset($_POST['qtt']) ? (int) $_POST['qtt'] : '';
        $category = isset($_POST['category']) ? (int) $_POST['category'] : '';
        $garage = isset($_POST['garage']) ? (int) $_POST['garage'] : '';
        $picture = $_FILES['picture'];
        
        $etat = $_POST['etat'] ?? '';
        $description = ucfirst(trim(htmlspecialchars($_POST['description']))) ?? '';
        $utilisation = ucfirst(trim(htmlspecialchars($_POST['utilisation']))) ?? '';
        $cara = ucfirst(trim(htmlspecialchars($_POST['cara']))) ?? '';
        $comp = ucfirst(trim(htmlspecialchars($_POST['comp']))) ?? '';

        $verif_etat = ['occasion' , 'neuf'];

        // Vérifie si un titre existe déjà dans un garage
        $verif = adminFindProduitShopExist($garage, $titre, $category);

        // Vérifie si un catégorie est valid
        $verif_category = ifCategoryShopExist($category);
        // Vérifie si un garage est valid
        $verif_garage = verifGarageById($garage);


        // Vérifier champs vides
        if (empty($titre) || 
            empty($prix) || 
            empty($picture['name']) ||
            empty($etat) ||
            empty($description) ||
            empty($utilisation) ||
            empty($cara) ||
            empty($comp)
        ) {
            $valid = false;
            $error['full'] = 'Veuillez completez tout les champs';
        } 
        
        // Vérification de la longueur de la description
        if (strlen($titre) > 18) {
            $valid = false;
            $error['full'] = "Votre titre ne doit pas dépasser 18 caractere";
        }
        // Vérification de la longueur de la description
        if (strlen($description) > 400) {
            $valid = false;
            $error['full'] = "Votre description ne doit pas dépasser 400 caractere";
        }
        // Vérification de la longueur de la utilisation
        if (strlen($utilisation) > 400) {
            $valid = false;
            $error['full'] = "Votre utilisation ne doit pas dépasser 400 caractere";
        }
        // Vérification de la longueur de la caractéristique
        if (strlen($cara) > 400) {
            $valid = false;
            $error['full'] = "Votre caractéristique ne doit pas dépasser 400 caractere";
        }
        // Vérification de la longueur de la compatibilité
        if (strlen($comp) > 400) {
            $valid = false;
            $error['full'] = "Votre compatibilité ne doit pas dépasser 400 caractere";
        }

        if ($verif != false) {
            $valid = false;
            $error['full'] = 'Ce produit existe déjà dans ce garage';
        } 

        // Vérifie si un catégorie est valid
        if (!$verif_category) {
            $valid = false;
            $error['full'] = 'Ce category est vide';
        } 
        // Vérifie si un garage est valid
        if (!$verif_garage) {
            $valid = false;
            $error['full'] = 'Ce garage est vide';
        } 

        if (!empty($etat)) {
            if (!in_array($etat, $verif_etat)) {
                $valid = false;
                $error['full'] = 'Veuillez entrez un état valid';
            }
        } 
        // Vérification de l'image
        $tailleMax = 2 * 1024 * 1024;
        if (!empty($picture['name'])) {
            $extension_valid = ['jpg', 'jpeg', 'png'];
            // Récupération infos image
            $path_image = pathinfo($picture['name']);
            $extension_image = strtolower($path_image['extension']);
            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['full'] = 'Extension invalide (jpg/jpeg/png)';
            } 
            elseif ($picture['size'] > $tailleMax) {
                $valid = false;
                $error['full'] = "La taille de l'image est trop volumineux";
            }
        }


        // Si tout est bon
        if ($valid) {
                $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
                $chemin = ROOT . '/public/uploads/image/shop/' . $nom_image;

                move_uploaded_file($picture['tmp_name'], $chemin);
                // Ici tu mets la requête SQL INSERT
                adminInsertProduitShop($garage, 
                                    $category, 
                                    $titre, 
                                    $description, 
                                    $etat, 
                                    $cara, 
                                    $comp, 
                                    $utilisation, 
                                    $prix, 
                                    $nom_image, 
                                    $qtt);
                $error['create'] = 'Insertion de produit réussi ';
            
        }
    }

     

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/shop/info_category.php';
    require_once ROOT . '/views/admin/layouts/footer.php';

}
function voirProduitController() {

    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Produit";

    // Récupérer les garages et catégories pour afficher dans les filtres
    $garages = findGaragesAll();

    
    // Nombre de produit dans un garage
    $nbr_produit_garage = totalProduitInGarage();
    // Nombre de produit en rupture dans chaque garage
    $produit_rupture = totalProduitRupture();
    $categories = adminFindCategoryShopAll();
   
    // Récupérer les filtres de la requête GET
    $garage_id = isset($_GET['garage_id']) ? $_GET['garage_id'] : 'all';
    $quantite_id = isset($_GET['quantite_id']) ? $_GET['quantite_id'] : 'all';
    // Nombre de produit
    $nbr_produit = totalProduitAdmin($garage_id, $quantite_id);
    $limit = 10;
    // Page actuelle 
    $page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
    // Offset
    $offset = ($page - 1) * $limit;
    $totalPages = ceil($nbr_produit / $limit);

    // Affiche tout les chefs avec pagination
    $all_produits = getProduitsADMIN($garage_id, $quantite_id, $limit, $offset);
    
    // Récuperer un garage
    $garage = findGarageById($garage_id);
    $qtt = findProduitShopQttById($quantite_id);

    if (!$garage && $garage_id != 'all') {
        header('Location: /?url=admin/info_category');
        exit;
    }
    if (!$qtt && $quantite_id != 'all' && $quantite_id != 'stock' && $quantite_id != 'rupture') {
        header('Location: /?url=admin/info_category');
        exit;
    }
    


     

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/shop/voir_produit.php';
    require_once ROOT . '/views/admin/layouts/footer.php';

    unset($_SESSION['delete-produit']);

}

// Voir un seule produit
function ProduitController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Voir Produit";

    // Vérifie que l'ID du produit est passé dans l'URL
    $id = isset($_GET['id']) ? (int)$_GET['id'] : '';

    // Récupérer le produit avec l'ID
    $produit = getProduitById($id);

    

    if (!$produit) {
        // Si le produit n'existe pas, afficher un message d'erreur
        header('Location: /?url=admin/info_category');
        exit;
    }

    // Afficher les détails du produit
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/shop/produit.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}
// Modifier un produit
function modifierProduitController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Modifier Produit";

    $garages = findGaragesAll();

    $categories = adminFindCategoryShopAll();

    // Vérifie que l'ID du produit est passé dans l'URL
    $id = isset($_GET['id']) ? (int)$_GET['id'] : '';

    // Récupérer le produit avec l'ID
    $produit = getProduitById($id);

    if (!$produit) {
        header('Location: /?url=admin/info_category');
        exit;
    }

    if (isset($_POST['btn-info'])) {
        $valid = true;
        $error = [];

        // Nettoyage
        $titre = ucfirst(trim(htmlspecialchars($_POST['titre']))) ?? '';
        $prix = trim(htmlspecialchars($_POST['prix'])) ?? '';
        $qtt = isset($_POST['qtt']) ? (int) $_POST['qtt'] : '';
        $category = isset($_POST['category']) ? (int) $_POST['category'] : '';
        $garage = isset($_POST['garage']) ? (int) $_POST['garage'] : '';
        
        $etat = $_POST['etat'] ?? '';
        $description = ucfirst(trim(htmlspecialchars($_POST['description']))) ?? '';
        $utilisation = ucfirst(trim(htmlspecialchars($_POST['utilisation']))) ?? '';
        $cara = ucfirst(trim(htmlspecialchars($_POST['cara']))) ?? '';
        $comp = ucfirst(trim(htmlspecialchars($_POST['comp']))) ?? '';

        $verif_etat = ['occasion' , 'neuf'];

        // Vérifie si un titre existe déjà dans un garage

        // Vérifie si un catégorie est valid
        $verif_category = ifCategoryShopExist($category);
        // Vérifie si un garage est valid
        $verif_garage = verifGarageById($garage);
        // var_dump($verif);die;


        // Vérifier champs vides
        if (empty($titre) || 
            empty($prix) || 
            empty($etat) ||
            empty($description) ||
            empty($utilisation) ||
            empty($qtt) ||
            empty($cara) ||
            empty($comp)
        ) {
            $valid = false;
            $error['full'] = 'Veuillez completez tout les champs';
        } 
        
        // Vérification de la longueur de la description
        elseif (strlen($titre) > 18) {
            $valid = false;
            $error['full'] = "Votre titre ne doit pas dépasser 18 caractere";
        }
        // Vérification de la longueur de la description
        elseif (strlen($description) > 400) {
            $valid = false;
            $error['full'] = "Votre description ne doit pas dépasser 400 caractere";
        }
        // Vérification de la longueur de la utilisation
        elseif (strlen($utilisation) > 400) {
            $valid = false;
            $error['full'] = "Votre utilisation ne doit pas dépasser 400 caractere";
        }
        // Vérification de la longueur de la caractéristique
        elseif (strlen($cara) > 400) {
            $valid = false;
            $error['full'] = "Votre caractéristique ne doit pas dépasser 400 caractere";
        }
        // Vérification de la longueur de la compatibilité
        elseif (strlen($comp) > 400) {
            $valid = false;
            $error['full'] = "Votre compatibilité ne doit pas dépasser 400 caractere";
        }
        elseif ($qtt <= 0) {
            $valid = false;
            $error['full'] = "La quantité doit être supérieur à 0";
        }


        // Vérifie si un catégorie est valid
        elseif (!$verif_category) {
            $valid = false;
            $error['full'] = 'Ce category est vide';
        } 
        // Vérifie si un garage est valid
        elseif (!$verif_garage) {
            $valid = false;
            $error['full'] = 'Ce garage est vide';
        } 

        elseif (!empty($etat)) {
            if (!in_array($etat, $verif_etat)) {
                $valid = false;
                $error['full'] = 'Veuillez entrez un état valid';
            }
        } 


        // Si tout est bon
        if ($valid) {
                // Ici tu mets la requête SQL INSERT
                updateProduitShop($garage, 
                                    $category, 
                                    $titre, 
                                    $description, 
                                    $etat, 
                                    $cara, 
                                    $comp, 
                                    $utilisation, 
                                    $prix, 
                                    $qtt,
                                    $produit->id);
                $_SESSION['create-info'] = 'Insertion de produit réussi ';
                header('Location: /?url=admin/modify-produit&id='.$id);
                exit;
            
        }
    }

    // Modifier image du produit
    if (isset($_POST['btn-image'])) {
        $valid = true;
        $error = [];
        $photo = $_FILES['picture'];

        
        if (!empty($photo['name'])) {
            $extension_valid = ['jpg', 'jpeg', 'png'];

            // Récupération infos image
            $path_image = pathinfo($photo['name']);
            $extension_image = strtolower($path_image['extension']);

            $tailleMax = 2 * 480 * 480;

            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['image'] = 'Extension invalide (jpg/jpeg/png)';
            }
            elseif ($photo['size'] > $tailleMax) {
                $valid = false;
                $error['image'] = "La taille de l'image est trop volumineux";
            }
        } else {
            $valid = false;
            $error['image'] = 'Veuillez selectionnez une image';
        }
        
        // Si tout est bon
  
        if ($valid) {
            // Récupérer le nom de l'ancienne image du produit
            $ancienne_image = findAncienneImage('picture', 'produit_shop', $id);
            // Supprimer l'ancienne image si elle existe
            if (isset($ancienne_image) && $ancienne_image != 'profil-default.png') {
                unlink(ROOT . '/public/uploads/image/shop/' . $ancienne_image); // Supprimer l'ancienne image
            }

            $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
            $chemin = ROOT . '/public/uploads/image/shop/' . $nom_image;
            move_uploaded_file($photo['tmp_name'], $chemin);
            updateImageProduit($id, $nom_image);
            $_SESSION['create-image'] = 'Insertion d\'image du produit réussi ';
            header('Location: /?url=admin/modify-produit&id='.$id);
            exit;
        }

    }

    
    // Afficher les détails du produit
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/shop/modifier_produit.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create-info']);
    unset($_SESSION['create-image']);
}

// SUPPRIMER UN PRODUIT
function adminDeleteProduit() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $id = (int) $_POST['id'];
    
    // Récupérer le nom de l'ancienne image de l'utilisateur
    $ancienne_image = findAncienneImage('picture', 'produit_shop', $id);
    // Supprimer l'ancienne image si elle existe
    if (isset($ancienne_image)) {
        unlink(ROOT . '/public/uploads/image/shop/' . $ancienne_image); // Supprimer l'ancienne image
    }


    deleteProduit($id);
    $_SESSION['delete-produit'] = "Votre suppression a été un succes";
    // 🔥 rester sur la page actuelle
    header('Location: /?url=admin/info_category');
    exit;
}
