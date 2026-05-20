<?php

require_once ROOT . '/include/date.php';
require_once ROOT . '/app/models/admin/garage.php';
require_once ROOT . '/app/models/admin/equipe.php';
require_once ROOT . '/app/models/admin/rdv.php';

// Voir tout les chefs
function adminChefController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Voir Chef";
    // $role = $_GET['role'] ?? '';

    // Compter les nombres de chefs
    $chef_count = chefCount();
    $limit = 4;
    // Page actuelle 
    $page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
    // Offset
    $offset = ($page - 1) * $limit;
    $totalPages = ceil($chef_count / $limit);
    // Affiche tout les chefs avec pagination
    $affiche_chefs = findChefByRole($limit, $offset);
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/chef.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['delete-chef']);
}
// Supprimer un chef
function adminDeleteChef() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $id = (int) $_POST['id'];
    if (isset($_POST['supprime_chef'])) {
        // Récupérer le nom de l'ancienne image de l'utilisateur
        $ancienne_image = findAncienneImage('photo', 'users', $id);
        // Supprimer l'ancienne image si elle existe
        if (isset($ancienne_image) && $ancienne_image != 'profil-default.png') {
            unlink(ROOT . '/public/uploads/image/chef/' . $ancienne_image); // Supprimer l'ancienne image
        }
        adminDeleteUserById($id);
        $_SESSION['delete-chef'] = "Votre suppression a été un succes";
        // 🔥 rester sur la page actuelle
        header('Location: /?url=admin/chefs');
        exit;
        // header('Location: ' . $_SERVER['HTTP_REFERER']);
    }
}
// Voir tout les chefs
function adminAddChefController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Create Chef";
    // Requête pour recupérer tout les garages
    // $garages_nom = selectGarageAll();
            
            
    // Insertion
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $valid = true;
        $error = [];

        // Nettoyage
        $nom = trim(ucfirst(htmlspecialchars($_POST['nom']))) ?? '';
        $prenom = trim(ucfirst(htmlspecialchars($_POST['prenom']))) ?? '';
        $email = trim(htmlspecialchars($_POST['email'])) ?? '';
        $password = trim(htmlspecialchars($_POST['password'])) ?? '';
        $phone = trim(htmlspecialchars($_POST['phone'])) ?? '';
        $photo = $_FILES['photo'];

        // Extraction du domaine (ex : gmail.com)
        $domain = substr(strrchr($email, "@"), 1);

        // Vérifier si un role existe
        $tab_role = [1, 4, 5];

        // Vérifier si l'email ou numéro existe 
        $exist = ifGarageUsersExist($email, $phone);

        // Vérification du numéro de téléphone
        $valid_phone = ['032', '033', '034', '038'];
        $verif_phone = substr($phone, 0, 3);

        

        // Vérifier champs vides
        if (
            empty($nom) || 
            empty($prenom) ||
            empty($email) ||
            empty($password) ||
            empty($phone)
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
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
        
        // Vérification du prénom
        elseif (!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/", $prenom)) {
            $valid = false;
            $error['full'] = "Votre prénom n'est pas valide";
        }
        elseif (strlen($prenom) > 20) {
            $valid = false;
            $error['full'] = "Votre prénom est trop long";
        }

        // Vérification de l'email
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $valid = false;
            $error['full'] = "Votre email n'est pas valide";
        } 
        
        // Empêche .com.com, .fr.fr, etc.
        elseif (preg_match('/(\.[a-z]{2,})\1+$/i', $domain)) {
            $valid = false;
            $error['full'] = "Le domaine de l'email n'est pas valide";
        }

        // Vérifier si un role existe
        elseif (!empty($role)) {
            if (!in_array($role, $tab_role)) {
                $valid = false;
                $error['full'] = 'Veuillez entrez un role valid';
            }
        } 

        // Vérifier si l'email ou numéro existe 
        elseif ($exist) {
            if ($exist->email == $email) {
                    $valid = false;
                    $error['full'] = "L'email que vous avez entrez est déjà utilisé";
            }elseif ($exist->phone == $phone) {
                $valid = false;
                $error['full'] = "Le numero que vous avez entrez est déjà utilisé";
            }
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
        
        // Vérification de l'image
        elseif (!empty($photo['name'])) {
            $extension_valid = ['jpg', 'jpeg', 'png'];
            // Récupération infos image
            $path_image = pathinfo($photo['name']);
            $extension_image = strtolower($path_image['extension']);
            // Vérification de l'image
            $tailleMax = 2 * 1024 * 1024;
            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['full'] = 'Extension invalide (jpg/jpeg/png)';
            } 
            elseif ($photo['size'] > $tailleMax) {
                $valid = false;
                $error['full'] = "La taille de l'image est trop volumineux";
            }
        }

        
        // Si tout est bon
        if ($valid) {
            if (empty($photo['name'])) {
                $nom_image = 'profil-default.png';
            } else {
                $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
                $chemin = ROOT . '/public/uploads/image/chef/' . $nom_image;

                move_uploaded_file($photo['tmp_name'], to: $chemin);
            }

            // Ici tu mets la requête SQL INSERT
            
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            insertChef($nom, $prenom, $email, $password_hash, $phone, $nom_image);
            $error['create'] = "Votre insertion a été un succes";

        }
    }
 
   
    // die;
    // insertEquip($id_garage, $id_role);
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/add_chef.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}
// Voir un seule chef
function adminVoirChefController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Voir Chef";
    $id_chef = (int) $_GET['chef'];
    $verif = findChefById($id_chef);
    if ($verif == false) {
        // Si le chef n'est pas encore rélier dans un garage
        $user_one = findChefAll($id_chef);
    } else {
        // Si le chef est déjà rélier dans un garage
        $user_one = findChefById($id_chef);
            // Recuperer tout les services avec id
        $service_types = recupServiceTypeAllWithId($id_chef);
        $employeeChef = findEmployeeChefById($id_chef);
    }

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/voir_chef.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}
// Modifier un chef
function adminModifyChefController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Modifier Chef";
    $id_chef = (int) $_GET['chef'];

    // Recuperer tout les services
    $service_types = recupServiceTypeAll();
    // Recuperer tout les employées
    $employees = findEmployeeAll();
    // TOUT LES EMPLOYEE D'UN CHEF
    $verif = findChefById($id_chef);
    
    if ($verif == false) {
        // Si le chef n'est pas encore rélier dans un garage
        $chef_id = findChefAll($id_chef);
    } else {
        // Si le chef est déjà rélier dans un garage
        $chef_id = findChefById($id_chef);
        // var_dump($chef_id->photo);die;
            // Recuperer tout les services avec id
        $service_types = recupServiceTypeAllWithId($id_chef);
        $employeeChef = findEmployeeChefById($id_chef);
    }

    if (!$chef_id) {
        header('Location: /?url=admin/chefs');
        exit;
    }

    // Information
    if (isset($_POST['btn_info'])) {
        $valid = true;
        $error = [];

        $nom = trim(ucfirst(htmlspecialchars($_POST['nom']))) ?? '';
        $prenom = trim(ucfirst(htmlspecialchars($_POST['prenom']))) ?? '';
        $email = trim(htmlspecialchars($_POST['email'])) ?? '';
        $phone = trim(htmlspecialchars($_POST['phone'])) ?? '';
        
        // Vérifier email / téléphone
        $exist = ifEmailPhoneExist($email, $phone, $id_chef);
        // Extraction du domaine (ex : gmail.com)
        $domain = substr(strrchr($email, "@"), 1);

        // Vérification du numéro de téléphone
        $valid_phone = ['032', '033', '034', '038'];
        $verif_phone = substr($phone, 0, 3);
        if (
            empty($nom) || 
            empty($prenom) ||
            empty($email) ||
            empty($phone) 
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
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
        
        // Vérification du prénom
        elseif (!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/", $prenom)) {
            $valid = false;
            $error['full'] = "Votre prénom n'est pas valide";
        }
        elseif (strlen($prenom) > 20) {
            $valid = false;
            $error['full'] = "Votre prénom est trop long";
        }

        // Vérification de l'email
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $valid = false;
            $error['full'] = "Votre email n'est pas valide";
        } 
        
        // Empêche .com.com, .fr.fr, etc.
        elseif (preg_match('/(\.[a-z]{2,})\1+$/i', $domain)) {
            $valid = false;
            $error['full'] = "Le domaine de l'email n'est pas valide";
        }

        // Vérifier email / téléphone
        elseif ($exist) {
            if ($exist->email === $email) {
                $valid = false;
                $error['email'] = "L'email que vous avez entrez est déjà utilisé";
            }elseif ($exist->phone === $phone) {
                $valid = false;
                $error['phone'] = "Le numero que vous avez entrez est déjà utilisé";
            }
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

            updateInfoUser(
                $nom,
                $prenom,
                $email,
                $phone,
                $id_chef
            );

            $_SESSION['create'] = "Votre modification a été un succès";
            header('Location: /?url=admin/modify-chef&chef='.$id_chef);
            exit;
        }

    }
    // Mot de passe
    if (isset($_POST['btn_password'])) {
        $valid = true;
        $error = [];


        $password = trim(htmlspecialchars($_POST['password'])) ?? '';
        $password_new = trim(htmlspecialchars($_POST['password_new'])) ?? '';
        $password_confirm = trim(htmlspecialchars($_POST['password_confirm'])) ?? '';
     
        // Vérification du mot de passe
        $old_password = checkPasswordExistsModif($chef_id->password, $chef_id->id);

        if (
            empty($password) || 
            empty($password_new)|| 
            empty($password_confirm)
        ) {
            $valid = false;
            $error['full_password'] = 'Veuillez compléter tous les champs';
        }

        // Vérification du mot de passe
        elseif (!password_verify($password, $chef_id->password)) {
            $valid = false;
            $error['full_password'] = 'Ancien mot de passe incorrect';
        } 
        elseif ($password_new != $password_confirm) {
            $valid = false;
            $error['full_password'] = 'Les mot de passe ne correspond pas';
        } 
        elseif (strlen($password_new) < 6) {
            $valid = false;
            $error['full_password'] = 'Votre mot de passe doit au moins contenir 6 caractère';
        }
        
        
        
        // Si tout est bon
  
        if ($valid) {
            $password_crypt = password_hash($password_new, PASSWORD_DEFAULT);
            updatePasswordUser(
                $password_crypt,
                $id_chef
            );
            $_SESSION['create_password'] = "Votre modification a été un succès";
            header('Location: /?url=admin/modify-chef&chef='.$id_chef);
            exit;
        }

    }
    // Statut
    if (isset($_POST['btn_statut'])) {
        $valid = true;
        $error = [];

        $statut = $_POST['statut'] ?? '';

        // Vérifier champs vides
        $tab_statut = ['actif', 'inactif', 'pause'];
       
        if (!empty($statut)) {
            if (!in_array($statut, $tab_statut)) {
                $valid = false;
                $error['full_statut'] = 'Veuillez entrez un statut valid';
            }
            
        } 

        // Si tout est bon
  
        if ($valid) {
            updateStatutUser($statut, $id_chef);
            $_SESSION['create_statut'] = "Votre modification a été un succès";
            header('Location: /?url=admin/modify-chef&chef='.$id_chef);
            exit;
        }

    }
    // Profil
    if (isset($_POST['btn_profil'])) {
        $valid = (bool) true;
        $error = [];
        $photo = $_FILES['photo'];
        if (!empty($photo['name'])) {
            $extension_valid = ['jpg', 'png', 'jpeg'];
            $path_image = pathinfo($photo['name']);
            $extension_image = strtolower($path_image['extension']);
            $tailleMax = 1024 * 1024 * 2;
            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['full_profil'] = "L'extension de l'image n'est pas valide";
            }
            elseif ($photo['size'] > $tailleMax) {
                $valid = false;
                $error['full'] = "La taille de l'image est trop volumineux";
            }
        } 
        else {
            $valid = false;
            $error['full_profil'] = "Veuillez selectionnez une image";
        }
        

        if ($valid) {
            // Fonction pour récupérer l'ancienne image dans la base de données
            $ancienne_image = findAncienneImage('photo', 'users', $id_chef);
            // Supprimer l'ancienne image si elle existe
            if (isset($ancienne_image) && $ancienne_image != 'profil-default.png') {
                unlink(ROOT . '/public/uploads/image/chef/' . $ancienne_image);
            }

            $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
            $chemin = ROOT . '/public/uploads/image/chef/' . $nom_image;
            move_uploaded_file($photo['tmp_name'], $chemin);
            updateImageUserById($nom_image, $id_chef);
            $_SESSION['create_profil'] = "Votre modification a été un succes";
            header('Location: /?url=admin/modify-chef&chef='.$id_chef);
            exit;
        }
    }
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/modify_chef.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
    unset($_SESSION['create_password']);
    unset($_SESSION['create_statut']);
    unset($_SESSION['create_profil']);
}







// Affiche tout les employées
function adminEmployeeController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Employee";
    // Compter les nombres d'employée
    $employee_count = employeeCount();
    $limit = 10;
    // Page actuelle 
    $page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
    // Offset
    $offset = ($page - 1) * $limit;
    $totalPages = ceil($employee_count / $limit);
    // Affiche tout les employées avec pagination
    $affiche_chefs = findTeamsEmployeeChefGarage($limit, $offset);
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/employee.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}
// Supprimer un employee
function adminDeleteEmployee() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $id = (int) $_POST['id'];
    if (isset($_POST['supprime_employee'])) {
        // Récupérer le nom de l'ancienne image de l'utilisateur
        $ancienne_image = findAncienneImage('photo', 'users', $id);
        // Supprimer l'ancienne image si elle existe
        if (isset($ancienne_image) && $ancienne_image != 'profil-default.png') {
            unlink(ROOT . '/public/uploads/image/employee/' . $ancienne_image); // Supprimer l'ancienne image
        }
        adminDeleteUserById($id);
        $_SESSION['delete-employee'] = "Votre suppression a été un succes";
        // 🔥 rester sur la page actuelle
        header('Location: /?url=admin/employee');
        exit;
        // header('Location: ' . $_SERVER['HTTP_REFERER']);
    }
}
// Ajouter un employée
function adminAddEmployeesController(){
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Ajouter Employee";

    // Récupération des chefs (users avec rôle chef)
    $chefs_nom = recupChefAll();
    // Recuperer tout les services
    $service_types = recupServiceTypeAll();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $valid = true;
        $error = [];

        // Nettoyage
        $nom = trim(ucfirst(htmlspecialchars($_POST['nom'] ?? '')));
        $prenom = trim(ucfirst(htmlspecialchars($_POST['prenom'] ?? '')));
        $email = trim(htmlspecialchars($_POST['email'] ?? ''));
        $password = trim($_POST['password'] ?? '');
        $phone = trim(htmlspecialchars($_POST['phone'] ?? ''));
        $chef_id = (int) ($_POST['chef'] ?? 0);
        $service_id = (int) ($_POST['service'] ?? 0);

        $photo = $_FILES['photo'] ?? null;
        // Vérifier unicité email / téléphone
        $exist = ifGarageUsersExist($email, $phone);
        // Vérification champs obligatoires
        if (
            empty($nom) ||
            empty($prenom) ||
            empty($email) ||
            empty($password) ||
            empty($phone) ||
            empty($service_id) ||
            empty($chef_id)
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
        } 
        
        elseif ($exist) {

            if ($exist->email === $email) {
                $valid = false;
                $error['email'] = "L'email que vous avez entrez est déjà utilisé";
            }elseif ($exist->phone === $phone) {
                $valid = false;
                $error['phone'] = "Le numero que vous avez entrez est déjà utilisé";
            }
        } 
            
        // Vérifier si le chef a bien accès à ce service
        elseif (!checkChefHasService($chef_id, $service_id)) {
            $valid = false;
            $error['service'] = "Le service sélectionné n'est pas accessible par ce chef.";
        }

        // Validation image
        if (!empty($photo['name'])) {
            $extensions_valides = ['jpg', 'jpeg', 'png'];
            $path_image = pathinfo($photo['name']);
            $extension_image = strtolower($path_image['extension'] ?? '');

            $tailleMax = 1024 * 1024 * 2;
            if (!in_array($extension_image, $extensions_valides)) {
                $valid = false;
                $error['image'] = 'Extension invalide (jpg, jpeg, png)';
            }
            elseif ($photo['size'] > $tailleMax) {
                $valid = false;
                $error['full_profil'] = "La taille de l'image est trop volumineux";
            }
            
        }

        

        

        // Si tout est valide
        if ($valid) {

            // Upload image
            if (empty($photo['name'])) {
                $nom_image = 'profil-default.png';
            } else {
                $nom_image = uniqid() . '-' . $path_image['filename'] . '.' . $extension_image;
                $chemin = ROOT . '/public/uploads/image/employee/' . $nom_image;
                move_uploaded_file($photo['tmp_name'], $chemin);
            }

            // Hash mot de passe
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // INSERT EMPLOYEE → retourne l’ID
            $employee_id = insertEmployee(
                $nom,
                $prenom,
                $email,
                $password_hash,
                $phone,
                $nom_image
            );
            $employee = selectLastEmployee();

            // Liaison CHEF ↔ EMPLOYEE (table teams)
            if ($employee && $employee->role_id == 3) {
                $employee_id = $employee->id;
                insertTeam($chef_id, $employee_id, $service_id);
            }

            $error['create'] = "L'employé a été ajouté avec succès";
        }
    }

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/add_employee.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}
// Voir un employée
function adminVoirEmployeesController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Voir Employee";
    $id = (int) $_GET['id'];
    $user_one = findEmployeeById($id);
    $employeeChef = findEmployeeChefById($id);
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/voir_employee.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}
// Modifier un employée
function adminModifyEmployeesController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Modifier Employee";
    $id = (int) $_GET['id'];
    $user_one = findEmployeeById($id);
    if (!$user_one) {
        header('Location: /?url=admin/employee');
        exit;
    }
    // Recuperer tout les chefs
    $chefs = recupChefAll();
    // Recuperer tout les services
    $service_types = recupServiceTypeAll();
    // Information
    if (isset($_POST['btn_info'])) {
        $valid = true;
        $error = [];

        $nom = ucfirst(trim(htmlspecialchars($_POST['nom']))) ?? '';
        $prenom = ucfirst(trim(htmlspecialchars($_POST['prenom']))) ?? '';
        $email = trim(htmlspecialchars($_POST['email'])) ?? '';
        $phone = trim(htmlspecialchars($_POST['phone'])) ?? '';
        
        // Vérifier email / téléphone
        $exist = ifEmailPhoneExist($email, $phone, $id);
        // Extraction du domaine (ex : gmail.com)
        $domain = substr(strrchr($email, "@"), 1);

        // Vérification du numéro de téléphone
        $valid_phone = ['032', '033', '034', '038'];
        $verif_phone = substr($phone, 0, 3);
        if (
            empty($nom) || 
            empty($prenom) ||
            empty($email) ||
            empty($phone) 
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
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
        
        // Vérification du prénom
        elseif (!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/", $prenom)) {
            $valid = false;
            $error['full'] = "Votre prénom n'est pas valide";
        }
        elseif (strlen($prenom) > 20) {
            $valid = false;
            $error['full'] = "Votre prénom est trop long";
        }

        // Vérification de l'email
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $valid = false;
            $error['full'] = "Votre email n'est pas valide";
        } 
        
        // Empêche .com.com, .fr.fr, etc.
        elseif (preg_match('/(\.[a-z]{2,})\1+$/i', $domain)) {
            $valid = false;
            $error['full'] = "Le domaine de l'email n'est pas valide";
        }

        // Vérifier email / téléphone
        elseif ($exist) {
            if ($exist->email === $email) {
                $valid = false;
                $error['email'] = "L'email que vous avez entrez est déjà utilisé";
            }elseif ($exist->phone === $phone) {
                $valid = false;
                $error['phone'] = "Le numero que vous avez entrez est déjà utilisé";
            }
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

            updateInfoUser(
                $nom,
                $prenom,
                $email,
                $phone,
                $id
            );

            $_SESSION['create'] = "Votre modification a été un succès";
            header('Location: /?url=admin/modify-employee&id='.$id);
            exit;
        }

    }
    // Mot de passe
    if (isset($_POST['btn_password'])) {
        $valid = true;
        $error = [];


        $password = trim(htmlspecialchars($_POST['password'])) ?? '';
        $password_new = trim(htmlspecialchars($_POST['password_new'])) ?? '';
        $password_confirm = trim(htmlspecialchars($_POST['password_confirm'])) ?? '';

        if (
            empty($password) || 
            empty($password_new)|| 
            empty($password_confirm)
        ) {
            $valid = false;
            $error['full_password'] = 'Veuillez compléter tous les champs';
        }

        // Vérification du mot de passe
        elseif (!password_verify($password, $user_one->password)) {
            $valid = false;
            $error['full_password'] = 'Ancien mot de passe incorrect';
        } 
        elseif ($password_new != $password_confirm) {
            $valid = false;
            $error['full_password'] = 'Les mot de passe ne correspond pas';
        } 
        elseif (strlen($password_new) < 6) {
            $valid = false;
            $error['full_password'] = 'Votre mot de passe doit au moins contenir 6 caractère';
        }
        
        
        
        // Si tout est bon
  
        if ($valid) {
            $password_crypt = password_hash($password_new, PASSWORD_DEFAULT);
            updatePasswordUser(
                $password_crypt,
                $id
            );
            $_SESSION['create_password'] = "Votre modification a été un succès";
            header('Location: /?url=admin/modify-employee&id='.$id);
            exit;
        }

    }
    // Chef 
    if (isset($_POST['btn_chef'])) {
        $valid = true;
        $error = [];

        $chef = (int)$_POST['chef'] ?? '';

        // Vérifie si un service type exist
        $verif_chef = findChefById($chef);
        // Vérifier champs vides
        if (empty($chef) || $verif_chef == false) {
            $valid = false;
            $error['full_chef'] = 'Ce chef n\'exist pas';
        } 

        // Si tout est bon
  
        if ($valid) {
            updateChefInTeams($chef ,$id);
            $_SESSION['create_chef'] = "Votre modification a été un succès";
            header('Location: /?url=admin/modify-employee&id='.$id);
            exit;
        }

    }
    // Role 
    if (isset($_POST['btn_role'])) {
        $valid = true;
        $error = [];

        $role = (int)$_POST['role'] ?? '';

        // Vérifie si un service type exist
        $verif_service = ifServiceTypeExisteById($role);
        // Vérifier champs vides
        if (empty($role) || $verif_service == false) {
            $valid = false;
            $error['full_role'] = 'Veuillez entrez un role valide';
        } 

        // Si tout est bon
  
        if ($valid) {
            updateServiceInTeams($role ,$id);
            $_SESSION['create_role'] = "Votre modification a été un succès";
            header('Location: /?url=admin/modify-employee&id='.$id);
            exit;
        }

    }
    // Statut
    if (isset($_POST['btn_statut'])) {
        $valid = true;
        $error = [];

        $statut = $_POST['statut'] ?? '';

        // Vérifier champs vides
        $tab_statut = ['actif', 'inactif', 'pause'];
       
        if (!empty($statut)) {
            if (!in_array($statut, $tab_statut)) {
                $valid = false;
                $error['full_statut'] = 'Veuillez entrez un statut valid';
            }
            
        } 

        // Si tout est bon
  
        if ($valid) {
            updateStatutUser($statut, $id);
            $_SESSION['create_statut'] = "Votre modification a été un succès";
            header('Location: /?url=admin/modify-employee&id='.$id);
            exit;
        }

    }
    // Profil
    if (isset($_POST['btn_profil'])) {
        $valid = (bool) true;
        $error = [];
        $photo = $_FILES['photo'];
        if (!empty($photo['name'])) {
            $extension_valid = ['jpg', 'png', 'jpeg'];
            $path_image = pathinfo($photo['name']);
            $extension_image = strtolower($path_image['extension']);
            $tailleMax = 1024 * 1024 * 2;
            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['full_profil'] = "L'extension de l'image n'est pas valide";
            }
            elseif ($photo['size'] > $tailleMax) {
                $valid = false;
                $error['full_profil'] = "La taille de l'image est trop volumineux";
            }
        }
        else {
            $valid = false;
            $error['full_profil'] = "Veuillez selectionnez une image";
        }
        

        if ($valid) {
            // Fonction pour récupérer l'ancienne image dans la base de données
            $ancienne_image = findAncienneImage('photo', 'users', $id);
            // Supprimer l'ancienne image si elle existe
            if (isset($ancienne_image) && $ancienne_image != 'profil-default.png') {
                unlink(ROOT . '/public/uploads/image/employee/' . $ancienne_image);
            }

            $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
            $chemin = ROOT . '/public/uploads/image/employee/' . $nom_image;
            move_uploaded_file($photo['tmp_name'], $chemin);
            // Requête SQL
            updateImageUserById($nom_image, $id);
            $_SESSION['create_profil'] = "Votre modification a été un succes";
            header('Location: /?url=admin/modify-employee&id='.$id);
            exit;
        }
    }
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/modify_employee.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
    unset($_SESSION['create_password']);
    unset($_SESSION['create_statut']);
    unset($_SESSION['create_chef']);
    unset($_SESSION['create_role']);
    unset($_SESSION['create_profil']);
    
    
}







// Pour afficher tout les services
function adminServicesController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Services";
    // Compter les nombres des services
    $service_count = serviceCount();
    $limit = 10;
    // Page actuelle 
    $page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
    // Offset
    $offset = ($page - 1) * $limit;
    $totalPages = ceil($service_count / $limit);
    // Affiche tout les employées avec pagination
    $services = recupServiceItemAll($limit, $offset);
    

    // $affiche_chefs = findEmployeeByRole($limit, $offset);
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/service/services.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['delete-service-item']);
}
function adminModifyServicesController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Modifier Service";
    $id = (int) $_GET['id'];
    $type = (int) $_GET['type'];
    $service_one = adminRecupServiceById($id, $type);
    
    if (!$service_one) {
        header('Location: /?url=admin/services');
        exit;
    }

    // Recuperer tout les services
    $service_items = findServiceItemAll($id);
    if (isset($_POST['btn_service1'])) {
        $valid = (bool) true;
        $error = [];

        $nom = trim(ucfirst($_POST['nom'])) ?? '';
        $icon = $_POST['icon'] ?? '';
        $icon_valid = ['fas fa-car-crash', 'fas fa-wrench', 'fas fa-shower', 'fas fa-laptop-code'];

        $service_valid = ['Dépannage', 'Lavage', 'Mécanique'];

        // die;
        if (empty($nom) || empty($icon)) {
            $valid = false;
            $error['full'] = "Veuillez completez tout les champs";
        }
        elseif (!in_array($nom, $service_valid)) {
            $valid = false;
            $error['full'] = 'Erreur! Nom service valide (Dépannage/Lavage/Mécanique)';
        }
        elseif (!in_array($icon, $icon_valid)) {
            $valid = false;
            $error['full'] = "L'icon n'est pas valide";
        }
            
        $verif_service = ifServiceTypeExiste($type);
        foreach ($verif_service as $key => $value) {
            if ($value->nom == $nom) {
                $valid = false;
                $error['full'] = "Ce service existe déjà";
            }
        }
        
        // die;

        if ($valid) {
            updateServiceType($type, $nom, $icon);
            $_SESSION['create'] = "Votre modification a été un succes";
            header('Location: /?url=admin/modif-services&id=' . $id . '&type=' . $type);
            exit;
        }
    }

    
    elseif (isset($_POST['btn_item1'])) {
        $valid = (bool) true;
        $error = [];

        $nom = trim(ucfirst($_POST['nom1'])) ?? '';
        $description = trim(ucfirst($_POST['description'])) ?? '';
        $prix = $_POST['prix'] ?? '';

        $verif_nom_items = findServiceItemAllById($service_one->nom); // Vérifie si un service item exist déjà
        
        if (
                empty($nom) || 
                empty($description) ||
                empty($prix)
            ) {
            $valid = false;
            $error['full_item'] = "Veuillez completez tout les champs";
        }
        elseif (strlen($nom) > 20) {
            $valid = false;
            $error['full_item'] = "Le nom ne doit pas dépasser le 20 caractère";
        }
        elseif (strlen($description) > 300) {
            $valid = false;
            $error['full_item'] = "La description ne doit pas dépasser le 300 caractère";
        }
        foreach ($verif_nom_items as $key => $value) {
            if ($value->nom == $nom) {
                $valid = false;
                $error['full_item'] = "Ce service article existe déjà";
            } 
        }

        if ($valid) {
            updateServiceItem($id, $nom, $description, $prix);
            $_SESSION['create_service'] = "Votre modification a été un succes";
            header('Location: /?url=admin/modif-services&id=' . $id . '&type=' . $type);
            exit;
        }
    }

    
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/service/modify_services.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
    unset($_SESSION['create_service']);
}
// Ajouter un services
function adminAddServicesController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Ajouter Services";
    // Recuperer tout les garages
    $garages_nom = selectGarageAll();
    // Recuperer tout les services
    $service_types = recupServiceTypeAll();
    $count_service = serviceTypeCount(); // Nombre des types de services

    // Insertion des services
    if (isset($_POST['form-1'])) {
        $valid = true;
        $error = [];
        
        // Nettoyage
        $nom = trim(ucfirst(htmlspecialchars($_POST['nom_type']))) ?? '';
        
        $verif_nom_types = ifServiceTypesExist($nom); // Vérifie si un service est valid
        

        $service_valid = ['Dépannage', 'Lavage', 'Mécanique'];

        // Vérifier champs vides
        if (
            empty($nom) 
        ) {
            $valid = false;
            $error['full-1'] = 'Veuillez compléter tous les champs';
        }

        elseif (!in_array($nom, $service_valid)) {
            $valid = false;
            $error['full-1'] = 'Erreur! Nom service valide (Dépannage/Lavage/Mécanique)';
        }

        elseif ($count_service == 3) {
            $valid = false;
            $error['full-1'] = 'Désolé le service doit seulement être (Lavage/Dépannage/Mécanique)';
        }

        elseif ($verif_nom_types != false) {
            $valid = false;
            $error['full-1'] = 'Ce type de service existe déjà';
        }

        // Si tout est bon
        if ($valid) {
            // Ici tu mets la requête SQL INSERT
            insertServiceType($nom);
            $_SESSION['create-1'] = "Votre insertion a été un succes";
            header('Location: /?url=admin/add-services');
            exit;

        }
    }
    // Insertion des type de services
    elseif (isset($_POST['form-2'])) {
        $valid = true;
        $error = [];

        // Nettoyage
        $nom = trim(ucfirst(htmlspecialchars($_POST['nom_item']))) ?? '';
        $description = trim(ucfirst(htmlspecialchars($_POST['description']))) ?? '';
        $price = trim(ucfirst(htmlspecialchars($_POST['price']))) ?? '';
        $service = $_POST['service'] ?? '';

        $verif_nom_items = ifServiceItemsExist($nom); // Vérifie si un service item exist déjà
        
        $verif_service_id = verifServiceTypeExist($service);
        // Vérifier champs vides
        if (
            empty($nom) ||
            empty($description) ||
            empty($price) ||
            empty($service) 
        ) {
            $valid = false;
            $error['full-2'] = 'Veuillez compléter tous les champs';
        }

        
        elseif ($verif_nom_items) {
            $valid = false;
            $error['full-2'] = 'Ce service article existe déjà';
        }

        elseif (!$verif_service_id) {
            $valid = false;
            $error['full-2'] = 'Ce type de service n\'exist pas';
        }


        // Si tout est bon
        if ($valid) {
            // Ici tu mets la requête SQL INSERT
            insertServiceItem((int)$service, $nom, $description, $price);
            $_SESSION['create-2'] = "Votre insertion a été un succes";
            header('Location: /?url=admin/add-services');
            exit;
        }
    }
    
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/service/add_services.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create-1']);
    unset($_SESSION['create-2']);
}
// Voir une service
function adminVoirServicesController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $chef_id = (int) $_GET['chef'];
    // TOUT LES EMPLOYEE D'UN CHEF
    $user_one = findChefById($chef_id);
    
    
    $garage = (int) $_GET['garage'];
    // Trouver un garage
    $g = findGarageById($garage);
    // Trouver un service dans un garage
    $services = findServiceGarageById($garage);
    // Trouver un chef dans un garage
    $chef = findChefServiceGarageById($garage);
    $teams = adminfindTeamsById($chef_id);
    
   
    // die;
    // Affiche un employée dans un garage
    $employee = findEmployeeChefGarageById($garage);
    
    $title = "Admin Voir Services";
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/service/voir_services.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}
function adminDeleteServiceItem() {
    // Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $id = (int) $_POST['id'];
    if (isset($_POST['supprime_service_item'])) {
        deleteServiceItem($id);
        $_SESSION['delete-service-item'] = "Votre suppression a été un succes";
        header('Location: /?url=admin/services');
        exit;
    }
}





// Voir les équipes
function adminVoirTeamsController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $chef_id = (int) $_GET['id'];
    // TOUT LES EMPLOYEE D'UN CHEF
    $teams = findEmployeeChefById($chef_id);
    // TOUT LES EMPLOYEE D'UN CHEF
    $user_one = findChefById($chef_id);
    
   
    
    $title = "Admin Voir Services";
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/garage/voir_teams.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}


// Ajouter l'heure d'ouverture du garage
function adminTimeController() {
     //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin RDV";
    // Recuperer tout les garages
    $garages_nom = findGaragesAll();

    // Insertion des services
    if (isset($_POST['btn-time'])) {
        $valid = true;
        $error = [];

        // Nettoyage
        $ouverture =  $_POST['ouverture'] ?? '';
        $fermeture =  $_POST['fermeture'] ?? '';
        $garage = $_POST['garage'] ?? '';
        $jour = $_POST['jour'] ?? '';

        $verify_garage = adminIfExistTimeGarage($garage);

        // Vérifie si un garage est valid
        $verif_garage = verifGarageById($garage);
        // Vérifier champs vides
        if (
            empty($ouverture) ||
            empty($fermeture) ||
            empty($garage) ||
            empty($jour) 
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
        } 


        if ($ouverture > $fermeture) {
            $valid = false;
            $error['full'] = "L'heure n'est pas valide";
        }  
        if ($ouverture < 0 || $ouverture > 24) {
            $valid = false;
            $error['full'] = 'Votre heure d\'ouverture n\'est pas valide';
        }  
        
        if ($fermeture < 0|| $fermeture > 24) {
            $valid = false;
            $error['full'] = 'Votre heure de fermeture n\'est pas valide';
        }

        // Vérifie si un garage est valid
        elseif (!$verif_garage) {
            $valid = false;
            $error['full'] = 'Ce garage est vide';
        } 

        
        // Si tout est bon
        if ($valid) {
            // Ici tu mets la requête SQL INSERT
            if (!$verify_garage) {
                foreach ($jour as $key => $j) {
                    insertTimeGarage($garage, $j, $ouverture, $fermeture);
                }
            } 
            else {
                deleteTimeGarage($garage);
                foreach ($jour as $key => $j) {
                    insertTimeGarage($garage, $j, $ouverture, $fermeture);
                }
            }
            
            
            $_SESSION['create'] = "Votre insertion a été un succes";

        }
    }
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/add_time.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
}


// Pour afficher tout les rendez-vous
function adminRDVController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin RDV";

    $rdv_attente = adminCountEnAttenteRDV();
    $rdv_confirme = adminCountConfirmeRDV();
    $rdv_annule = adminCountAnnuleRDV();
    $count_rdv = adminCountRDV();

    $limit = 10;
    $page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;

    $offset = ($page - 1) * $limit;
    $totalPages = ceil($count_rdv / $limit);
    // var_dump($totalPages);die;

    $all_rdv = adminFindAllRDV($limit, $offset);

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/rdv.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['delete-rdv']);
}
// SUPPRIMER UN CATEGORIE
function adminDeleteRDV() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $id = (int) $_POST['id'];


    if (isset($_POST['supprime_rdv'])) {
        deleteRdvById($id);
        $_SESSION['delete-rdv'] = "Votre suppression a été un succes";
        header('Location: /?url=admin/rdv');
        exit;
    }
    
}
function adminVoirRDVController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    $title = "Admin Voir RDV";

    $id = (int) $_GET['rdv'];

    $rdv = adminFindRDVById($id);
    if (!$rdv) {
        header('Location: /?url=admin/rdv');
        exit;
    }


    if (isset($_POST['confirme_rdv'])) {
        // Demande même date et qui sont en attente et qu'on doit annulez
        $diff_confirme = findDateRDV($id, $rdv->dates, $rdv->garage_id, $rdv->service_id);
        foreach ($diff_confirme as $key => $dc) {
            confirmeRDV('annuler', $dc->id);
        }

        if ($rdv->statut == 'en attente' || $rdv->statut == 'annuler') {
            confirmeRDV('confirmer', $rdv->id);
            header("Location: /?url=admin/voir-rdv&rdv=$rdv->id");
        } else {
            confirmeRDV('annuler', $rdv->id);
            header("Location: /?url=admin/voir-rdv&rdv=$rdv->id");
        }
    } 
    elseif (isset($_POST['annule_rdv'])) {
        confirmeRDV('annuler', $rdv->id);
        header("Location: /?url=admin/voir-rdv&rdv=$rdv->id");
    }

    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/orders/voir_rdv.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}