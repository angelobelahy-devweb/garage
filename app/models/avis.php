<?php 

require_once ROOT . '/database/database.php';
function insertAvisClient($user_id, $message_client, $nbr_avis) {
    $sql = "INSERT INTO `avis`
                                (`user_id`, 
                                `message_client`, 
                                `nbr_avis`)
                         VALUES
                                (:user_id,
                                :message_client,
                                :nbr_avis)";
            $query = DB()->prepare($sql);
            $query->execute([
              ':user_id' => $user_id,
              ':message_client' => $message_client,
              ':nbr_avis' => $nbr_avis
            ]);
            return true;
}
// AVIS
function findAllAvis() {
    $sql = "SELECT CONCAT(u.firstname, ' ', u.lastname) AS nom, u.photo, u.id,
                     a.message_client AS message, a.nbr_avis AS avis, a.is_display
              FROM users u
              JOIN avis a ON a.user_id = u.id
              WHERE a.is_display = 1";
            $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// 
function afficheAvis($is_display, $id) {
    $sql = "UPDATE avis SET is_display = :is_display WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute(
      [
                ':is_display' => $is_display,
                ':id' => $id
              ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}