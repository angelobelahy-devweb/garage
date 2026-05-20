<?php
require_once ROOT . '/app/models/admin/utilisateur.php';
require_once ROOT . '/app/models/admin/message.php';

function messageController() {
    if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
        header('Location: /?url=login');
        exit;
    }

    $title = 'send message';

    $lastMessages = findAllLastMessage($_SESSION['user']['id']);
    
    if(isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        // ID du service client
        $sc_id = userFindUserReceiver();
        if($sc_id->id !== $id) {
            header('Location: /?url=message&id='.$sc_id->id);
            exit;
        }
        
        $user_receiver = userFindUserReceiverById($id);
        $messages = findAllMessages($_SESSION['user']['id'],$id);
    }
    
    

    if(isset($_POST['envoye_message'])) {
        $content = trim($_POST['message'] ?? '');
        $image = $_FILES['images'] ?? '';

        
        if(!empty($content) || !empty($image['name'])) {
            if (!empty($image['name'])) {
                $extension_valid = ['jpg', 'jpeg', 'png'];

                // Récupération infos image
                $path_image = pathinfo($image['name']);
                $extension_image = strtolower($path_image['extension']);
                $nom_image = rand() . '-' . $path_image['filename'] . '.' . $extension_image;
                $chemin = ROOT . '/public/uploads/image/message/' . $nom_image;
                move_uploaded_file($image['tmp_name'], $chemin);
                
            } 
            if (empty($image['name'])) {
                $nom_image = '';
            }
            $message_id = storeMessage(
                $_SESSION['user']['id'],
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
                $id,
                $_SESSION['user']['id'],
                $lastMessageText,
                $id_createdAt->createdAt
            );


            $verif_vue = verifIsVue($_SESSION['user']['id']);
    
            if (isset($verif_vue) && $_SESSION['user']['id'] === $verif_vue->user_connect) {
                adminIsVue($_SESSION['user']['id'], 0);
            }
            header('Location: /?url=message&id='.$id);

        }
    }
    require_once ROOT . '/views/layouts/header.php';
    require_once ROOT . '/views/message.php';
    require_once ROOT . '/views/layouts/footer.php';
}

// Supprimer un message
function userDeleteMessageController() {

    if (!isset($_SESSION['user'])) {
        header('Location: /?url=login');
        exit;
    }

    $messageId = (int) $_POST['id'];
    $userId = $_SESSION['user']['id'];
    $sc_id = userFindUserReceiver();

    // 1. Récupérer le message
    $message = getMessageById($messageId);

    $ancienne_image = findAncienneImage('image', 'messages', $messageId);
    // Supprimer l'ancienne image si elle existe
    if (isset($ancienne_image)) {
        unlink(ROOT . '/public/uploads/image/message/' . $ancienne_image); // Supprimer l'ancienne image
    }

    if (!$message || $message->user_sender != $userId) {
        header('Location: /?url=message&id=' . $sc_id->id);
        exit;
    }

    // 2. Dernier message de la conversation
    $lastMessage = findLastMessageBetweenUsers($userId, $sc_id->id);

    // 3. Supprimer le message (soft delete)
    if(isset($_POST['delete_type']) && in_array($_POST['delete_type'], ['content','image'])) {
        $type = $_POST['delete_type'];
    } else {
        $type = 'content'; // valeur par défaut
    }

    updateTableMessage($userId, $messageId, $type);


    // 4. Mettre à jour le last_message seulement si nécessaire
    if ($lastMessage && $lastMessage->id == $messageId) {

        updateTableChat(
            $sc_id->id,
            $userId,
            'Un message a été supprimé'
        );
    }

    header('Location: /?url=message&id=' . $sc_id->id);
    exit;
}



