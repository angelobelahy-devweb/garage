<?php

require_once ROOT . '/database/database.php';

// Inserer un garage
function insertGarage($nom, $location, $latitude, $longitude, $phone, $image) {
    $db = DB();
    $sql = 'INSERT INTO `garages`
            (`nom`, 
            `location`, 
            `latitude`, 
            `longitude`, 
            `phone`, 
            `image`) 
            VALUES 
            (:nom,
             :location,
             :latitude,
             :longitude,
             :phone, 
             :image)';
    $query = $db->prepare($sql);
    $query->execute([
        ':nom'=> $nom,
        ':location' => $location,
        ':latitude' => $latitude,
        ':longitude' => $longitude,
        ':phone' => $phone,
        ':image' => $image
    ]);
    return $db->lastInsertId();
}
// Inserer un garages services
function insertGarageService($garage_id, $service_id) {
    $sql = 'INSERT INTO `garage_services`
            (`garage_id`, 
            `service_id`) 
            VALUES 
            (:garage_id,
            :service_id)';
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id'=> $garage_id,
        ':service_id' => $service_id
    ]);
    return true;
}
// Modifiez un garage
function adminUpdateGarages($id, $location, $latitude, $longitude, $phone) {
    $sql = 'UPDATE garages 
            SET 
                location = :location, 
                latitude = :latitude, 
                longitude = :longitude, 
                phone = :phone 
            WHERE
                id = :id';
    $query = DB()->prepare($sql);
    $query->execute([
        ':id'=> $id,
        ':location' => $location,
        ':latitude' => $latitude,
        ':longitude' => $longitude,
        ':phone' => $phone
    ]);
    return true;
}
function adminUpdateNomGarages($nom) {
    $sql = 'UPDATE garages 
            SET 
                nom = :nom';
    $query = DB()->prepare($sql);
    $query->execute([
        ':nom'=> $nom
    ]);
    return true;
}
// Inserer un chef garages
function insertChefGarage($garage_id, $chef_id) {
    // var_dump($garage_id, $service_id);die;
    $sql = 'INSERT INTO `chef_garages`
            (`garage_id`, 
            `chef_id`) 
            VALUES 
            (:garage_id,
            :chef_id)';
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id'=> $garage_id,
        ':chef_id' => $chef_id
    ]);
    return true;
}

// Vérifie si un chef est déjà pris dans un garage
function ifChefGarageExist($chef_id) {
    $sql = "SELECT chef_id FROM chef_garages WHERE chef_id = :chef_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':chef_id' => $chef_id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
function findAllChefById($chef_id) {
    $sql = "SELECT id FROM users WHERE role_id = 2 AND id = :chef_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':chef_id' => $chef_id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Vérifie si un chef est déjà pris dans un garage différent de l'id
function ifChefGarageExistByID($id, $chef_id) {
    $sql = "SELECT cg.chef_id 
            FROM chef_garages cg
            JOIN garages g ON g.id = cg.garage_id
            WHERE 
                g.id != :id AND 
                cg.chef_id = :chef_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':chef_id' => $chef_id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Modifiez un chef dans un garage
function updateChefGarageByID($garage_id, $chef_id) {
    $sql = "UPDATE chef_garages
            SET chef_id = :chef_id
            WHERE 
                garage_id = :garage_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id' => $garage_id,
        ':chef_id' => $chef_id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}

// Modifiez un service dans la table team
function updateServiceInTeam($service_id, $chef_id) {
    $sql = "UPDATE teams
            SET service_id = :service_id
            WHERE 
                chef_id = :chef_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':service_id' => $service_id,
        ':chef_id' => $chef_id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// VERIFIE SI UN NUMERO EXIST DANS USERS OU GARAGE
function ifGarageExist($location, $phone) {
    $sql = "SELECT 'garages' AS table_garage, nom, location, phone
                FROM garages 
            WHERE 
                location = :location OR
                phone = :phone
                UNION
            SELECT 
                'users' AS table_user, NULL, NULL, phone
            FROM users
            WHERE phone = :phone";
    $query = DB()->prepare($sql);
    $query->execute([
        ':location' => $location,
        ':phone' => $phone
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
function ifGarageExistByID($id, $location, $phone) {
    $sql = "SELECT 'garages' AS table_garage, nom, location, phone
                FROM garages 
            WHERE 
                id != :id AND
                (location = :location OR
                phone = :phone)
                UNION
            SELECT 
                'users' AS table_user, NULL, NULL, phone
            FROM users
            WHERE phone = :phone";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':location' => $location,
        ':phone' => $phone
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Vérifie si un garage est valid
function verifGarageById($id) {
    $sql = "SELECT id FROM garages WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Selectionnez tout les garages
function selectGarageAll() {
    $sql = "SELECT 
                
                CONCAT(emp.firstname,' ',emp.lastname) AS employe,
                CONCAT(chef.firstname,' ',chef.lastname) AS chef,
                st.nom AS service,
                g.id,
                g.nom AS garage,
                g.location,
                g.phone,
                g.image,
                g.createdAt
            FROM teams t
            INNER JOIN users emp ON t.employee_id = emp.id
            INNER JOIN users chef ON t.chef_id = chef.id
            INNER JOIN service_types st ON t.service_id = st.id
            INNER JOIN chef_garages cg ON chef.id = cg.chef_id
            INNER JOIN garages g ON cg.garage_id = g.id
            ORDER BY g.createdAt DESC";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Selectionnez tout les garages
function findGaragesAll() {
    $sql = "SELECT 
                CONCAT(chef.firstname,' ',chef.lastname) AS chef, chef.id AS id_chef,
                g.id,
                g.nom AS garage,
                g.location,
                g.phone,
                g.image,
                g.createdAt,
                g.latitude,
                g.longitude
            FROM garages g 
            INNER JOIN chef_garages cg ON cg.garage_id = g.id
            INNER JOIN users chef ON cg.chef_id = chef.id
            ORDER BY g.createdAt DESC";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Selectionnez tout les garages avec limit
function findGaragesAllWithLimit() {
    $sql = "SELECT 
                CONCAT(chef.firstname,' ',chef.lastname) AS chef, chef.id AS id_chef,
                g.id,
                g.nom AS garage,
                g.location,
                g.phone,
                g.image,
                g.createdAt
            FROM garages g 
            INNER JOIN chef_garages cg ON cg.garage_id = g.id
            INNER JOIN users chef ON cg.chef_id = chef.id
            ORDER BY g.createdAt DESC LIMIT 3";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Trouver un garage
function findGarageById($id) {
    $sql = "SELECT * FROM garages WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ);
}
function findProduitShopQttById($id) {
    $sql = "SELECT quantite FROM produit_shop WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Nombre de reservation de chaque garage
function getGaragesWithReservationsCount()
{
    $sql = "
        SELECT
            g.location, g.id,
            COUNT(r.id) AS total_reservations
        FROM garages g
        LEFT JOIN reservations r ON r.garage_id = g.id
        GROUP BY g.id, g.location
        ORDER BY total_reservations DESC
    ";

    $query = DB()->prepare($sql);
    $query->execute();

    return $query->fetchAll(PDO::FETCH_OBJ);
}
function findChefInGarage($garage_id) {
    $sql = "SELECT chef_id FROM chef_garages WHERE garage_id = :garage_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id' => $garage_id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Modifier logo du site
function adminUpdateImageGarage($id, $image) {
    $sql = "UPDATE garages SET image = :image WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':image' => $image, ':id' => $id]);
    return true;
}
// Pour supprimer les anciens service
function adminDeleteGarageService($garage_id, $service_id) {
    $sql = "DELETE FROM garage_services WHERE garage_id = :garage_id AND service_id = :service_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id' => $garage_id,
        ':service_id' => $service_id
        ]);
    return true;
}
// Trouver tout service dans un garage
function findServiceGarageById($id) {
    $sql = "SELECT st.*
            FROM service_types st 
            JOIN garage_services gs ON gs.service_id = st.id
            JOIN garages g ON gs.garage_id = g.id
            LEFT JOIN service_items si ON si.service_id = st.id
            WHERE g.id = :id
            GROUP BY st.nom";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Trouver tout service dans un garage
function userFindServiceGarageById($id, $service_id) {
    $sql = "SELECT st.nom AS nom_service, st.id,
                    g.nom AS garage,
                    si.prix, si.nom AS nom_item, si.description AS description_item, si.id As id_item
                FROM garages g 
                INNER JOIN garage_services gs ON gs.garage_id = g.id
                INNER JOIN service_types st ON gs.service_id = st.id
                LEFT JOIN service_items si ON si.service_id = st.id
                WHERE g.id = :id AND si.service_id = :service_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':service_id' => $service_id
    ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Trouver l'id du service item
function findServiceItemById($id, $service_id) {
    $sql = "SELECT *
                FROM service_items
                WHERE id = :id AND service_id = :service_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':service_id' => $service_id
    ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
function findTypeServiceGarageLimitOne($service) {
    $sql = "SELECT st.nom 
                FROM garages g 
                INNER JOIN garage_services gs ON gs.garage_id = g.id
                INNER JOIN service_types st ON gs.service_id = st.id
                LEFT JOIN service_items si ON si.service_id = st.id
                WHERE st.id = :service LIMIT 1";
    $query = DB()->prepare($sql);
    $query->execute([
        ':service' => $service
    ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Trouver une seule service
function findOneService($id_garage, $id_service) {
    $sql = "SELECT st.nom AS nom_service, st.id,
                    g.nom AS garage,
                    si.prix, si.nom AS nom_item, si.description AS description_item
                FROM garages g 
                INNER JOIN garage_services gs ON gs.garage_id = g.id
                INNER JOIN service_types st ON gs.service_id = st.id
                LEFT JOIN service_items si ON si.service_id = st.id
                WHERE g.id = :id_garage AND st.id = :id_service";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id_garage' => $id_garage,
        ':id_service' => $id_service
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Trouver un chef dans un garage
function findChefServiceGarageById($id) {
    $sql = "SELECT 
            u.*,
            r.role_name,
            g.id AS garage_id, g.nom AS nom_garage
        FROM chef_garages cg
        LEFT JOIN garages g ON g.id = cg.garage_id
        LEFT JOIN users u ON u.id = cg.chef_id
        LEFT JOIN roles r ON r.id = u.role_id
        WHERE r.role_name = 'chef' AND g.id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Selectionnez un service dans un garage
function updateChefGarageInTeam($garage_id) {
    $sql = "SELECT *
            FROM garage_services 
            WHERE garage_id = :garage_id LIMIT 1";
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id' => $garage_id
        ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
function adminfindTeamsById($id) {
    $sql = "SELECT 
            u.*,
            t.team_chef_id,
            g.id AS garage_id, g.nom AS nom_garage
        FROM chef_garages cg
        LEFT JOIN garages g ON g.id = cg.garage_id
        LEFT JOIN users u ON u.id = cg.chef_id
        LEFT JOIN (
            SELECT chef_id AS team_chef_id
            FROM teams 
            GROUP BY team_chef_id
        ) t ON u.id = t.team_chef_id
        LEFT JOIN roles r ON r.id = u.role_id

        WHERE r.role_name = 'chef' AND t.team_chef_id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
/* ===========================
   LISTE DES CHEFS (PAGINATION)
=========================== */
function findChefByRole($limit, $offset)
{
    $sql = "
        SELECT  u.firstname, u.lastname, u.phone, u.createdAt, u.id,
                g.nom AS nom_garage, g.location
        FROM users u 
        LEFT JOIN chef_garages cg ON u.id = cg.chef_id
        LEFT JOIN garages g ON g.id = cg.garage_id
        WHERE role_id = (SELECT id FROM roles WHERE role_name = 'chef')
        ORDER BY u.createdAt DESC
        LIMIT :limit OFFSET :offset
    ";
    $query = DB()->prepare($sql);
    $query->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll(PDO::FETCH_OBJ);
}
// TOUT LES EMPLOYEE D'UN CHEF
function findEmployeeChefById($chef_id) {
    $sql = "SELECT
                emp.*,
                emp.id AS id_emp,
                t.id, 
                st.nom AS nom_service,
                g.location
            FROM teams t
            JOIN users emp ON emp.id = t.employee_id
            
            JOIN chef_garages cg ON cg.chef_id = t.chef_id
            JOIN garages g ON g.id = cg.garage_id
            JOIN service_types st ON st.id = t.service_id

            WHERE t.chef_id = :chef_id";
    $query = DB()->prepare($sql);
    $query->execute([':chef_id' => $chef_id]);
    return $query->fetchAll(PDO::FETCH_OBJ);

}

// Affiche un chef par l'id
function findChefById($id) {
    $sql = "SELECT 
            u.id, u.lastname, u.firstname, u.createdAt, u.photo, u.email, u.statut, u.phone, u.password,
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

        WHERE (r.role_name = 'chef' OR cg.chef_id NOT IN (SELECT chef_id FROM chef_garages)) AND u.id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Affiche un employée par l'id
function findEmployeeById($id) {
    $sql = "
            SELECT 
                t.id AS id_team, t.service_id, t.chef_id,
                emp.firstname AS employe_firstname,
                emp.lastname AS employe_lastname,
                chef.firstname AS chef_firstname,
                chef.lastname AS chef_lastname, chef.photo AS photo_chef,
                emp.photo, emp.email, emp.statut, emp.phone, emp.createdAt, emp.role_id, emp.id, emp.password,
                st.nom AS service,
                g.nom AS garage,
                g.location,
                r.role_name
            FROM teams t
            INNER JOIN users emp ON t.employee_id = emp.id
            INNER JOIN users chef ON t.chef_id = chef.id
            INNER JOIN roles r ON r.id = emp.role_id
            INNER JOIN service_types st ON t.service_id = st.id
            INNER JOIN chef_garages cg ON chef.id = cg.chef_id
            INNER JOIN garages g ON cg.garage_id = g.id
            WHERE emp.id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Affiche un employée dans un garage
function findEmployeeChefGarageById($id) {
    $sql = "
            SELECT 
                emp.id,
                emp.firstname AS employe_firstname,
                emp.lastname AS employe_lastname,
                chef.firstname AS chef_firstname,
                chef.lastname AS chef_lastname,
                emp.photo, emp.email, emp.statut, emp.phone, emp.createdAt, emp.role_id,
                st.nom AS service,
                g.nom AS garage,
                r.role_name
            FROM teams t
            INNER JOIN users emp ON t.employee_id = emp.id
            INNER JOIN users chef ON t.chef_id = chef.id
            INNER JOIN roles r ON r.id = emp.role_id
            INNER JOIN service_types st ON t.service_id = st.id
            INNER JOIN chef_garages cg ON chef.id = cg.chef_id
            INNER JOIN garages g ON cg.garage_id = g.id
            WHERE g.id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Affiche un employée dans un garage
function userFindEmployeeServiceGarageById($id, $service_id) {
    $sql = "
            SELECT 
                emp.id,
                emp.firstname AS employe_firstname,
                emp.lastname AS employe_lastname,
                chef.firstname AS chef_firstname,
                chef.lastname AS chef_lastname,
                emp.photo, emp.email, emp.statut, emp.phone, emp.createdAt, emp.role_id,
                st.nom AS service,
                g.nom AS garage,
                r.role_name
            FROM teams t
            INNER JOIN users emp ON t.employee_id = emp.id
            INNER JOIN users chef ON t.chef_id = chef.id
            INNER JOIN roles r ON r.id = emp.role_id
            INNER JOIN service_types st ON t.service_id = st.id
            INNER JOIN chef_garages cg ON chef.id = cg.chef_id
            INNER JOIN garages g ON cg.garage_id = g.id
            WHERE g.id = :id AND st.id = :service_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':service_id' => $service_id
    ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Modifier un service de l'employée
function updateServiceInTeams($service_id ,$employee_id) {
    $sql = "UPDATE teams SET service_id = :service_id WHERE employee_id = :employee_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':service_id' => $service_id,
        ':employee_id' => $employee_id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Modifier un service de l'employée
function updateChefInTeams($chef_id ,$employee_id) {
    $sql = "UPDATE teams SET chef_id = :chef_id WHERE employee_id = :employee_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':chef_id' => $chef_id,
        ':employee_id' => $employee_id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Le nombre de chef
function chefCount() {
    $sql = "SELECT COUNT(*) AS nb FROM `users`
            WHERE role_id = 2";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
// Recuperer tout les chef
function recupChefAll() {
    $sql = "SELECT * FROM 
            `users` WHERE role_id = 2";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Inserer un services
function insertServiceType($nom) {
    $sql = 'INSERT INTO `service_types`(`nom`) VALUES (:nom)';
    $query = DB()->prepare($sql);
    $query->execute([
        ':nom'=> $nom
    ]);
    return true;
}
function ifServiceTypesExist($nom) {
    $sql = "SELECT nom
                FROM service_types WHERE nom = :nom";
    $query = DB()->prepare($sql);
    $query->execute([':nom' => $nom]);
    return $query->fetch(PDO::FETCH_OBJ);
}
function verifServiceTypeExist($id) {
    $sql = "SELECT id
                FROM service_types WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ);
}
function ifServiceItemsExist($nom) {
    $sql = "SELECT *
                FROM service_items WHERE nom = :nom";
    $query = DB()->prepare($sql);
    $query->execute([':nom' => $nom]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Inserer l'heure d'ouverture
function insertTimeGarage($garage_id, $jour, $ouverture, $fermeture) {
    $sql = 'INSERT INTO `time_garage`(garage_id,
                                      jour,
                                      ouverture,
                                      fermeture) 
                                      VALUES (:garage_id,
                                             :jour,
                                             :ouverture,
                                             :fermeture
                                             )';
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id'=> $garage_id,
        ':jour' => $jour,
        ':ouverture' => $ouverture,
        ':fermeture' => $fermeture
    ]);
    return true;
}
function deleteServiceItem($id) {
    $sql = 'DELETE FROM `service_items` WHERE id = :id';
    $query = DB()->prepare($sql);
    $query->execute([
        ':id'=> $id
    ]);
    return $query->rowCount();
}
function deleteTimeGarage($garage_id) {
    $sql = 'DELETE FROM `time_garage` WHERE garage_id = :garage_id';
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id'=> $garage_id
    ]);
    return $query->rowCount();
}
// Selectionnez tout les heures disponibles dans un garage
// La fonction FIELD() permet de spécifier un ordre personnalisé. Elle retourne la position de chaque valeur de la colonne jour dans la liste spécifiée. En faisant ça, tu assures que les jours sont triés dans l'ordre exact de la semaine (du lundi au dimanche).
function userFindTimeGarage($id) {
    $sql = "SELECT *
                FROM time_garage
                WHERE garage_id = :id
                ORDER BY FIELD(jour, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche') ";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}


// On groupe par horaires identiques
function footerTimeGarageAll() {
    $sql = "SELECT jour, ouverture, fermeture
                FROM time_garage
                GROUP BY jour, ouverture, fermeture";
    
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}

        

function adminIfExistTimeGarage($id) {
    $sql = "SELECT garage_id, jour, ouverture, fermeture
                FROM time_garage
                WHERE garage_id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ);
}

// Recuperer tout les services avec id
function recupServiceTypeAllWithId($id) {
    $sql = "SELECT st.nom, st.id
                FROM users u
                INNER JOIN chef_garages cg ON cg.chef_id = u.id
                INNER JOIN garages g ON cg.garage_id = g.id
                INNER JOIN service_types st
                INNER JOIN garage_services gs ON gs.service_id = st.id
                WHERE u.id = :id AND g.id = gs.garage_id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
function nomGarage() {
    $sql = "SELECT nom
                FROM garages LIMIT 1";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ);
}
// Recuperer tout les services
function recupServiceTypeAll() {
    $sql = "SELECT st.nom, st.id
                FROM service_types st";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Recup un service type
function adminRecupServiceById($id, $service_id) {
    $sql = "SELECT st.nom AS nom_service, st.icon,
                    si.*
                FROM service_types st 
                JOIN service_items si ON st.id = si.service_id
                WHERE si.id = :id AND 
                    si.service_id = :service_id
            ";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':service_id' => $service_id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
function ifServiceTypeExiste($id) {
    $sql = "SELECT *
                FROM service_types WHERE id != :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Vérifie si un service type exist
function ifServiceTypeExisteById($id) {
    $sql = "SELECT *
                FROM service_types WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Listes de tout les astuces automobiles
function findAstucesAll() {
    $sql = "SELECT *
                FROM astuces";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
function updateServiceType($id, $nom, $icon) {
    $sql = "UPDATE service_types SET nom = :nom, icon = :icon WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':nom' => $nom,
        ':icon' => $icon
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}

// Recuperer tout les services avec items
function recupServiceItemAll($limit, $offset) {
    $sql = "SELECT
                st.nom AS nom_service, 
                si.id, si.nom AS nom_item, si.service_id
            FROM service_types st
            LEFT JOIN service_items si ON st.id = si.service_id
            LIMIT :limit OFFSET :offset";
    $query = DB()->prepare($sql);
    $query->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Recuperer tout les services avec items
function findServiceItemAll($id) {
    $sql = "SELECT
                *
            FROM service_items WHERE service_id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
function findServiceItemAllById($nom) {
    $sql = "SELECT
                *
            FROM service_items WHERE nom != :nom";
    $query = DB()->prepare($sql);
    $query->execute([':nom' => $nom]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
function updateServiceItem($id, $nom, $description, $prix) {
    $sql = "UPDATE service_items 
                SET nom = :nom, 
                    description = :description, 
                    prix = :prix 
            WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':nom' => $nom,
        ':description' => $description,
        ':prix' => $prix
        ]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Inserer un item de services
function insertServiceItem($service_id, $nom, $description, $prix) {
    $sql = "INSERT INTO `service_items`
            (`service_id`, 
            `nom`, 
            `description`, 
            `prix`) 
            VALUES 
            (:service_id, 
            :nom,
            :description,
            :prix)";
    $query = DB()->prepare($sql);
    $query->execute([
        ':service_id'=> $service_id,
        ':nom'=> $nom,
        ':description'=> $description,
        ':prix' => $prix
    ]);
    return true;
}

/* ===========================
   NOMBRE DES SERVICES ITEMS
=========================== */
function serviceCount()
{
    $sql = "
        SELECT COUNT(*) AS nb
        FROM service_items
    ";

    return DB()->query($sql)->fetch(PDO::FETCH_OBJ)->nb;
}
/* ===========================
   NOMBRE DES SERVICES_ID
=========================== */
function serviceTypeCount()
{
    $sql = "SELECT COUNT(*) AS nb
                FROM service_types
    ";

    return DB()->query($sql)->fetch(PDO::FETCH_OBJ)->nb;
}
/* ===========================
   LISTE DES SERVICES (PAGINATION)
=========================== */
function findTeamsEmployeeChefGarage($limit, $offset)
{
    $sql = "
        SELECT 
            t.id,
            emp.id AS employee_id,
            CONCAT(emp.firstname, ' ', emp.lastname) AS employee,
            CONCAT(chef.firstname, ' ', chef.lastname) AS chef,
            g.nom AS garage,
            g.location,
            st.nom AS service
        FROM teams t
        INNER JOIN users emp ON t.employee_id = emp.id
        INNER JOIN users chef ON t.chef_id = chef.id
        INNER JOIN service_types st ON t.service_id = st.id
        INNER JOIN chef_garages cg ON chef.id = cg.chef_id
        INNER JOIN garages g ON cg.garage_id = g.id
        ORDER BY emp.createdAt DESC
        LIMIT :limit OFFSET :offset
    ";

    $query = DB()->prepare($sql);
    $query->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Listes des employée
function findEmployeeAll()
{
    $sql = "SELECT u.*
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name = 'employee'
    ";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Listes des CHEFS 
function findChefAll($id)
{
    $sql = "SELECT u.*, r.role_name
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE r.role_name = 'chef' AND u.id = :id
    ";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// SUPPRESSION DES GARAGES
// DEBUT
function adminFunctionDelete($table, $where, $id)
{
    $sql = "DELETE FROM $table WHERE $where = :id";
    $query = DB()->prepare($sql);
    $query->execute(['id' => $id]);
    return $query->rowCount();
}

// FIN

// modification d'un garage par l'id
function adminFindGarageById($id) {
    $sql = "SELECT 
            u.id, u.lastname AS chef_lastname, u.firstname AS chef_firstname, u.createdAt, u.photo, u.email, u.statut, u.phone,
            r.role_name,
            g.id AS garage_id, g.nom AS nom_garage,
            g.location,
            g.image,
            g.latitude,
            g.longitude,
            g.phone AS phone_garage,
            g.id AS id_garage,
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

// DEMANDEZ DEPANNEUR INSERTION
function insertDemandezDepanneur(
    $garage_id, 
    $service_id, 
    $service_item_id, 
    $chef_id, 
    $user_id, 
    $dates, 
    $times, 
    $messages, 
    $distances, 
    $adresses) {

    $sql = 'INSERT INTO `reservations`(
                 `garage_id`,
                 `service_id`, 
                 `service_item_id`, 
                 `chef_id`, 
                 `user_id`, 
                 `dates`, 
                 `times`, 
                 `messages`, 
                 `distances`, 
                 `adresses`) VALUES (:garage_id,
                        :service_id,
                        :service_item_id,
                        :chef_id, 
                        :user_id, 
                        :dates,
                        :times,
                        :messages,
                        :distances,
                        :adresses
                        )';
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id'=> $garage_id,
        ':service_id' => $service_id,
        ':service_item_id' => $service_item_id,
        ':chef_id' => $chef_id,
        ':user_id' => $user_id,
        ':dates' => $dates,
        ':times' => $times,
        ':messages' => $messages,
        ':distances' => $distances,
        ':adresses' => $adresses,
    ]);
    return true;
}

// DEMANDEZ LAVAGISTE
function insertDemandezLavagiste(
    $garage_id, 
    $service_id, 
    $service_item_id, 
    $chef_id, 
    $user_id, 
    $dates, 
    $times, 
    $modeles) {

    $sql = 'INSERT INTO `reservations`(
                 `garage_id`,
                 `service_id`, 
                 `service_item_id`, 
                 `chef_id`, 
                 `user_id`, 
                 `dates`, 
                 `times`, 
                 `modeles`) VALUES (:garage_id,
                        :service_id,
                        :service_item_id,
                        :chef_id, 
                        :user_id, 
                        :dates,
                        :times,
                        :modeles
                        )';
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id'=> $garage_id,
        ':service_id' => $service_id,
        ':service_item_id' => $service_item_id,
        ':chef_id' => $chef_id,
        ':user_id' => $user_id,
        ':dates' => $dates,
        ':times' => $times,
        ':modeles' => $modeles
    ]);
    return true;
}
// DEMANDEZ MECANICIEN
function insertDemandezMecanicien(
    $garage_id, 
    $service_id,
    $chef_id, 
    $user_id, 
    $dates, 
    $times, 
    $modeles,
    $messages) {

    $sql = 'INSERT INTO `reservations`(
                 `garage_id`,
                 `service_id`, 
                 `chef_id`, 
                 `user_id`, 
                 `dates`, 
                 `times`, 
                 `modeles`,
                 `messages`) VALUES (:garage_id,
                        :service_id,
                        :chef_id, 
                        :user_id, 
                        :dates,
                        :times,
                        :modeles,
                        :messages
                        )';
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id'=> $garage_id,
        ':service_id' => $service_id,
        ':chef_id' => $chef_id,
        ':user_id' => $user_id,
        ':dates' => $dates,
        ':times' => $times,
        ':modeles' => $modeles,
        ':messages' => $messages
    ]);
    return true;
}
