<?php 

require_once ROOT . '/app/models/user.php';

function logoutController() {
    session_destroy();
    unset($_SESSION["user"]);
    header('Location: /?url=login');
    exit;
}

function registerController() {
   if (isset($_SESSION['user'])) {
        header('Location: /?url=accueil');
    }
    
    $title = "inscription";
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $valid = true;
        $error = [];

        $nom           = trim(ucfirst(htmlspecialchars($_POST['nom'] ?? '')));
        $prenom        = trim(ucfirst(htmlspecialchars($_POST['prenom'] ?? '')));
        $email         = trim(htmlspecialchars($_POST['email'])) ?? '';
        $password      = trim(htmlspecialchars($_POST['password'] ?? ''));
        $conf_password = trim(htmlspecialchars($_POST['conf_password'] ?? ''));
        $phone         = str_replace([' ', '-'], '', $_POST['phone'] ?? '');

        
        // Extraction du domaine (ex : gmail.com)
        $domain = substr(strrchr($email, "@"), 1);

        // Vérifier si l'email ou numéro existe 
        $exist = ifGarageUsersExist($email, $phone);

        // Vérification du numéro de téléphone
        $valid_phone = ['032', '033', '034', '038'];
        $verif_phone = substr($phone, 0, 3);

        if (
            empty($nom) ||
            empty($prenom) ||
            empty($email) ||
            empty($password) ||
            empty($conf_password) ||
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

        // Vérification du mot de passe
        elseif ($password !== $conf_password) {
            $valid = false;
            $error['full'] = 'Les mots de passe ne correspondent pas';
        } 
        elseif (strlen($password) < 6) {
            $valid = false;
            $error['full'] = "Votre mot de passe doit contenir au moins 6 caractere";
        }

        

        // Si tout est bon
  
        if ($valid) {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            createUser(
                $nom,
                $prenom,
                $email,
                $password_hash,
                $phone
            );
            $user = findUserByEmail($email);
            if (!$user) {
                exit('Utilisateur introuvable');
            }

            if (!password_verify($password, $user->password)) {
                exit('Mot de passe incorrect');
            }

            
           
            // Redirection selon le rôle
            if ($user->role_id == '1') {
                // Session unique
                $_SESSION['admin'] = [
                    'id'    => $user->id,
                    'firstname'    => $user->firstname,
                    'lastname'    => $user->lastname,
                    'email' => $user->email,
                    'photo' => $user->photo,
                    'phone' => $user->phone,
                    'password' => $user->password,
                    'role_id' => $user->role_id
                ];
                
                header('Location: /?url=admin/dashboard');
            } else {
                // Session unique
                $_SESSION['user'] = [
                    'id'    => $user->id,
                    'firstname'    => $user->firstname,
                    'lastname'    => $user->lastname,
                    'email' => $user->email,
                    'photo' => $user->photo,
                    'phone' => $user->phone,
                    'password' => $user->password,
                    'role_id' => $user->role_id
                ];
                header('Location: /?url=accueil');
            }
            exit;

            // $error['create'] = "Votre insertion a été un succès";
        }

    }
    require_once ROOT . "/views/layouts/header.php"; 
    require_once ROOT . "/views/auth/register.php";
    require_once ROOT . "/views/layouts/footer.php";

}

