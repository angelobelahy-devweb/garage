<?php

require_once ROOT . '/database/database.php';

/* ===========================
   INSERT CHEF
=========================== */
function insertChef($nom, $prenom, $email, $password_hash, $phone, $photo)
{
    // rôle chef
    $sqlRole = "SELECT id FROM roles WHERE role_name = 'chef' LIMIT 1";
    $roleId = DB()->query($sqlRole)->fetch(PDO::FETCH_OBJ)->id;

    $sql = "
        INSERT INTO users
        (lastname, firstname, email, password, phone, photo, role_id)
        VALUES
        (:nom, :prenom, :email, :password, :phone, :photo, :role_id)
    ";

    $query = DB()->prepare($sql);
    $query->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':password' => $password_hash,
        ':phone' => $phone,
        ':photo' => $photo,
        ':role_id' => $roleId
    ]);

    return DB()->lastInsertId();
}

/* ===========================
   INSERT EMPLOYEE
=========================== */
function insertEmployee($nom, $prenom, $email, $password_hash, $phone, $photo)
{
    $sqlRole = "SELECT id FROM roles WHERE role_name = 'employee' LIMIT 1";
    $roleId = DB()->query($sqlRole)->fetch(PDO::FETCH_OBJ)->id;

    $sql = "
        INSERT INTO users
        (lastname, firstname, email, password, phone, photo, role_id)
        VALUES
        (:nom, :prenom, :email, :password, :phone, :photo, :role_id)
    ";

    $query = DB()->prepare($sql);
    $query->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':password' => $password_hash,
        ':phone' => $phone,
        ':photo' => $photo,
        ':role_id' => $roleId
    ]);

    return DB()->lastInsertId();
}
// Selectionnez le dernier ID d'employée
function selectLastEmployee() {
    $db = DB();
    $sql = "SELECT id, role_id 
            FROM users 
            WHERE role_id = 3
            ORDER BY id DESC
            LIMIT 1";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ);
}
/* ===========================
   LIAISON CHEF ↔ EMPLOYEE
=========================== */
function insertTeam($chef_id, $employee_id, $service_id)
{
    $sql = "
        INSERT INTO teams (chef_id, employee_id, service_id)
        VALUES (:chef_id, :employee_id, :service_id)
    ";

    $query = DB()->prepare($sql);
    $query->execute([
        ':chef_id' => $chef_id,
        ':employee_id' => $employee_id,
        ':service_id' => $service_id
    ]);

    return true;
}
// Vérifier si le chef est associé à un garage et si ce garage propose le service
function checkChefHasService($chef_id, $service_id)
{
    // Vérifier si le chef est associé à un garage
    $sqlGarage = "
        SELECT cg.garage_id 
        FROM chef_garages cg
        WHERE cg.chef_id = :chef_id
        LIMIT 1
    ";
    $query = DB()->prepare($sqlGarage);
    $query->execute([':chef_id' => $chef_id]);

    // Si le chef n'est pas associé à un garage, retourner false
    $garage = $query->fetch(PDO::FETCH_ASSOC);
    if (!$garage) {
        return false;
    }

    // Si le chef est bien associé à un garage, vérifier si ce garage propose le service
    $garage_id = $garage['garage_id'];

    $sqlService = "
        SELECT 1 
        FROM garage_services gs
        WHERE gs.garage_id = :garage_id 
        AND gs.service_id = :service_id
        LIMIT 1
    ";

    $query = DB()->prepare($sqlService);
    $query->execute([
        ':garage_id' => $garage_id,
        ':service_id' => $service_id
    ]);

    // Si une ligne est retournée, le service est disponible pour ce garage
    return $query->fetch(PDO::FETCH_ASSOC) !== false;
}

/* ===========================
   NOMBRE D’EMPLOYÉS
=========================== */
function employeeCount()
{
    $sql = "
        SELECT COUNT(*) AS nb
        FROM users u
        JOIN roles r ON r.id = u.role_id
        WHERE r.role_name = 'employee'
    ";

    return DB()->query($sql)->fetch(PDO::FETCH_OBJ)->nb;
}


/* ===========================
   LISTE DES EMPLOYÉS (PAGINATION)
=========================== */
function findEmployeeByRole($limit, $offset)
{
    $sql = "
        SELECT
            chef.firstname AS nom_chef,
            chef.lastname AS prenom_chef,
            s.nom AS service_nom,
            s.description
        FROM roles r
         JOIN users chef ON chef.role_id = r.role_name
         JOIN service_types s
        LIMIT :limit OFFSET :offset
    ";

    $query = DB()->prepare($sql);
    $query->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll(PDO::FETCH_OBJ);
}
// function findEmployeeByRole($limit, $offset)
// {
//     $sql = "
//         SELECT
//             t.id AS team_id,
//             chef.firstname AS nom_chef,
//             chef.lastname AS prenom_chef,
//             emp.firstname,
//             emp.lastname,
//             emp.id,
//             s.nom AS service_nom,
//             s.description,
//             g.nom AS garage_nom
//         FROM teams t
//         LEFT JOIN users chef ON chef.id = t.chef_id
//         LEFT JOIN users emp ON emp.id = t.employee_id
//         LEFT JOIN service_types s ON s.id_team = t.id
//         LEFT JOIN garages g ON g.id = s.garage_id
//         LIMIT :limit OFFSET :offset
//     ";

//     $query = DB()->prepare($sql);
//     $query->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
//     $query->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
//     $query->execute();

//     return $query->fetchAll(PDO::FETCH_OBJ);
// }

// function getChefsWithDetails()
// {
//     $sql = "
//         SELECT u.id, u.email, u.phone, u.createdAt, u.firstname, u.lastname,
//         g.nom AS nom_garage

//         FROM users u
//         JOIN roles r ON r.id = u.role_id
//         JOIN service_types s 
//         JOIN garages g ON g.id = s.garage_id

//         WHERE r.role_name = 'chef'
//         ORDER BY u.id
//     ";

//     $query = DB()->prepare($sql);
//     $query->execute();

//     return $query->fetchAll(PDO::FETCH_OBJ);
// }

// Récupérer tous les chefs
// function recupChefAll()
// {
//     $sql = "
//         SELECT u.id, u.firstname, u.lastname
//         FROM users u
//         JOIN roles r ON r.id = u.role_id
//         WHERE r.role_name = 'chef'
//         ORDER BY u.firstname
//     ";

//     return DB()->query($sql)->fetchAll(PDO::FETCH_OBJ);
// }