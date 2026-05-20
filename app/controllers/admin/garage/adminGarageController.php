<?php
require_once ROOT . '/app/models/admin/garage.php';
require_once ROOT . '/app/models/admin/equipe.php';
require_once ROOT . '/app/models/parameter.php';
function adminAddGarageController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Add Garage";
    // nom d'un garage
    $nom_garage = nomGarage();
    // var_dump();die;
    // Recuperer tout les chefs
    $chefs_nom = recupChefAll();
    // Recuperer tout les services
    $service_types = recupServiceTypeAll();

    // Liste des services
    // $list_services = findServiceByIdGarage();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $valid = true;
        $error = [];

        // Nettoyage
        $nom = trim(ucfirst(htmlspecialchars($_POST['nom'])));
        $location = trim(ucfirst(htmlspecialchars($_POST['location'])));
        $latitude = trim(ucfirst(htmlspecialchars($_POST['latitude'])));
        $longitude = trim(ucfirst(htmlspecialchars($_POST['longitude'])));
        $phone = trim(htmlspecialchars($_POST['phone']));
        $services = $_POST['services'] ?? '';
        $chef = $_POST['chef'] ?? '';
        $image = $_FILES['image'] ?? '';

        $chef_exist = ifChefGarageExist($chef);

        // VERIFIE SI UN NUMERO OU LOCATION OU NOM EXIST DANS GARAGE OU USERS
        $verif_garage = ifGarageExist($location, $phone);
        
        // Vérifie si un service type exist
        $verif_chef = findAllChefById($chef);
        // Vérification du numéro de téléphone
        $valid_phone = ['032', '033', '034', '038'];
        $verif_phone = substr($phone, 0, 3);
        // Nombre de garage
        $garage_count = garageCount();
        // Vérifier champs vides
        if (
            empty($nom) || 
            empty($location) ||
            empty($latitude) ||
            empty($longitude) ||
            empty($phone) ||
            empty($services) ||
            empty($chef)
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
        }
        elseif ($nom != $nom_garage->nom) {
            $valid = false;
            $error['full'] = 'Vas dans le formulaire de modification pour modifiez ce nom';
        }
        // Vérification du nom
        elseif (!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/", $nom)) {
            $valid = false;
            $error['full'] = "Votre nom n'est pas valide";
        }
        elseif (strlen($nom) > 20) {
            $valid = false;
            $error['full'] = "Votre nom est trop long (<=20)";
        }
        elseif (strlen($nom) < 4) {
            $valid = false;
            $error['full'] = "Votre nom est trop court (>=4)";
        }
        // Localisation
        elseif (strlen($location) > 20) {
            $valid = false;
            $error['full'] = "Votre localisation est trop long (<=20)";
        }
        elseif (strlen($location) < 4) {
            $valid = false;
            $error['full'] = "Votre localisation est trop court (<=4)";
        }
        // Vérifier champs vides
        elseif ($verif_chef == false) {
            $valid = false;
            $error['full'] = 'Ce chef n\'exist pas';
        } 

        elseif ($verif_garage) {
            if ($verif_garage->location === $location) {
                $valid = false;
                $error['full'] = 'Localisation du garage est déjà pris';
            } elseif ($verif_garage->phone === $phone) {
                $valid = false;
                $error['full'] = 'Ce numéro est déjà pris';
            }
        }
        
        elseif ($chef_exist == true) {
            $valid = false;
            $error['full'] = 'Ce chef est déjà pris dans un garage';
        }

        // Vérification du numéro de téléphone
        elseif (
            !in_array($verif_phone, $valid_phone) || 
            strlen($phone) > 10 || 
            strlen($phone) < 10 || 
            is_numeric($phone) == false
        ) {
            $valid = false;
            $error['full'] = 'Votre numéro n\'est pas valid';
        }
        elseif ($garage_count == 3) {
            $valid = false;
            $error['full'] = 'Désolé le nombre de garage est limité à trois';
        }
        

        if (!empty($image['name'])) {
            $extension_valid = ['jpg', 'jpeg', 'png'];

            // Récupération infos image
            $path_image = pathinfo($image['name']);
            $extension_image = strtolower($path_image['extension']);

            // Vérification de l'image
            $tailleMax = 2 * 1024 * 1024;

            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['full'] = 'Extension invalide (jpg/jpeg/png)';
            }
            elseif ($image['size'] > $tailleMax) {
                $valid = false;
                $error['full'] = "La taille de l'image est trop volumineux";
            }
        }

        // Si tout est bon
        if ($valid) {
            if (empty($image['name'])) {
                $nom_image = 'profil-default.png';
            } else {
                $nom_image = uniqid() . '-' . $path_image['filename'] . '.' . $extension_image;
                $chemin = ROOT . '/public/uploads/image/garage/' . $nom_image;
                move_uploaded_file($image['tmp_name'], $chemin);
            }
            
            $garage_id = insertGarage($nom, $location, $latitude, $longitude, $phone, $nom_image);
            foreach ($services as $key => $service_id) {
                insertGarageService(
                    $garage_id,
                    $service_id
                );
            }
            insertChefGarage($garage_id, $chef);

            // Ici tu mets la requête SQL INSERT
            $_SESSION['create'] = 'Votre garage a été ajouté avec succès';
        } 
    }

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/garage/add_garage.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
}
// Tout les garages
function adminGaragesController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Garages";
    $garage_count = garageCount();
    $garages = findGaragesAll();
    // Lieu du garage de ce site
    $info_site = userSelectInfoServiceClient();

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/garage/garages.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['succes-delete-garage']);
    unset($_SESSION['delete-garage']);
}


function deleteGarages() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    if (!isset($_POST['supprime_garage'])) {
        header('Location: /?url=admin/garages');
        exit;
    }
    // Nombre de garage
    $id = (int) $_POST['id'];
    $garage_count = garageCount();
    // Garage
    $user_one = adminFindGarageById($id);
    // Affiche un employée dans un garage (TEAMS)
    $employee = findEmployeeChefGarageById($user_one->id_garage);
    // Récuperer l'id du chef dans la table TEAMS
    $chef_id = findChefInGarage($user_one->id_garage);

    
    $ancienne_image = findAncienneImage('image', 'garages', $user_one->id_garage);
    // Je peux pas supprimer le garage
    if ($garage_count == 1) {
        $_SESSION['delete-garage'] = "Désolé vous ne pouvez pas supprimer tout les garages";
        header('Location: /?url=admin/garages');
        exit;
    }
    // Je peux supprimer le garage
    else {
        $ancienne_image = findAncienneImage('image', 'garages', $user_one->id_garage);
        // Supprimer l'ancienne image si elle existe
        if (isset($ancienne_image) && $ancienne_image != 'profil-default.png') {
            unlink(ROOT . '/public/uploads/image/garage/' . $ancienne_image); // Supprimer l'ancienne image
        }
        // supprimer les dépendances AVANT le garage
        adminFunctionDelete('teams', 'chef_id', $chef_id->chef_id);// table teams
        adminFunctionDelete('garage_services', 'garage_id', $user_one->id_garage);// table garage_services
        adminFunctionDelete('chef_garages', 'garage_id', $user_one->id_garage);// table chef_garages
        adminFunctionDelete('time_garage', 'garage_id', $user_one->id_garage);// table time_garage
        adminFunctionDelete('produit_shop', 'garage_id', $user_one->id_garage);// table produit_shop
        // supprimer le garage (EN DERNIER)
        adminFunctionDelete('garages', 'id', $user_one->id_garage);
        
        $_SESSION['succes-delete-garage'] = "Votre suppression a été un succes";
        header('Location: /?url=admin/garages');
        exit;
    }
    
}

// Modifier un employée
function adminModifyGaragesController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Modifier Garage";
    $id = (int) $_GET['id']; // id du garage
    $user_one = adminFindGarageById($id);

    if (!$user_one) {
        header('Location: /?url=admin/garages');
        exit;
    }
    
    // Modification du nom de garage
    if (isset($_POST['btn_nom'])) {
        $valid = true;
        $error = [];

        $nom = trim(ucfirst(htmlspecialchars($_POST['nom'] ?? '')));
        
        // Vérifier champs vides
        if (
            empty($nom)
        ) {
            $valid = false;
            $error['full-nom'] = 'Veuillez compléter tous les champs';
        }

        // Vérification du nom
        elseif (!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/", $nom)) {
            $valid = false;
            $error['full-nom'] = "Votre nom n'est pas valide";
        }
        elseif (strlen($nom) > 20) {
            $valid = false;
            $error['full-nom'] = "Votre nom est trop long";
        }
        elseif (strlen($nom) < 4) {
            $valid = false;
            $error['full-nom'] = "Votre nom est trop court (>=4)";
        }
        
        
        // Si tout est bon
        if ($valid) {

            adminUpdateNomGarages($nom);

            $_SESSION['create-nom'] = "Votre modification a été un succès";
            header("Location: /?url=admin/modify-garage&id=" . $id);
            exit;
        }
    }
    // Modifiez la localisation du garage et le numéro
    if (isset($_POST['btn_info'])) {
        $valid = true;
        $error = [];

        $location = trim(ucfirst($_POST['location'] ?? ''));
        $longitude = trim(ucfirst(htmlspecialchars($_POST['longitude'])));
        $latitude = trim(ucfirst(htmlspecialchars($_POST['latitude'])));
        $phone = $_POST['phone'] ?? '';
        

        // VERIFIE SI UN NUMERO OU LOCATION OU NOM EXIST DANS GARAGE OU USERS
        $verif_garage = ifGarageExistByID($id, $location, $phone);

        // Vérification du numéro de téléphone
        $valid_phone = ['032', '033', '034', '038'];
        $verif_phone = substr($phone, 0, 3);
        // Vérifier champs vides
        if (
            empty($location) ||
            empty($latitude) ||
            empty($longitude) ||
            empty($phone) 
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
        }
        
        elseif ($verif_garage) {
            if ($verif_garage->location === $location) {
                $valid = false;
                $error['full'] = 'Localisation du garage est déjà pris';
            } elseif ($verif_garage->phone === $phone) {
                $valid = false;
                $error['full'] = 'Ce numéro est déjà pris';
            }
        }
        elseif (strlen($location) > 20) {
            $valid = false;
            $error['full'] = "Votre nom est trop long";
        }
        
        // Vérification du numéro de téléphone
        elseif (
            !in_array($verif_phone, $valid_phone) || 
            strlen($phone) > 10 || 
            strlen($phone) < 10 || 
            is_numeric($phone) == false
        ) {
            $valid = false;
            $error['full'] = 'Votre numéro n\'est pas valid';
        }
        // Si tout est bon
  
        if ($valid) {

            adminUpdateGarages($id, $location, $latitude, $longitude, $phone);

            $_SESSION['create'] = "Votre modification a été un succès";
            header("Location: /?url=admin/modify-garage&id=" . $id);
            exit;
        }
    }

    // Recuperer tout les chefs
    $chefs = recupChefAll();
    if (isset($_POST['btn_chef'])) {
        $valid = true;
        $error = [];

        $chef = $_POST['chef'] ?? '';
        $chef_exist = ifChefGarageExistByID($id, $chef);
        // var_dump($chef_exist);die;
        
        if (
            empty($chef)
        ) {
            $valid = false;
            $error['chef'] = 'Ce champ ne peux être vide';
        } 

        elseif ($chef_exist != false) {
            $valid = false;
            $error['chef'] = 'Ce chef est déjà pris dans un garage';
        }
        
        
        // Si tout est bon
  
        if ($valid) {

            updateChefGarageByID($id, $chef);

            $_SESSION['create_chef'] = "Votre modification a été un succès";
            header("Location: /?url=admin/modify-garage&id=" . $id);
            exit;
        }

    }

    // Recuperer tout les services
    $service_types = recupServiceTypeAll();
    if (isset($_POST['btn_service'])) {
        $valid = (bool) true;
        $error = [];

        $services = $_POST['services'] ?? '';
        
        

        // Vérifie si un service type exist
        $verif_service = ifServiceTypeExisteById($services);
        // Vérifier champs vides
        if (empty($services) || $verif_service == false) {
            $valid = false;
            $error['full_service'] = 'Veuillez entrez un role valide';
        } 

        if ($valid) {
            
            // TABLE garage_services
            // Pour supprimer les anciens service
            foreach ($service_types as $key => $service) {
                adminDeleteGarageService($id, $service->id);
            }
            // Inserer un nouveaux service
            foreach ($services as $key => $service_id) {
                insertGarageService(
                    $id,
                    $service_id
                );
            }

            // TABLE teams
            // updater l'id du service dans la table teams
            $chef = findChefInGarage($id); // l'id du chef
            foreach ($services as $key => $service_id) {
                updateServiceInTeam( (int)$service_id, $chef->chef_id); 
            }

            $_SESSION['create_service'] = "Votre modification a été un succès";
        }

    }

    if (isset($_POST['btn_profil'])) {
        $valid = true;
        $error = [];
        $photo = $_FILES['photo'];

        
        if (!empty($photo['name'])) {
            $extension_valid = ['jpg', 'jpeg', 'png'];

            // Récupération infos image
            $path_image = pathinfo($photo['name']);
            $extension_image = strtolower($path_image['extension']);

            $tailleMax = 2 * 1024 * 1024;

            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['full-profil'] = 'Extension invalide (jpg/jpeg/png)';
            }
            elseif ($photo['size'] > $tailleMax) {
                $valid = false;
                $error['full-profil'] = "La taille de l'image est trop volumineux";
            }
        } else {
            $valid = false;
            $error['full-profil'] = 'Veuillez selectionnez une image';
        }
        
        // Si tout est bon
  
        if ($valid) {
            // Récupérer le nom de l'ancienne image de l'utilisateur
            $ancienne_image = findAncienneImage('image', 'garages', $id);
            // Supprimer l'ancienne image si elle existe
            if (isset($ancienne_image) && $ancienne_image != 'profil-default.png') {
                unlink(ROOT . '/public/uploads/image/garage/' . $ancienne_image); // Supprimer l'ancienne image
            }

            $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
            $chemin = ROOT . '/public/uploads/image/garage/' . $nom_image;
            move_uploaded_file($photo['tmp_name'], $chemin);
            adminUpdateImageGarage($id, $nom_image);
            $_SESSION['create_profil'] = "Votre modification a été un succès";

            header("Location: /?url=admin/modify-garage&id=" . $id);
            exit;
        }

    }
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/garage/modify_garage.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
    unset($_SESSION['create_chef']);
    unset($_SESSION['create_service']);
    unset($_SESSION['create_profil']);
    unset($_SESSION['create_nom']);
}
// Liste des paramettres
function adminParameterController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Parameter";
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/parameter/list_parameter.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}
// Voir des paramettres
function adminAddServiceClientController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin add parameter";
    $service_client = userSelectInfoServiceClient();
    $pwd_app = selectPwdApk();
    
    if (isset($_POST['btn_info'])) {
        $valid = true;
        $error = [];

        $location = htmlspecialchars(trim(ucfirst($_POST['location'] ?? '')));
        $facebook = htmlspecialchars(trim($_POST['facebook'] ?? ''));
        $instagram = htmlspecialchars(trim($_POST['instagram'] ?? ''));
        $whatsapp = htmlspecialchars(trim($_POST['whatsapp'] ?? ''));
        if (
            empty($location) ||
            empty($facebook) ||
            empty($instagram) ||
            empty($whatsapp)
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
        } 

        if (strlen($location) > 20) {
            $valid = false;
            $error['full'] = 'La localisation est trop long';
        }
        
        
        // Si tout est bon
  
        if ($valid) {

            adminUpdateInfoServiceClient($location, $facebook, $instagram, $whatsapp);

            $_SESSION['create'] = "Votre modification a été un succès";
            header("Location: /?url=admin/create/service-client");
            exit;
        }

    }

    if (isset($_POST['btn_pwd'])) {
        $valid = true;
        $error = [];

        $pwd = htmlspecialchars(trim($_POST['pwd'] ?? ''));
        if (
            empty($pwd)
        ) {
            $valid = false;
            $error['pwd'] = 'Ce champ ne peux être vide';
        } 
        
        
        // Si tout est bon
  
        if ($valid) {

             updatePwdApk($pwd);

            $_SESSION['create_pwd'] = "Votre modification a été un succès";
            header("Location: /?url=admin/create/service-client");
            exit;
        }

    }

    if (isset($_POST['btn_logo'])) {
        $valid = true;
        $error = [];
        $photo = $_FILES['photo'];

        
        if (!empty($photo['name'])) {
            $extension_valid = ['jpg', 'jpeg', 'png', 'gif'];

            // Récupération infos image
            $path_image = pathinfo($photo['name']);
            $extension_image = strtolower($path_image['extension']);

            $tailleMax = 2 * 1024 * 1024;
            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['full_profil'] = 'Extension invalide (jpg/jpeg/png)';
            }
            elseif ($photo['size'] > $tailleMax) {
                $valid = false;
                $error['full_profil'] = "La taille de l'image est trop volumineux";
            }
        } else {
            $valid = false;
            $error['full_profil'] = 'Veuillez selectionnez une image';
        }
        
        // Si tout est bon
  
        if ($valid) {
            // Récupérer le nom de l'ancienne image de l'utilisateur
            $ancienne_logo = adminGetAncienneLogo();

            // Supprimer l'ancienne image si elle existe
            if ($ancienne_logo) {
                $ancien_chemin = ROOT . '/public/uploads/image/parameter/' . $ancienne_logo;
                if (file_exists($ancien_chemin)) {
                    unlink($ancien_chemin); // Supprimer l'ancienne image
                }
            }

            $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
            $chemin = ROOT . '/public/uploads/image/parameter/' . $nom_image;
            move_uploaded_file($photo['tmp_name'], $chemin);
            adminUpdateLogoServiceClient($nom_image);
            $_SESSION['create_profil'] = "Votre modification a été un succès";

            header("Location: /?url=admin/create/service-client");
            exit;
        }

    }
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/parameter/add_service-client.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
    unset($_SESSION['create_pwd']);
    unset($_SESSION['create_profil']);
}
// Voir des astuces
function adminVoirAstucesController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    $title = "Admin Parameter";
    $astuces = findAstucesAll();
    
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/parameter/voir_astuce.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['succes-delete-astuce']);
}
// Supprimer une vidéo
function deleteAstuce() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    if (!isset($_POST['supprime_astuce'])) {
        header('Location: /?url=admin/voir/astuce');
        exit;
    }
    // Nombre de garage
    $id = (int) $_POST['id'];
    // Video
    $user_one = findAstuceById($id);
    
    // supprimer une table
    adminFunctionDelete('astuces', 'id', $user_one->id);
    
    $_SESSION['succes-delete-astuce'] = "Votre suppression a été un succes";
    header('Location: /?url=admin/voir/astuce');
    exit;
    
}
// Ajoutez des astuces
function adminAddAstuceController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin add parameter";
    
    if (isset($_POST['btn_astuce'])) {
        $valid = (bool) true;
        $error = [];

        $titre = trim(ucfirst($_POST['titre'])) ?? '';
        $description = trim(ucfirst($_POST['description'])) ?? '';
        $icon = $_POST['icon'] ?? '';
        $icon_valid = [
            'fas fa-oil-can', 
            'fas fa-gauge-high', 
            'fas fa-ear-listen', 
            'fas fa-car-burst',
            'fas fa-car-battery',
            'fas fa-triangle-exclamation',
            'fas fa-filter',
            'fas fa-temperature-high',
            'fas fa-compact-disc',
            'fas fa-tools'
            ];

        if (empty($titre) || empty($description) || empty($icon)) {
            $valid = false;
            $error['full'] = "Veuillez completez tout les champs";
        }

        elseif (!in_array($icon, $icon_valid)) {
            $valid = false;
            $error['full'] = "L'icon n'est pas valide";
        }

        $verif_titre = ifTitreAstuceExist($titre);
        if (!empty($verif_titre)) {
            $valid = false;
            $error['full'] = "Ce titre existe déjà";
        }
            
        if ($valid) {
            insertAstuces($titre, $description, $icon);
            $_SESSION['create'] = "Votre modification a été un succes";
            header('Location: /?url=admin/create/astuce');
            exit;
        }
    }
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/parameter/add_astuce.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
}
// Ajoutez des vidéos
function adminAddVideoController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin add parameter";
    
    
    if (isset($_POST['btn_video'])) {
        $valid = true;
        $error = [];

        // Nettoyage
        $video = $_FILES['video'] ?? '';
        $nbr_video = countIntroVideo();
        // Taille de votre video
        $taille_video = round($video['size']/(1024 * 1024), 2);
        // Vérifier champs vides
        if (
            empty($video['name']) 
        ) {
            $valid = false;
            $error['full'] = 'Veuillez selectionné une vidéo (< 2 Mo)';
        }
        elseif ($nbr_video == 4) {
            $valid = false;
            $error['full'] = 'Le nombre de vidéo de tuto est de 4 maximum';
        }
        else {
            $extension_valid = ['mp4'];

            // Récupération infos image
            $path_video = pathinfo($video['name']);
            $extension_video = strtolower($path_video['extension']);

            // Taille max du vidéo
            $taille_max = 14 * 1024 * 1024; // 14 Mo
            $type_mime = ['video/mp4'];

            if (!in_array($extension_video, $extension_valid)) {
                $valid = false;
                $error['full'] = 'Extension invalide (mp4)';
            }
            // Vérifie la taille
            elseif ($video['size'] > $taille_max) {
                $valid = false;
                $error['full'] = 'Votre vidéo est trop volumineuse ' . $taille_video . 'Mo. Maximum autorisé : 14Mo';
            }
            // Vérifie le type MIME
            elseif (!in_array($video['type'], $type_mime)) {
                $valid = false;
                $error['full'] = 'Format vidéo non autorisé.';
            }
        }

        // Si tout est bon
        if ($valid) {
            $nom_video = uniqid() . '-' . $path_video['filename'] . '.' . $extension_video;
            $chemin = ROOT . '/public/uploads/video/intro/' . $nom_video;
            move_uploaded_file($video['tmp_name'], $chemin);
            insertVideoIntro($nom_video);
            
            
            // Ici tu mets la requête SQL INSERT
            $_SESSION['create'] = 'Votre vidéo a été ajouté avec succès';
            header('Location: /?url=admin/create/video');
            exit;
        }
    }
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/parameter/add_video.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
}
// Voir des vidéos
function adminVoirVideoController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Parameter";

    $videos = findVideoIntroAll();

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/parameter/voir_video.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['succes-delete-video']);
}
// Supprimer une vidéo
function deleteIntroVideo() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    if (!isset($_POST['supprime_video'])) {
        header('Location: /?url=admin/voir/video');
        exit;
    }
    // Nombre de garage
    $id = (int) $_POST['id'];
    // Video
    $user_one = findIntroVideoById($id);
    
    $ancienne_image = findAncienneImage('video', 'intro_video', $user_one->id);
    // Supprimer l'ancienne image si elle existe
    if (isset($ancienne_image)) {
        unlink(ROOT . '/public/uploads/video/intro/' . $ancienne_image); // Supprimer l'ancienne image
    }
    
    // supprimer une table
    adminFunctionDelete('intro_video', 'id', $user_one->id);
    
    $_SESSION['succes-delete-video'] = "Votre suppression a été un succes";
    header('Location: /?url=admin/voir/video');
    exit;
    
}
// Ajoutez des text pourquoi nous choisir
function adminAddWhyUsController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin add parameter";
    
    if (isset($_POST['btn_why'])) {
        $valid = (bool) true;
        $error = [];

        $count_why = countWhyUs();

        $titre = trim(ucfirst($_POST['titre'])) ?? '';
        $description = trim(ucfirst($_POST['description'])) ?? '';
        $icon = $_POST['icon'] ?? '';
        $image = $_FILES['photo'] ?? '';
        $icon_valid = [
            'fas fa-check-circle', 
            'fas fa-stopwatch', 
            'fas fa-handshake', 
            'fas fa-money-bill-wave'
            ];

        if (empty($titre) || empty($description) || empty($icon)) {
            $valid = false;
            $error['full'] = "Veuillez completez tout les champs";
        }

        elseif (strlen($titre) > 18) {
            $valid = false;
            $error['full'] = "Votre titre ne doit pas dépasser 18 caractere";
        }

        elseif (!in_array($icon, $icon_valid)) {
            $valid = false;
            $error['full'] = "L'icon n'est pas valide";
        }

        elseif (strlen($description) > 99) {
            $valid = false;
            $error['full'] = "Votre description ne doit pas dépasser 99 caractere";
        }
        elseif ($count_why == 4) {
            $valid = false;
            $error['full'] = "Désolée l'ajout est limité à 4";
        }

        $verif_titre = ifWhyExist($titre);
        if (!empty($verif_titre)) {
            $valid = false;
            $error['full'] = "Ce titre existe déjà";
        }
        
        if (!empty($image['name'])) {
            $extension_valid = ['jpg', 'jpeg', 'png'];

            // Récupération infos image
            $path_image = pathinfo($image['name']);
            $extension_image = strtolower($path_image['extension']);

            $tailleMax = 2 * 1024 * 1024;
            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['image'] = 'Extension invalide (jpg/jpeg/png)';
            }
            elseif ($image['size'] > $tailleMax) {
                $valid = false;
                $error['full_profil'] = "La taille de l'image est trop volumineux";
            }
        }

        if ($valid) {
            $nom_image = uniqid() . '-' . $path_image['filename'] . '.' . $extension_image;
            $chemin = ROOT . '/public/uploads/image/why/' . $nom_image;
            move_uploaded_file($image['tmp_name'], $chemin);
            insertWhy($icon, $titre, $description, $nom_image);
            $_SESSION['create'] = "Votre modification a été un succes";
            header('Location: /?url=admin/create/pourquoi');
            exit;
        }
    }
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/parameter/add_why.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
}
// Voir pourquoi nous
function adminVoirWhyUsController() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Parameter";

    $why = findWhyUsAll();

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/parameter/voir_why.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['succes-delete-why']);
}
// Supprimer une annonce
function deleteWhyUs() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    if (!isset($_POST['supprime_why'])) {
        header('Location: /?url=admin/voir/pourquoi');
        exit;
    }
    // Nombre de garage
    $id = (int) $_POST['id'];
    // Video
    $user_one = findWhyUsById($id);
    
    $ancienne_image = findAncienneImage('image', 'why_us', $user_one->id);
    // Supprimer l'ancienne image si elle existe
    if (isset($ancienne_image)) {
        unlink(ROOT . '/public/uploads/image/why/' . $ancienne_image); // Supprimer l'ancienne image
    }
    
    // supprimer une table
    adminFunctionDelete('why_us', 'id', $user_one->id);
    
    $_SESSION['succes-delete-why'] = "Votre suppression a été un succes";
    header('Location: /?url=admin/voir/pourquoi');
    exit;
    
}