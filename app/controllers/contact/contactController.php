<?php

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



require_once ROOT . '/PHPMailer/src/Exception.php';
require_once ROOT . '/PHPMailer/src/PHPMailer.php';
require_once ROOT . '/PHPMailer/src/SMTP.php';

require_once ROOT . '/app/models/parameter.php';


function contactController() {
    $title = "contact";
    $successMessage = '';
    $errorMessage = '';

    // Vérifie si le formulaire a été soumis
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = ucfirst(htmlspecialchars(trim($_POST['nom'] ?? '')));
        $email = htmlspecialchars(trim($_POST['email'] ?? ''));
        $message = ucfirst(htmlspecialchars(trim($_POST['message'] ?? '')));


        // Crée une instance PHPMailer
        $mail = new PHPMailer(true);

        if (
            empty($nom) ||
            empty($email) ||
            empty($message)
        ) {
            $errorMessage = "Veuillez completez tout les champs";
        } 
        elseif (strlen($nom) > 21) {
            $errorMessage = "Votre nom est trop long. Minimum 20 charactere";
        }
        elseif (strlen($message) > 100) {
            $errorMessage = "Votre message est trop long. Minimum 99 charactere";
        }
        else {
            $service_client = userSelectServiceClientInSite();
            $select_pwd = selectPwdApk(); 

            try {
                // Paramètres du serveur
                $mail->isSMTP();                                            // Envoi via SMTP
                $mail->Host       = 'smtp.gmail.com';                        // Serveur SMTP
                $mail->SMTPAuth   = true;                                    // Authentification SMTP
                $mail->Username   = $service_client->email;                // Ton email Gmail
                $mail->Password   = $select_pwd->pwd;                      // Mot de passe d'application
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;          // Chiffrement TLS
                $mail->Port       = 587;                                     // Port pour STARTTLS

                // Destinataires
                $mail->setFrom($service_client->email, 'Garage Auto');     // Ton email et ton nom
                $mail->addAddress($email);                                   // Email de l'utilisateur

                // Ajouter une image en tant qu'attachement
                $imagePath = ROOT . '/public/assets/img/logo.png';  // Utiliser ROOT pour chemin absolu
                if (file_exists($imagePath)) {
                    $mail->addEmbeddedImage($imagePath, 'logo_id', 'logo.png');
                } else {
                    $errorMessage = "L'image n'a pas été trouvée : $imagePath";
                }

                // Contenu du message
                $mail->isHTML(true);                                         // Format HTML
                $mail->Subject = 'Envoye d\'aide pour les visiteurs du site de garage';
                $mail->Body    = '
                    <html>
                    <body>
                        <h2>Bonjour <span style="color: #26678dd2">' . htmlspecialchars($nom) . '</span>, et bienvenue à notre service</h2>
                        <p>Nous avons bien reçu votre message :</p>
                        <div style="background-color: #26678dd2; padding: 1rem;"><i>"' . nl2br(htmlspecialchars($message)) . '"</i></div>
                        <p>Nous vous répondrons dans les plus brefs délais.</p>
                        <h3>Voici notre logo :</h3>
                        <img src="cid:logo_id" style="width: 50%; height: auto; object-fit: contain;" alt="Logo">
                    </body>
                    </html>';
                $mail->AltBody = 'Bonjour, votre message a bien été reçu. Nous vous répondrons dans les plus brefs délais.';

                // Envoi de l'email
                if ($mail->send()) {
                    $successMessage = "L'email a été envoyé avec succès.";
                }
            } catch (Exception $e) {
                // $errorMessage = "Le message n'a pas pu être envoyé. Erreur : {$mail->ErrorInfo}";
                $errorMessage = "Le message n'a pas pu être envoyé. Erreur : email n'existe pas";
            }
        }
    }

    // Inclure les vues
    require_once ROOT . "/views/layouts/header.php"; 
    require_once ROOT . "/views/contact/contact.php"; // Transmettre le message à la vue
    require_once ROOT . "/views/layouts/footer.php";
    
}