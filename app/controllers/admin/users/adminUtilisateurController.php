<?php

use BcMath\Number;
require_once ROOT . '/app/models/admin/utilisateur.php';

function adminUtilisateurController()
{
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    

    $title = "Admin Utilisateur";

    // Statistiques
    $user_count  = userCount();
    $client_count = clientCount();
    $admin_count = adminCount();

    // Pagination
    $limit = 10;

    // Filtre par rôle
    $role = $_GET['role'] ?? 'all';
    $tab_role = ['all', 'utilisateur', 'admin', 'service client'];
    if (isset($_GET['role']) && !in_array($role, $tab_role)) {
        header("Location: /?url=admin/utilisateur");
        exit;
    }
    // Page actuelle 
    $page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
    // Offset
    $offset = ($page - 1) * $limit;
    $totalUsers = countUsersByRole($role);
    $totalPages = ceil($totalUsers / $limit);
    if (isset($_GET['page']) && $_GET['page'] > $totalPages || 
        isset($_GET['page']) && $_GET['page'] <= 0) {
        header("Location: /?url=admin/utilisateur");
        exit;
    }

    // Récupération des utilisateurs (pagination + filtre)
    $user_all = getUsersPaginatedFiltered($role, $limit, $offset);

    // Chargement des vues
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/users/user.php';
    require_once ROOT . '/views/admin/layouts/footer.php';

    // Nettoyage message session
    unset($_SESSION['delete']);
}

function adminCreerUtilisateurController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Create User";
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $valid = true;
        $error = [];

        // Nettoyage
        $nom = trim(ucfirst(htmlspecialchars($_POST['nom']))) ?? '';
        $prenom = trim(ucfirst(htmlspecialchars($_POST['prenom']))) ?? '';
        $email = trim(htmlspecialchars($_POST['email'])) ?? '';
        $password = trim(htmlspecialchars($_POST['password'])) ?? '';
        $phone = trim(htmlspecialchars($_POST['phone'])) ?? '';
        $role = $_POST['role'] ?? '';
        $photo = $_FILES['photo'];

        $count_sc = clientCount();

        
        // Extraction du domaine (ex : gmail.com)
        $domain = substr(strrchr($email, "@"), 1);

        // Vérifier si un role existe
        $tab_role = [1, 4, 5];

        // Vérifier si l'email ou numéro existe 
        $exist = ifGarageUsersExist($email, $phone);

        // Vérification du numéro de téléphone
        $valid_phone = ['032', '033', '034', '038'];
        $verif_phone = substr($phone, 0, 3);

        // Vérification de l'image
        $tailleMax = 2 * 1024 * 1024;
        
        // Vérifier si tout les sont vide ou pas
        if (
            empty($nom) || 
            empty($prenom) ||
            empty($email) ||
            empty($password) ||
            empty($phone) ||
            empty($role)
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
        } 

        // Vérification du nom
        if (!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/", $nom)) {
            $valid = false;
            $error['full'] = "Votre nom n'est pas valide";
        }
        if (strlen($nom) > 20) {
            $valid = false;
            $error['full'] = "Votre nom est trop long";
        }
        
        // Vérification du prénom
        if (!preg_match("/^[a-zA-ZÀ-ÿ' -]+$/", $prenom)) {
            $valid = false;
            $error['full'] = "Votre prénom n'est pas valide";
        }
        if (strlen($prenom) > 20) {
            $valid = false;
            $error['full'] = "Votre prénom est trop long";
        }

        // Vérification de l'email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $valid = false;
            $error['full'] = "Votre email n'est pas valide";
        } 
        
        // Empêche .com.com, .fr.fr, etc.
        if (preg_match('/(\.[a-z]{2,})\1+$/i', $domain)) {
            $valid = false;
            $error['full'] = "Le domaine de l'email n'est pas valide";
        }

        // Vérifier si un role existe
        if (!empty($role)) {
            if (!in_array($role, $tab_role)) {
                $valid = false;
                $error['full'] = 'Veuillez entrez un role valid';
            }
        } 

        // Vérifier si l'email ou numéro existe 
        if ($exist) {
            if ($exist->email == $email) {
                    $valid = false;
                    $error['full'] = "L'email que vous avez entrez est déjà utilisé";
            }elseif ($exist->phone == $phone) {
                $valid = false;
                $error['full'] = "Le numero que vous avez entrez est déjà utilisé";
            }
        }

        // Vérification du numéro de téléphone
        if (
            !in_array($verif_phone, $valid_phone) || 
            strlen($phone) > 10 || 
            strlen($phone) < 10 || 
            is_numeric($phone) == false
        ) {
            $valid = false;
            $error['full'] = 'Votre numéro n\'est pas valid';
        }
        
        
        // Vérification de l'image
        if (!empty($photo['name'])) {
            $extension_valid = ['jpg', 'jpeg', 'png'];
            // Récupération infos image
            $path_image = pathinfo($photo['name']);
            $extension_image = strtolower($path_image['extension']);
            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['full'] = 'Extension invalide (jpg/jpeg/png)';
            } 
            elseif ($photo['size'] > $tailleMax) {
                $valid = false;
                $error['full'] = "La taille de l'image est trop volumineux";
            }
        }
        // Vérification du service client
        if ($role == 4 && isset($count_sc)) {
            $valid = false;
            $error['full'] = 'Le service client est limité à 1';
        }
        
        // Si tout est bon
  
        if ($valid) {
            // Upload image
            if (empty($photo['name'])) {
                $nom_image = 'profil-default.png';
            } else {
                $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
                $chemin = ROOT . '/public/uploads/image/profil/' . $nom_image;
                move_uploaded_file($photo['tmp_name'], $chemin);
            }

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // INSERTION DES UTILISATEURS (utilisateur, service client, admin)
            adminInsertUtilisateur(
                $nom,
                $prenom,
                $email,
                $password_hash,
                $phone,
                $nom_image,
                $role
            );

            $error['create'] = "Votre insertion a été un succès";
        }

    }
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/users/creer_user.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}
function adminVoirUtilisateurController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Voir User";
    $id = (int) $_GET['id'];
    // SELECTIONNEZ UNE SEULE USER
    $user_one = findUserById($id);
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/users/voir_user.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}
function adminModifierUtilisateurController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Modifie User";
    $id = (int) $_GET['id'];
    // SELECTIONNEZ UNE SEULE USER
    $user_one = findUserById($id);
    if (!$user_one->id) {
        header('Location: /?url=admin/utilisateur');
        exit;
    }
    if (isset($_POST['btn_info'])) {
        $valid = true;
        $error = [];

        $nom = trim(ucfirst(htmlspecialchars($_POST['nom']))) ?? '';
        $prenom = trim(ucfirst(htmlspecialchars($_POST['prenom']))) ?? '';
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
            header("Location: /?url=admin/modifier-utilisateur&id=" . $user_one->id);
            exit;
        }

    }
    if (isset($_POST['btn_password'])) {
        $valid = true;
        $error = [];


        $password = trim(htmlspecialchars($_POST['password'])) ?? '';
        $password_new = trim(htmlspecialchars($_POST['password_new'])) ?? '';
        $password_confirm = trim(htmlspecialchars($_POST['password_confirm'])) ?? '';
     
        // Vérification du mot de passe
        $old_password = checkPasswordExistsModif($user_one->password, $user_one->id);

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
            header("Location: /?url=admin/modifier-utilisateur&id=" . $user_one->id);
            exit;
        }

    }
    if (isset($_POST['btn_role'])) {
        $valid = true;
        $error = [];

        $role = $_POST['role'] ?? '';

        // Vérifier champs vides
        $tab_role = [1, 4, 5];
       
        if (!empty($role)) {
            if (!in_array($role, $tab_role)) {
                $valid = false;
                $error['full_role'] = 'Veuillez entrez un role valid';
            }
            
        } 

        // Si tout est bon
  
        if ($valid) {
            updateRoleUser($role, $id);
            $_SESSION['create_role'] = "Votre modification a été un succès";
            header("Location: /?url=admin/modifier-utilisateur&id=" . $user_one->id);
            exit;
        }

    }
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
            header("Location: /?url=admin/modifier-utilisateur&id=" . $user_one->id);
            exit;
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

            // Vérification de l'image
            $tailleMax = 2 * 1024 * 1024;

            if (!in_array($extension_image, $extension_valid)) {
                $valid = false;
                $error['full-profil'] = 'Extension invalide (jpg/jpeg/png)';
            }
            elseif ($photo['size'] > $tailleMax) {
                $valid = false;
                $error['full'] = "La taille de l'image est trop volumineux";
            }
        } else {
            $valid = false;
            $error['full_profil'] = 'Veuillez selectionnez une image';
        }
        
        // Si tout est bon
        if ($valid) {
            // Récupérer le nom de l'ancienne image de l'utilisateur
            $ancienne_image = findAncienneImage('photo', 'users', $user_one->id);
            // Supprimer l'ancienne image si elle existe
            if (isset($ancienne_image) && $ancienne_image != 'profil-default.png') {
                unlink(ROOT . '/public/uploads/image/profil/' . $ancienne_image); // Supprimer l'ancienne image
            }

            $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
            $chemin = ROOT . '/public/uploads/image/profil/' . $nom_image;
            move_uploaded_file($photo['tmp_name'], $chemin);
            updateProfilUser($nom_image, $id);
            $_SESSION['create_profil'] = "Votre modification a été un succès";

            header("Location: /?url=admin/modifier-utilisateur&id=" . $user_one->id);
            exit;
        }

    }
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/users/modifier_user.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
    unset($_SESSION['create']);
    unset($_SESSION['create_password']);
    unset($_SESSION['create_role']);
    unset($_SESSION['create_statut']);
    unset($_SESSION['create_profil']);
}
