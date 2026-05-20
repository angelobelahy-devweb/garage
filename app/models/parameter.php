<?php 

require_once ROOT . '/database/database.php';
// (izy)
function userSelectInfoServiceClient() {
    $sql = "SELECT `logo`, `location`, `facebook`, `instagram`, `whatsapp` 
            FROM `service_client` WHERE 1";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ);
}
function userSelectServiceClientInSite() {
    $sql = "SELECT email, phone 
            FROM users u 
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name = 'service client'";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ);
}
// Selectionner logo
function adminGetAncienneLogo() {
    $sql = "SELECT logo 
            FROM service_client";
    $query = DB()->prepare($sql);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
    return $result->logo; 
}
// Selectionnez le mot de passe de l'application de l'email
function selectPwdApk() {
    $sql = "SELECT pwd 
            FROM mdp_app";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ);
}
// Modifiez le mot de passe de l'application de l'email
function updatePwdApk($pwd) {
    $sql = "UPDATE mdp_app SET pwd = :pwd";
    $query = DB()->prepare($sql);
    $query->execute([':pwd' => $pwd]);
    return true; // Assure-toi que tu accèdes à la colonne correcte
}
// Modifier logo du site
function adminUpdateLogoServiceClient($logo) {
    $sql = "UPDATE service_client SET logo = :logo";
    $query = DB()->prepare($sql);
    $query->execute([':logo' => $logo]);
    return true;
}

// Modifier un info du service client
function adminUpdateInfoServiceClient($location, $facebook, $instagram, $whatsapp) {
    $sql = "UPDATE service_client SET
            location = :location,
            facebook = :facebook,
            instagram = :instagram,
            whatsapp = :whatsapp";
    $query = DB()->prepare($sql);
    return $query->execute([
        ':location'=> $location,
        ':facebook' => $facebook,
        ':instagram' => $instagram,
        ':whatsapp' => $whatsapp
    ]);
}
function insertAstuces($titre, $description, $icon) {
    $sql = "INSERT INTO astuces (titre, description, icon) 
            VALUES (:titre, :description, :icon)";
    $query = DB()->prepare($sql);
    $query->execute([
        ':titre'=> $titre,
        ':description' => $description,
        ':icon' => $icon
    ]);
    return true;
}
function ifTitreAstuceExist($titre) {
    $sql = "SELECT titre
                FROM astuces WHERE titre = :titre";
    $query = DB()->prepare($sql);
    $query->execute([':titre' => $titre]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Vidéo d'intro
function insertVideoIntro($video) {
    $sql = "INSERT INTO intro_video (video) 
            VALUES (:video)";
    $query = DB()->prepare($sql);
    $query->execute([
        ':video'=> $video
    ]);
    return true;
}
function countIntroVideo() {
    $sql = "SELECT COUNT(id) AS nombre_video
                FROM intro_video";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nombre_video;
}
function countWhyUs() {
    $sql = "SELECT COUNT(id) AS nombre_pourquoi
                FROM why_us";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nombre_pourquoi;
}
function findIntroVideoById($id) {
    $sql = "SELECT *
                FROM intro_video WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ);
}
function findWhyUsById($id) {
    $sql = "SELECT *
                FROM why_us WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ);
}
function findAstuceById($id) {
    $sql = "SELECT *
                FROM astuces WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ);
}

function insertWhy($icon, $titre, $description, $image) {
    $sql = "INSERT INTO why_us (icon, titre, description, image) 
            VALUES (:icon, :titre, :description, :image)";
    $query = DB()->prepare($sql);
    $query->execute([
        ':icon'=> $icon,
        ':titre'=> $titre,
        ':description'=> $description,
        ':image'=> $image
    ]);
    return true;
}
function ifWhyExist($titre) {
    $sql = "SELECT titre
                FROM why_us WHERE titre = :titre";
    $query = DB()->prepare($sql);
    $query->execute([':titre' => $titre]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}