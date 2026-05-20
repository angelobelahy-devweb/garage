<?php

require_once ROOT . '/database/database.php';

// Le nombre d'utilisateur
function userCount() {
    $sql = "SELECT COUNT(*) AS nb FROM `users` WHERE role_id = 5";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
// Le nombre de client
function clientCount() {
    $sql = "SELECT COUNT(*) AS nb FROM `users` WHERE role_id = 4";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
// Le nombre d'admin
function adminCount() {
    $sql = "SELECT COUNT(*) AS nb FROM `users` WHERE role_id = 1";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
// Selectionner une image
function findAncienneImage($img, $table, $id) {
    $sql = "SELECT $img 
            FROM $table WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    $result = $query->fetch(PDO::FETCH_OBJ);
    return $result->$img; 
}
// CHANGEZ PROFIL TEAM (chef ou employee)
function updateImageUserById($photo, $id) {
    $sql = "UPDATE users SET photo = :photo WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':photo' => $photo,
        ':id' => $id
        ]);
    $query->fetch(PDO::FETCH_OBJ);
    return true;
}
// INSERTION DES UTILISATEURS (utilisateur, service client, admin)
function adminInsertUtilisateur($nom, $prenom, $email, $password_hash, $phone, $photo, $role) {
    $sql = 'INSERT INTO `users`
            (`firstname`, 
            `lastname`, 
            `email`, 
            `password`, 
            `phone`, 
            `photo`, 
            `role_id`) 
            VALUES 
            (:nom,
             :prenom,
             :email, 
             :password,
             :phone,
             :photo,
             :role)';
    $query = DB()->prepare($sql);
    $query->execute([
        ':nom'=> $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':password' => $password_hash,
        ':phone' => $phone,
        ':photo' => $photo,
        ':role' => $role
    ]);
    return true;
}
// SELECTIONNEZ UNE SEULE USER
function findUserById($id) {
    $sql = "SELECT u.*, r.role_name 
            FROM users u 
            JOIN roles r ON r.id = u.role_id
            WHERE u.id = :id LIMIT 1";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Compter utilisateurs par rôle
function countUsersByRole($role = null) {
    if ($role && $role !== 'all') {
        $sql = "
            SELECT COUNT(*) AS nb
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name = :role
        ";
        $query = DB()->prepare($sql);
        $query->execute([':role' => $role]);
    } else {
        $sql = "
            SELECT COUNT(*) AS nb
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name NOT IN ('chef', 'employee')
        ";
        $query = DB()->prepare($sql);
        $query->execute();
    }
    return (int) $query->fetch(PDO::FETCH_OBJ)->nb;
}
// Pagination + filtre combinés
function getUsersPaginatedFiltered($role, $limit, $offset)
{
    if ($role && $role !== 'all') {
        $sql = "
            SELECT u.*, r.role_name
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name = :role
            ORDER BY u.createdAt DESC
            LIMIT :limit OFFSET :offset
        ";
        $query = DB()->prepare($sql);
        $query->bindValue(':role', $role, PDO::PARAM_STR);
    } else {
        $sql = "
            SELECT u.*, r.role_name
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name NOT IN ('chef', 'employee')
            ORDER BY u.createdAt DESC
            LIMIT :limit OFFSET :offset
        ";
        $query = DB()->prepare($sql);
    }
    $query->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// VERIFIE SI UN NUMERO EXIST DANS USERS OU GARAGE
function ifGarageUsersExist($email, $phone) {
    $sql = "SELECT 
                'users' AS table_user, phone, email
            FROM users
            WHERE phone = :phone OR
                email = :email
                UNION
            SELECT 'garages' AS table_garage, phone, NULL
                FROM garages 
            WHERE 
                phone = :phone
            ";
    $query = DB()->prepare($sql);
    $query->execute([
        ':email' => $email,
        ':phone' => $phone
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// VERIFIE SI UN NUMERO EXIST DANS USERS OU GARAGE ET UN EMAIL
function ifEmailPhoneExist($email, $phone, $id) {
    $sql = "SELECT 
                'users' AS table_user, phone, email, id
            FROM users
            WHERE 
                (phone = :phone OR email = :email) 
                AND id != :id
                UNION
            SELECT 'garages' AS table_garage, phone, NULL, NULL
                FROM garages 
            WHERE 
                phone = :phone
            ";
    $query = DB()->prepare($sql);
    $query->execute([
        ':email' => $email,
        ':phone' => $phone,
        ':id' => $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Modifier un info user
function updateInfoUser($firstname, $lastname, $email, $phone, $id) {
    $sql = "UPDATE users SET 
            firstname = :firstname, 
            lastname = :lastname,
            email = :email,
            phone = :phone WHERE id = :id";
    $query = DB()->prepare($sql);
    return $query->execute([
        ':firstname'=> $firstname,
        ':lastname' => $lastname,
        ':email' => $email,
        ':phone' => $phone,
        ':id' => $id
    ]);
}
// Modifier le mot de passe user
function updatePasswordUser($password, $id) {
    $sql = "UPDATE users SET
            password = :password WHERE id = :id";
    $query = DB()->prepare($sql);
    return $query->execute([
        ':password'=> $password,
        ':id' => $id
    ]);
}
// Modifier un role user
function updateRoleUser($role, $id) {
    $sql = "UPDATE users SET
            role_id = :role_id WHERE id = :id";
    $query = DB()->prepare($sql);
    return $query->execute([
        ':role_id'=> $role,
        ':id' => $id
    ]);
}
// Modifier un statut user
function updateStatutUser($statut, $id) {
    $sql = "UPDATE users SET
            statut = :statut WHERE id = :id";
    $query = DB()->prepare($sql);
    return $query->execute([
        ':statut'=> $statut,
        ':id' => $id
    ]);
}
// Modifier un profil user
function updateProfilUser($photo, $id) {
    $sql = "UPDATE users SET
            photo = :photo WHERE id = :id";
    $query = DB()->prepare($sql);
    return $query->execute([
        ':photo'=> $photo,
        ':id' => $id
    ]);
}
// Selectionner le mot de passe pour la modification
function checkPasswordExistsModif($password, $id)
{
    $sql = "
        SELECT password, id
        FROM users
        WHERE password = :password
        AND id = :id
    ";

    $query = DB()->prepare($sql);
    $query->execute([
        ':password' => $password,
        ':id' => $id
    ]);

    return $query->fetch(PDO::FETCH_OBJ);
}



















// Selectionnez tout les utilisateurs
function selectUserAll() {
    $sql = "SELECT u.*, r.role_name
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name NOT IN ('chef', 'employee')
            ORDER BY u.createdAt DESC;";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Systeme de pagination des utilisateurs
function getUsersPaginated($limit, $offset) {
    $sql = "SELECT * FROM `users` 
            WHERE role_id != 2 
            AND role_id != 3 
            ORDER BY createdAt DESC
            LIMIT $limit OFFSET $offset";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Le nombre d'utilisateur
function countUsersAdmin() {
    $sql = "SELECT COUNT(u*) AS nb
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name = 'admin' OR r.role_name = 'utilisateur'";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
// Filtrer les utilisateurs avec pagination
function filtreUserByRole($role, $limit, $offset) {
    $sql = "SELECT * FROM `users` 
            WHERE role LIKE :role
            LIMIT $limit
            OFFSET $offset";
    $query = DB()->prepare($sql);
    $query->execute([
        ':role' => $role
    ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
function findUserByStatut() {
    $sql = "SELECT COUNT(*) AS nb FROM `users` 
            WHERE statut = 'actif'";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
// Selectionnez tout les utilisateurs au dashboard
function selectUserAllWithLimit() {
    $sql = "SELECT u.*, r.role_name
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name NOT IN ('chef', 'employee')
            ORDER BY u.createdAt DESC LIMIT 3";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Selectionnez tout les garages
function selectGarageAllWithLimit() {
    $sql = "SELECT * FROM garages ORDER BY createdAt DESC LIMIT 3";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Le nombre de garage
function garageCount() {
    $sql = "SELECT COUNT(*) AS nb FROM `garages`";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}


// Supprimer un utilisateur
function adminDeleteUserById($id) {
    $sql = "DELETE FROM users WHERE id = :id";
    $query = DB()->prepare($sql);
    return $query->execute([':id' => $id]);
}











// AVIS
function adminFindAllAvis($limit, $offset) {
    $sql = "SELECT u.firstname, u.lastname, u.photo,
                     a.message_client AS message, a.nbr_avis AS avis, a.createdAt, a.id, a.is_display
              FROM users u
              JOIN avis a ON a.user_id = u.id
              ORDER BY a.id DESC
              LIMIT :limit OFFSET :offset";
    $query = DB()->prepare($sql);
    $query->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Le nombre d'avis 
function adminAvisCount() {
    $sql = "SELECT COUNT(*) AS nb 
            FROM avis";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
// Le nombre d'avis qui ne sont pas affichez
function adminCountAvisNotAffiche() {
    $sql = "SELECT COUNT(*) AS nb 
            FROM avis WHERE is_display = 0";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
// SELECTIONNEZ UNE AVIS
function adminfindAvisById($id) {
    $sql = "SELECT u.*, 
                a.message_client AS message, a.nbr_avis AS avis, a.is_display, a.id
            FROM users u 
            JOIN avis a ON a.user_id = u.id
            WHERE a.id = :id LIMIT 1";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Supprimer un utilisateur
function adminDeleteAvisById($id) {
    $sql = "DELETE FROM avis WHERE id = :id";
    $query = DB()->prepare($sql);
    return $query->execute([':id' => $id]);
}
