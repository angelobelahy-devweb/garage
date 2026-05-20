<?php

require_once ROOT . '/database/database.php';
function userFindUserReceiver() {
    $query = "SELECT 
                u.firstname, u.lastname, u.photo, u.id 
                FROM users u 
                LEFT JOIN messages m ON m.user_receiver = u.id
                WHERE role_id = 4";

        $request = Db()->prepare($query);
        $request->execute();
    
        return $request->fetch(PDO::FETCH_OBJ);
}

function userFindUserReceiverById($id) {
   $query = "SELECT * FROM users WHERE id=:id";
   $request = Db()->prepare($query);
   $request->execute([
      ':id' => $id
   ]);
   
   return $request->fetch(PDO::FETCH_OBJ);
}






// Affiche tout les dernier message de tout les utilisateurs
function adminfindAllLastMessageWithDesc($user_connect) {
    $query = "SELECT 
        c.user_receiver,
        c.user_connect,
        c.last_message,
        c.is_vue,
        u.firstname, u.lastname, u.photo
    FROM chats AS c 
    INNER JOIN users AS u 
    ON c.user_connect=u.id
    WHERE c.user_connect != :user_connect
    ORDER BY c.id_createdAt DESC";
    $request = Db()->prepare($query);
    $request->execute([
      ':user_connect' => $user_connect,
    ]);
    return $request->fetchAll(PDO::FETCH_OBJ);
}
function adminIsVue($user_connect, $is_vue) {
    $query = "UPDATE chats SET is_vue = :is_vue
    WHERE user_connect = :user_connect";
    $request = Db()->prepare($query);
    $request->execute([
      ':user_connect' => $user_connect,
      ':is_vue' => $is_vue
    ]);
    return $request->fetch(PDO::FETCH_OBJ);
}
// Nombre de message non lue (izy)
function countMessageNotVue() {
    $sql = "SELECT COUNT(*) AS nb FROM chats WHERE is_vue = 0";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
function findAllLastMessage($user_connect) {
    $query = "SELECT 
        c.user_receiver,
        c.user_connect,
        c.last_message,
        c.is_vue,
        u.firstname, u.lastname, u.photo
    FROM chats AS c 
    INNER JOIN users AS u ON c.user_receiver=u.id
    WHERE c.user_connect = :user_connect";
    $request = Db()->prepare($query);
    $request->execute([
      ':user_connect' => $user_connect,
    ]);
    return $request->fetchAll(PDO::FETCH_OBJ);
}
// Verification du is_vue
function verifIsVue($user_connect) {
    $query = "SELECT 
        c.user_receiver,
        c.user_connect,
        c.last_message,
        c.is_vue,
        u.firstname, u.lastname, u.photo
    FROM chats AS c 
    INNER JOIN users AS u ON c.user_receiver=u.id
    WHERE c.user_connect = :user_connect";
    $request = Db()->prepare($query);
    $request->execute([
      ':user_connect' => $user_connect,
    ]);
    return $request->fetch(PDO::FETCH_OBJ);
}
function findLastMessage($user_receiver, $user_connect) {
   $query = "SELECT * FROM chats 
            WHERE user_receiver=:user_receiver AND user_connect=:user_connect";
    $request = Db()->prepare($query);
    $request->execute([
      ':user_receiver' => $user_receiver,
      ':user_connect' => $user_connect,
    ]);
    return $request->fetch(PDO::FETCH_OBJ);
}

function insertOrUpdateLastMessage($user_receiver, $user_connect, $last_message, $id_createdAt) {

    // Conversation existe ?
    if (findLastMessage($user_receiver, $user_connect)) {

        $sql = "UPDATE chats 
                SET last_message = :last_message, id_createdAt = :id_createdAt
                WHERE 
                (user_receiver = :ur1 AND user_connect = :uc1)
                OR
                (user_receiver = :uc1 AND user_connect = :ur1)";

        $request = Db()->prepare($sql);
        $request->execute([
            ':ur1' => $user_receiver,
            ':uc1' => $user_connect,
            ':last_message' => $last_message,
            ':id_createdAt' => $id_createdAt
        ]);

    } else {

        // Création des DEUX lignes dès le début
        $sql = "INSERT INTO chats (user_receiver, user_connect, last_message, id_createdAt)
                VALUES 
                (:ur, :uc, :lm, :id_createdAt)";

        $request = Db()->prepare($sql);
        $request->execute([
            ':ur' => $user_receiver,
            ':uc' => $user_connect,
            ':lm' => $last_message,
            ':id_createdAt' => $id_createdAt
        ]);
    }
}



// Suppresion d'un message 
function updateTableChat($user_receiver, $user_connect, $last_message) {

      $query = "UPDATE chats SET last_message=:last_message 
                WHERE user_receiver=:user_receiver AND user_connect=:user_connect";
      $request = Db()->prepare($query);
      $request->execute([
        ':user_receiver' => $user_receiver,
        ':user_connect' => $user_connect,
        ':last_message' => $last_message
      ]);
      return true;
}
function updateTableMessage($user_sender, $id, $type = 'content') {
    // Récupérer le message actuel
    $message = getMessageById($id);

    if (!$message || $message->user_sender != $user_sender) {
        return false;
    }

    $content = $message->content;
    $image = $message->image;

    // Supprimer seulement le type demandé
    if ($type === 'content') {
        $content = 'Un message a été supprimé';
    } elseif ($type === 'image') {
        $image = 'Un message a été supprimé';
    }

    // Update final
    $query = "UPDATE messages 
              SET content = :content,
                  image = :image
              WHERE id = :id
              AND user_sender = :user_sender";

    $request = Db()->prepare($query);
    $request->execute([
        ':content' => $content,
        ':image' => $image,
        ':id' => $id,
        ':user_sender' => $user_sender
    ]);

    return true;
}



// Selectionnner le dernier message d'un utilisateur

// MESSAGE

function findAllMessages($user_sender, $user_receiver) {
    $query = "SELECT 
            m.id AS message_id,
            m.user_sender,
            m.user_receiver,
            m.content,
            m.image,
            m.createdAt,
            us.id, us.firstname, us.lastname, us.email,
            ur.id, ur.firstname, ur.lastname, ur.email
        FROM messages AS m
        INNER JOIN users AS us ON us.id = m.user_sender
        INNER JOIN users  AS ur ON ur.id = m.user_receiver
        WHERE (us.id = :user_sender AND ur.id=:user_receiver)
        OR (us.id=:user_receiver AND ur.id=:user_sender)";

        $request = Db()->prepare($query);
        $request->execute([
            ':user_sender' =>  $user_sender,
            ':user_receiver' =>  $user_receiver
        ]);
    
        return $request->fetchAll(PDO::FETCH_OBJ);
}


// Recuperer le dernier ID
function storeMessage($user_sender, $user_receiver, $content, $image) {
    $db = DB();
   $query = "INSERT INTO messages(user_sender, user_receiver, content, image) 
            VALUES (:user_sender, :user_receiver,:content, :image)";
    $request = $db->prepare($query);
    $request->execute([
        ':user_sender' =>  $user_sender,
        ':user_receiver' =>  $user_receiver,
        ':content' => $content,
        ':image' => $image
    ]);
    return $db->lastInsertId();
}
// Pour récupérer le dernier message réel
// Dernier message par date (createdAt DESC LIMIT 1)
function findLastMessageBetweenUsers($user_sender, $user_receiver) {
    $query = "
        SELECT id, content, image, createdAt
        FROM messages
        WHERE 
            (user_sender = :user_sender AND user_receiver = :user_receiver)
            OR
            (user_sender = :user_receiver AND user_receiver = :user_sender)
        ORDER BY createdAt DESC
        LIMIT 1
    ";

    $request = Db()->prepare($query);
    $request->execute([
        ':user_sender' => $user_sender,
        ':user_receiver' => $user_receiver
    ]);

    return $request->fetch(PDO::FETCH_OBJ);
}
function getMessageById($id) {
    $query = "SELECT * FROM messages WHERE id=:id";
    $request = Db()->prepare($query);
    $request->execute([
        ':id' => $id
    ]);
    return $request->fetch(PDO::FETCH_OBJ);
}

