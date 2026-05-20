<?php
require_once ROOT . '/app/models/user.php';
function loginController() {
    if (isset($_SESSION['user']) || isset($_SESSION['admin'])) {
        header('Location: /?url=accueil');
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $error = []; // Pour extraire les donnée de notre formulaire
        $valid = (bool) true;

        $email = htmlspecialchars(trim($_POST['email'])) ?? '';
        $pwd = htmlspecialchars(trim($_POST['password'])) ?? '';
        
        if (empty($email)) {
            $valid = false;
            $error['full'] = "Ce champs ne peux pas être vide";
        }

        if (empty($pwd)) { 
            $valid = false;
            $error['full'] = "Ce champs ne peux pas être vide";
        }

        
        if (!empty($email) && !empty($pwd)) {
            
            $verify = verifyUser($email);
            
            if (!$verify) {
                $valid = false;
                $error['full'] = "Votre email ou password est incorrect";
            } else {
                if (!password_verify($pwd, $verify->password)) {
                    $valid = false;
                    $error['full'] = "Votre email ou password est incorrect";
                }
            }
        }

        // Tout est OK
        if ($valid) {

            $user = findUserByEmail($email);
            if (!$user) {
                exit('Utilisateur introuvable');
            }

            if (!password_verify($pwd, $user->password)) {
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
        }

    }

    $title = "connexion";
    require_once ROOT . "/views/layouts/header.php"; 
    require_once ROOT . "/views/auth/login.php";
    require_once ROOT . "/views/layouts/footer.php";

}