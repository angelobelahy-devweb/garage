<?php
require_once ROOT . '/app/models/admin/utilisateur.php';

function profilController() {
    if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = 'profil';
    // L'utilisateur connecter
    
    if (isset($_SESSION['user'])) {
        $user_one = findUserById( $_SESSION['user']['id']);
    } elseif (isset($_SESSION['admin'])) {
        $user_one = findUserById( $_SESSION['admin']['id']);
    }
    // var_dump($user_one->email);die;
    if (isset($_POST['btn-info'])) {
        $valid = true;
        $error = [];

        $nom = trim(ucfirst(htmlspecialchars($_POST['nom']))) ?? '';
        $prenom = trim(ucfirst(htmlspecialchars($_POST['prenom']))) ?? '';
        $email = trim(htmlspecialchars($_POST['email'])) ?? '';
        $phone = trim(htmlspecialchars($_POST['phone'])) ?? '';
        
        
        // Vérifier email / téléphone
        $exist = verifyEmailOrPhoneExists($email, $phone, $_SESSION['user']['id']);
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
                $error['full'] = "L'email que vous avez entrez est déjà utilisé";
            }elseif ($exist->phone === $phone) {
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
        
        // Si tout est bon
  
        if ($valid) {

            updateInfoUser(
                $nom,
                $prenom,
                $email,
                $phone,
                $_SESSION['user']['id']
            );

            $_SESSION['create-info'] = "Votre modification a été un succès";
            header("Location: /?url=profil");
            exit;
        }

    }
    if (isset($_POST['btn-password'])) {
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
                $_SESSION['user']['id']
            );
            $_SESSION['create-password'] = "Votre modification a été un succès";
            header("Location: /?url=profil");
            exit;
        }

    }
    if (isset($_POST['btn-profil'])) {
        $valid = true;
        $error = [];
        $photo = $_FILES['photo-user'];

        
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
                $error['full-profil'] = "La taille de l'image est trop volumineux";
            }
        } else {
            $valid = false;
            $error['full-profil'] = 'Veuillez selectionnez une image';
        }
        
        // Si tout est bon
  
        if ($valid) {
            // Récupérer le nom de l'ancienne image de l'utilisateur
            $ancienne_image = findAncienneImage('photo', 'users', $_SESSION['user']['id']);
            // Supprimer l'ancienne image si elle existe
            if (isset($ancienne_image) && $ancienne_image != 'profil-default.png') {
                unlink(ROOT . '/public/uploads/image/profil/' . $ancienne_image); // Supprimer l'ancienne image
            }

            $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
            $chemin = ROOT . '/public/uploads/image/profil/' . $nom_image;
            move_uploaded_file($photo['tmp_name'], $chemin);
            updateProfilUser($nom_image, $_SESSION['user']['id']);
            $_SESSION['create-profil'] = "Votre modification a été un succès";
            header("Location: /?url=profil");
            exit;
        }

    }
    require_once ROOT . "/views/layouts/header.php"; 
    require_once ROOT . "/views/home/profil.php";
    require_once ROOT . "/views/layouts/footer.php";
    unset($_SESSION['create-info']);
    unset($_SESSION['create-password']);
    unset($_SESSION['create-profil']);

}

function UserVoirRendezVous() {
    if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    if (isset($_SESSION['admin'])) {
        header('Location: /?url=profil');
        exit;
    }
    $title = "Rendez-vous";

    $limit = 4;

    $count_rdv = userCountRendezVous($_SESSION['user']['id']);

    $page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;

    $offset = ($page - 1) * $limit;

    $totalPages = ceil($count_rdv / $limit);

    // All Rendez vous
    $all_rdv = userAllRendezVous($_SESSION['user']['id'], $limit, $offset);

    require_once ROOT . '/views/layouts/header.php';
    require_once ROOT . '/views/services/rendez_vous.php';
    require_once ROOT . '/views/layouts/footer.php';
    unset($_SESSION['delete-rdv']);
}
function deleteRDV() {
    //  Sécurité
    if (!isset($_SESSION['user'])) {
        header('Location: /?url=login');
        exit;
    }

    $id = (int) $_POST['id'];
    if (isset($_POST['supprime_rdv'])) {
        deleteRdvById($id);

        $_SESSION['delete-rdv'] = "Votre suppression a été un succes";

        // 🔥 rester sur la page actuelle
        header('Location: /?url=vos-rendez-vous');
        // header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
}
function UserVoirRendezVousDetail() {
    if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    if (isset($_SESSION['admin'])) {
        header('Location: /?url=profil');
        exit;
    }
    $title = "Rendez-vous";
    $id = (int) $_GET['id'];

    $rdv = adminFindRDVById($id);
    if (!$rdv) {
        header('Location: /?url=vos-rendez-vous');
        exit;
    }
    
    require_once ROOT . '/views/layouts/header.php';
    require_once ROOT . '/views/services/voir_rdv.php';
    require_once ROOT . '/views/layouts/footer.php';
}