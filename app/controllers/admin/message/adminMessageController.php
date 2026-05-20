<?php
require_once ROOT . '/app/models/admin/utilisateur.php';

function adminMessageController() {
    //  Sécurité
    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }
    $title = "Admin Message";

    // TABLE : messages
    $sc_id = userFindUserReceiver(); // user_sender 

    // var_dump($sc_id->id);die;
    if(isset($_GET['user_receiver'])) {
        $id = (int)$_GET['user_receiver'];
        $user_receiver = findUserById($id);
        
        $messages = findAllMessages($id, $sc_id->id);
        
        $verif_vue = verifIsVue($id);
        // var_dump($verif_vue);die;
    
        if ($verif_vue != false && $id === $verif_vue->user_connect) {
            adminIsVue($id, 1);
        }
    }
    if ($sc_id != false) {
        $lastMessages = adminfindAllLastMessageWithDesc($sc_id->id);
    }

        

    if(isset($_POST['envoye_message'])) {
        $content = htmlspecialchars($_POST['message']) ?? '';
        $image = $_FILES['images'] ?? '';

        if(!empty($content) || !empty($image['name'])) {
            if (!empty($image['name'])) {
                $extension_valid = ['jpg', 'jpeg', 'png', 'gif'];
                // Récupération infos image
                $path_image = pathinfo($image['name']);
                $extension_image = strtolower($path_image['extension']);
                if (!in_array($extension_image, $extension_valid)) {
                    echo '<script>
                            alert("L\'extension de l\'image n\'est pas valid");
                            window.location="/?url=admin/message";
                        </script>';
                    exit;
                }
                // Vérification de l'image
                $tailleMax = 2 * 480 * 480;
                if ($image['size'] > $tailleMax) {
                    echo '<script>
                                alert("Votre image est trop volumineux");
                                window.location="/?url=admin/message";
                        </script>';
                    exit;
                }
                $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
                $chemin = ROOT . '/public/uploads/image/message/' . $nom_image;
                move_uploaded_file($image['tmp_name'], $chemin);
                
            } 

            if (empty($image['name'])) {
                $nom_image = '';
            }

            $message_id = storeMessage(
                $sc_id->id,
                $id,
                $content,
                 $nom_image
            );

            if (empty($content) && !empty($image['name']) ||
                !empty($content) && !empty($image['name'])) {
                $lastMessageText = 'Une photo a été envoyée';
            } 
            elseif (!empty($content) && empty($image['name'])) {
                $lastMessageText = $content;
            }

            $id_createdAt = getMessageById($message_id);

            insertOrUpdateLastMessage(
                $sc_id->id,
                $id,
                $lastMessageText,
                $id_createdAt->createdAt
            );


            header("Location: /?url=admin/message&user_receiver=$id");

        }
    }

    // var_dump($user_one);die;
    require_once ROOT . '/views/admin/layouts/header.php';
    require_once ROOT . '/views/admin/message/messages.php';
    require_once ROOT . '/views/admin/layouts/footer.php';
}

// Supprimer un message
function adminDeleteMessageController() {

    if (!isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    // TABLE : messages
    $id = (int) $_POST['user_receiver']; // id
    $service_client = userFindUserReceiver();
    $user_sender = $service_client->id; // user_sender
    $user_receiver = (int) $_POST['lien_page']; // user_receiver
    // 1. Récupérer le message
    $message = getMessageById($id);
    
    $ancienne_image = findAncienneImage('image', 'messages', $id);
    // Supprimer l'ancienne image si elle existe
    if (isset($ancienne_image)) {
        unlink(ROOT . '/public/uploads/image/message/' . $ancienne_image); // Supprimer l'ancienne image
    }
    if (!$message || $message->user_sender != $user_sender) {
        header('Location: /?url=admin/message&user_receiver=' . $user_receiver);
        exit;
    }

    // 2. Dernier message de la conversation
    $lastMessage = findLastMessageBetweenUsers($user_receiver, $user_sender);

    // 3. Supprimer le message (soft delete)
    if(isset($_POST['delete_type']) && in_array($_POST['delete_type'], ['content','image'])) {
        $type = $_POST['delete_type'];
    } else {
        $type = 'content'; // valeur par défaut
    }

    updateTableMessage($user_sender, $id , $type);


    // 4. Mettre à jour le last_message seulement si nécessaire
    if ($lastMessage && $lastMessage->id == $id) {

        updateTableChat(
            $user_sender,
            $user_receiver,
            'Un message a été supprimé'
        );
    }

    header('Location: /?url=admin/message&user_receiver=' . $user_receiver);
    exit;
}

