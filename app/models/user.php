<?php 

require_once ROOT . '/database/database.php';
function createUser($nom, $prenom, $email, $password_hash, $phone) {
 
   $role = 5;
    
    $sql = 'INSERT INTO `users`
            (`firstname`, 
            `lastname`, 
            `email`, 
            `password`, 
            `phone`, 
            `role_id`) 
            VALUES 
            (:nom,
             :prenom,
             :email, 
             :password,
             :phone,
             :role)';
    $query = DB()->prepare($sql);
    $query->execute([
        ':nom'=> $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':password' => $password_hash,
        ':phone' => $phone,
        ':role' => $role
    ]);
    return true;
}
// vérifier email OU téléphone déjà existant pour la création
function userEmailOrPhoneExists($email, $phone)
{
    $sql = "
        SELECT email, phone
        FROM users
        WHERE email = :email
           OR phone = :phone
        LIMIT 1
    ";

    $query = DB()->prepare($sql);
    $query->execute([
        ':email' => $email,
        ':phone' => $phone
    ]);

    return $query->fetch(PDO::FETCH_OBJ);
}
function insertMessage($message, $nom_image, $user_send) {
 
   $role = 1;
    
    $sql = 'INSERT INTO `messages`(
                 `user_send`, 
                 `user_received`, 
                 `content`, 
                 `image`) 
                 VALUES (:user_send,
                        :user_received,
                        :message, 
                        :nom_image)';
    $query = DB()->prepare($sql);
    $query->execute([
        ':user_send'=> $user_send,
        ':user_received' => $role,
        ':message' => $message,
        ':nom_image' => $nom_image
    ]);
    return true;
}

// Requête pour trouver un email
function findUserByEmail($email) {
    $query = "SELECT u.*, r.role_name 
            FROM users u 
            JOIN roles r ON r.id = u.role_id
            WHERE u.email = :email LIMIT 1";
    $query = DB()->prepare($query);
    $query->execute([
        ":email"=> $email
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Vérification si l'email et password correspand
function verifyUser($email) {
    $query = "SELECT `email`, `password` FROM `users` WHERE `email` = :email";
    $query = DB()->prepare($query);
    $query->execute([
        ":email"=> $email
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// vérifier email OU téléphone déjà existant pour la modification
function verifyEmailOrPhoneExists($email, $phone, $id)
{
    $sql = "
        SELECT email, phone
        FROM users
        WHERE (email = :email
           OR phone = :phone)
        AND (id != :id)
    ";

    $query = DB()->prepare($sql);
    $query->execute([
        ':email' => $email,
        ':phone' => $phone,
        ':id' => $id
    ]);

    return $query->fetch(PDO::FETCH_OBJ);
}

// Selectionnez tout les garages
function findAllGarage() {
    $sql = "SELECT * FROM garages ORDER BY createdAt DESC LIMIT 3";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Selectionnez tout les services
function userServiceAll() {
    $sql = "SELECT
                st.nom, st.icon,
                si.description
            FROM service_types st
            JOIN service_items si ON st.id = si.service_id
            GROUP BY st.nom,si.description";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Selectionnez tout les videos d'intro
function findVideoIntroAll() {
    $sql = "SELECT
                *
            FROM intro_video";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Pourquoi nous
function findWhyUsAll() {
    $sql = "SELECT
                *
            FROM why_us";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Trouver tout service dans un garage
function groudServiceById($id, $service_id) {
    $sql = "SELECT si.prix
                FROM garages g 
                INNER JOIN garage_services gs ON gs.garage_id = g.id
                INNER JOIN service_types st ON gs.service_id = st.id
                LEFT JOIN service_items si ON si.service_id = st.id
                WHERE g.id = :id AND si.service_id = :service_id
                GROUP BY si.prix
                ";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':service_id' => $service_id
    ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Affiche un chef par l'id
function userFindGarageById($id) {
    $sql = "SELECT 
            u.id, u.lastname, u.firstname, u.createdAt, u.photo, u.email, u.statut, u.phone,
            r.role_name,
            g.id AS garage_id, g.nom AS nom_garage,
            g.location,
            st.nom AS nom_service
        FROM users u 
        INNER JOIN roles r ON r.id = u.role_id
        INNER JOIN chef_garages cg ON u.id = cg.chef_id
        INNER JOIN garages g ON g.id = cg.garage_id
        INNER JOIN service_types st 
        INNER JOIN garage_services gs ON st.id = gs.garage_id

        WHERE (r.role_name = 'chef' OR cg.chef_id NOT IN (SELECT chef_id FROM chef_garages)) AND g.id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Recuperer tout les services avec id
function userFindServiceTypeAllWithId($id) {
    $sql = "SELECT st.nom, st.id, st.description
                FROM users u 
                INNER JOIN chef_garages cg ON cg.chef_id = u.id
                INNER JOIN garages g ON cg.garage_id = g.id
                INNER JOIN service_types st
                INNER JOIN garage_services gs ON gs.service_id = st.id
                WHERE g.id = :id AND g.id = gs.garage_id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Recuperer tout les services avec id
function userListServiceType() {
    $sql = "SELECT 
                id,
                nom
            FROM service_types
            ORDER BY nom ASC";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// TOUT LES EMPLOYEE D'UN CHEF
function UserFindEmployeeChefById($id) {
    $sql = "SELECT 
                g.id                AS garage_id,
                g.nom               AS garage_name,
                g.location          AS garage_location,
                g.phone             AS garage_phone,
                -- CHEF
                u_chef.id           AS chef_id,
                u_chef.firstname    AS chef_firstname,
                u_chef.lastname     AS chef_lastname,
                u_chef.email        AS chef_email,
                u_chef.phone        AS chef_phone,
                -- EMPLOYEE
                u_emp.id            AS employee_id,
                u_emp.firstname     AS employee_firstname,
                u_emp.lastname      AS employee_lastname,
                u_emp.email         AS employee_email,
                u_emp.phone         AS employee_phone,
                u_emp.photo         AS employee_photo,
                -- SERVICE
                st.id               AS service_id,
                st.nom              AS service_name,
                st.description      AS service_description,
                -- SERVICE ITEMS
                si.id               AS item_id,
                si.nom              AS item_name,
                si.description      AS item_description,
                si.prix             AS item_prix
            FROM garages g
            -- GARAGE → CHEF
            INNER JOIN chef_garages cg 
                ON cg.garage_id = g.id
            INNER JOIN users u_chef 
                ON u_chef.id = cg.chef_id
            -- CHEF → TEAMS
            INNER JOIN teams t 
                ON t.chef_id = u_chef.id
            -- EMPLOYEE
            INNER JOIN users u_emp 
                ON u_emp.id = t.employee_id
            -- SERVICE
            INNER JOIN service_types st 
                ON st.id = t.service_id
            -- ITEMS
            LEFT JOIN service_items si 
                ON si.service_id = st.id
            WHERE g.id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Recuperer tout les services avec id
function userAllRendezVous($user_id, $limit, $offset) {
    $sql = "SELECT r.statut, r.dates, r.times, r.id,
                st.nom AS service,
                g.nom AS garage,
                g.location
            FROM reservations r
            JOIN users u ON u.id = r.user_id
            JOIN service_types st ON st.id = r.service_id
            JOIN garages g ON g.id = r.garage_id
            WHERE r.user_id = :user_id
            LIMIT :limit OFFSET :offset";
    $query = DB()->prepare($sql);
    $query->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
    $query->bindValue(':user_id', (int) $user_id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Nombre de reservations
function userCountRendezVous($user_id) {
    $sql = "SELECT count(*) AS nb
            FROM reservations r
            JOIN users u ON u.id = r.user_id
            WHERE r.user_id = :user_id";
    $query = DB()->prepare($sql);
    $query->bindValue(':user_id', (int) $user_id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}