<?php

require_once ROOT . '/database/database.php';

// AJOUTEZ UN CATEGORY
function adminInsertCategoryShop($nom) {
    $sql = "INSERT INTO `category_shop`( 
            `nom`) 
            VALUES 
            (
            :nom)";
    $query = DB()->prepare($sql);
    $query->execute([
        ':nom'=> $nom
    ]);
    return true;
}
// VERIFIE SI UN CATEGORY EXIST
function adminFindCategoryShopExist($nom) {
    $sql = "SELECT nom FROM category_shop
            WHERE nom = :nom";
    $query = DB()->prepare($sql);
    $query->execute([
        ':nom'=> $nom
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// VERIFIE SI UN PRODUIT EXIST
function adminFindProduitShopExist($garage_id, $nom, $category_id) {
    $sql = "SELECT * FROM produit_shop
            WHERE garage_id = :garage_id AND 
                    nom = :nom AND
                    category_id = :category_id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':garage_id'=> $garage_id,
        ':nom'=> $nom,
        ':category_id'=> $category_id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Vérifie si un catégorie est valid
function ifCategoryShopExist($id) {
    $sql = "SELECT id FROM category_shop WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}

// SELECTIONNER TOUT CATEGORY
function adminFindCategoryShopAll() {
    $sql = "SELECT * FROM category_shop";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// TOUT LES PRODUITS AVEC LIMIT (izy)
function adminFindProduitsWithLimit() {

    // Requête de base
    $sql = "SELECT
               p.nom AS produit_nom,
               p.price,
               p.statut,
               p.picture,
               p.createdAt,
               p.quantite,
               p.id,
               c.id AS id_category,
               c.nom AS category_nom,
               g.nom AS garage_nom,
               g.location
            FROM produit_shop p
            INNER JOIN category_shop c
                ON p.category_id = c.id
            INNER JOIN garages g
                ON p.garage_id = g.id
                ORDER BY p.createdAt DESC
                LIMIT 3
            ";
    
    $query = DB()->prepare($sql);
    // Exécuter la requête
    $query->execute();

    // Retourner tous les produits récupérés
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Fonction pour récupérer les produits filtrés

function getAllCommandeAdmin($garage_id, $limit, $offset) {

    // Requête de base
    $sql = "SELECT
                co.nom_client, co.numero, co.methode_paiement, co.produit_id, co.garage_id, co.id, co.statut, co.date_commande,co.quantite,
                g.location, 
                p.nom AS produit_nom, p.quantite AS quantite_produit
            FROM commande_shop co
            INNER JOIN produit_shop p
                ON co.produit_id = p.id
            INNER JOIN garages g
                ON co.garage_id = g.id
            WHERE co.garage_id = :garage_id
            ORDER BY co.id DESC
            LIMIT :limit OFFSET :offset
            ";
    $query = DB()->prepare($sql);
    $query->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $query->bindValue(':garage_id', (int)$garage_id, PDO::PARAM_INT);
    $query->execute(); 

    // Retourner tous les produits récupérés
    return $query->fetchAll(PDO::FETCH_OBJ);
}

function getAllCommandeByGarageAdmin($garage_id) {

    // Requête de base
    $sql = "SELECT
                co.garage_id, g.location
            FROM commande_shop co
            INNER JOIN garages g
                ON co.garage_id = g.id
            WHERE co.garage_id = :garage_id
            ";
    $query = DB()->prepare($sql);
    $query->bindValue(':garage_id', (int)$garage_id, PDO::PARAM_INT);
    $query->execute(); 

    // Retourner tous les produits récupérés
    return $query->fetch(PDO::FETCH_OBJ);
}
// Voir un commande
function voirAllCommandeByGarageAdmin($commande_id) {
    // Requête pour récupérer les détails de la commande
    $sql = "SELECT
                co.id, co.garage_id, co.quantite, co.statut, co.montant, co.numero, co.nom_client,
                co.capture_paiement, co.capture_cin, co.produit_id, co.date_commande,
                p.picture, p.nom AS produit_nom, p.quantite AS quantite_produit,
                g.nom AS garage_nom, g.location
            FROM commande_shop co
            INNER JOIN garages g
                ON co.garage_id = g.id
            INNER JOIN produit_shop p
                ON p.id = co.produit_id
                AND p.garage_id = co.garage_id
            WHERE co.id = :commande_id";  // Utilisation de l'ID de la commande ici

    $query = DB()->prepare($sql);
    $query->bindValue(':commande_id', (int)$commande_id, PDO::PARAM_INT); // Bind du paramètre
    $query->execute();

    // Retourner une seule commande récupérée
    return $query->fetch(PDO::FETCH_OBJ);
}

function confirmeCommande($statut, $id) {
        $sql = "UPDATE commande_shop 
                SET statut = :statut
                WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':statut' => $statut,
        ':id' => (int) $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Modifier un image produit
function updateImageProduit($id, $picture) {
        $sql = "UPDATE produit_shop 
                SET picture = :picture
                WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':picture' => $picture,
        ':id' => (int) $id
    ]);
    return true;
}
// Modifier un quantité produit
function updateQuantiteProduit($quantite, $id) {
        $sql = "UPDATE produit_shop 
                SET quantite = :quantite
                WHERE statut != 'confirmer' AND id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':quantite' => $quantite,
        ':id' => (int) $id
    ]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Modifier category shop
function updateCategoryShop($id, $nom) {
        $sql = "UPDATE category_shop 
                SET nom = :nom
                WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id,
        ':nom' => $nom
    ]);
    return true;
}
// Nombre de reservations
function adminCountCommande() {
    $sql = "SELECT count(*) AS nb
            FROM commande_shop cs
            JOIN users u ON u.id = cs.user_id";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
// Le nombre de commande dans un garage
function adminCountCommandeById($id) {
    $sql = "SELECT count(*) AS nb FROM commande_shop WHERE garage_id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}

function adminCountEnAttenteCommande() {
    $sql = "SELECT count(*) AS nb
            FROM commande_shop cs
            JOIN users u ON u.id = cs.user_id
            WHERE cs.statut = 'en attente'";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
function adminCountConfirmeCommande() {
    $sql = "SELECT count(*) AS nb
            FROM commande_shop cs
            JOIN users u ON u.id = cs.user_id
            WHERE cs.statut = 'confirmer'";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}
function adminCountAnnuleCommande() {
    $sql = "SELECT count(*) AS nb
            FROM commande_shop cs
            JOIN users u ON u.id = cs.user_id
            WHERE cs.statut = 'annuler'";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}

// Fonction pour récupérer les produits filtrés

function getProduitsADMIN($garage_id, $quantite_id, $limit, $offset) {
    $pdo = DB();

    $sql = "
        SELECT
            p.nom AS produit_nom,
            p.price,
            p.statut,
            p.picture,
            p.quantite,
            p.createdAt,
            p.id,
            c.id AS id_category,
            c.nom AS category_nom,
            g.nom AS garage_nom,
            g.location
        FROM produit_shop p
        INNER JOIN category_shop c ON p.category_id = c.id
        INNER JOIN garages g ON p.garage_id = g.id
    ";

    $conditions = [];

    // 🎯 Filtre par garage
    if ($garage_id !== 'all') {
        $conditions[] = "p.garage_id = :garage_id";
    }

    // 🎯 Filtre par quantité
    if ($quantite_id === 'rupture') {
        $conditions[] = "p.quantite = 0";
    } elseif ($quantite_id === 'stock') {
        $conditions[] = "p.quantite > 0";
    }

    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY p.createdAt DESC LIMIT :limit OFFSET :offset";

    $query = $pdo->prepare($sql);

    if ($garage_id !== 'all') {
        $query->bindValue(':garage_id', (int)$garage_id, PDO::PARAM_INT);
    }

    $query->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}


// Recuperer une seule produit






// TOTAL DES PRODUITS DANS UN GARAGE
function totalProduitInGarage() {
    $sql = 'SELECT 
            g.id,
            g.location,
            SUM(CASE WHEN p.quantite > 0 THEN 1 ELSE 0 END) AS produit_stock
        FROM garages g
        LEFT JOIN produit_shop p ON g.id = p.garage_id
        GROUP BY g.id, g.location';
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// function totalProduitInGarage() {
//     $sql = 'SELECT g.id AS garage_id, g.location, COUNT(p.id) AS nombre_de_produits
//             FROM garages g
//             LEFT JOIN produit_shop p ON g.id = p.garage_id
//             GROUP BY g.id';
//     $query = DB()->prepare($sql);
//     $query->execute();
//     return $query->fetchAll(PDO::FETCH_OBJ);
// }
// TOTAL DES PRODUITS DANS UN GARAGE
function totalProduitRupture() {
    $sql = '
        SELECT 
            g.id,
            g.location,
            SUM(CASE WHEN p.quantite = 0 THEN 1 ELSE 0 END) AS produit_rupture
        FROM garages g
        LEFT JOIN produit_shop p ON g.id = p.garage_id
        GROUP BY g.id, g.location
    ';

    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// TOTAL DES CATEGORY DANS UN GARAGE
function totalCategoryInGarage() {
    $sql = 'SELECT COUNT(cs.id) AS nombre_de_category
            FROM  category_shop cs ';
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// SELECTIONNEZ TOUT LES CATEGORY
function selectAllCategory() {
    $sql = 'SELECT * FROM `category`';
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Le nombre de categorie
function countCategoryAdmin() {
    $sql = "SELECT COUNT(*) AS nb
            FROM category_shop";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}

// Le nombre de produit
function countProduitAdmin() {
    $sql = "SELECT COUNT(*) AS nb
            FROM produit_shop";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}

function totalProduitAdmin($garage_id, $quantite_id) {
    $pdo = DB();

    $sql = "
        SELECT COUNT(*) as total
        FROM produit_shop p
        WHERE 1=1
    ";

    if ($garage_id !== 'all') {
        $sql .= " AND p.garage_id = :garage_id";
    }

    if ($quantite_id === 'rupture') {
        $sql .= " AND p.quantite = 0";
    } elseif ($quantite_id === 'dispo') {
        $sql .= " AND p.quantite > 0";
    }

    $query = $pdo->prepare($sql);

    if ($garage_id !== 'all') {
        $query->bindValue(':garage_id', (int)$garage_id, PDO::PARAM_INT);
    }

    $query->execute();

    return (int) $query->fetch(PDO::FETCH_OBJ)->total;
}







// SELECTIONNEZ TOUT LES CATEGORY
function adminInsertProduitShop($garage_id, 
                                $category_id, 
                                $nom, 
                                $description, 
                                $etat, 
                                $caracteristique, 
                                $compatibilite, 
                                $utilisation, 
                                $price, 
                                $picture, 
                                $quantite) {
    $sql = 'INSERT INTO produit_shop(
                    garage_id, 
                    category_id, 
                    nom, 
                    description, 
                    etat, 
                    caracteristique, 
                    compatibilite, 
                    utilisation, 
                    price, 
                    picture,
                    quantite) 
                    VALUES (
                        :garage_id,
                        :category_id,
                        :nom,
                        :description,
                        :etat,
                        :caracteristique,
                        :compatibilite,
                        :utilisation,
                        :price,
                        :picture,
                        :quantite)
                    ';
    $query = DB()->prepare($sql);
    $query->execute([
            ':garage_id' => $garage_id,
            ':category_id' => $category_id,
            ':nom' => $nom,
            ':description' => $description,
            ':etat' => $etat,
            ':caracteristique' => $caracteristique,
            ':compatibilite' => $compatibilite,
            ':utilisation' => $utilisation,
            ':price' => $price,
            ':picture' => $picture,
            ':quantite' => $quantite
        ]);
    return true;
}
// modification produit
function updateProduitShop($garage_id, 
                                $category_id, 
                                $nom, 
                                $description, 
                                $etat, 
                                $caracteristique, 
                                $compatibilite, 
                                $utilisation, 
                                $price,  
                                $quantite,
                                $id) {
    $sql = 'UPDATE 
                produit_shop
            SET
                garage_id = :garage_id,
                category_id = :category_id,
                nom = :nom,
                description = :description,
                etat = :etat,
                caracteristique = :caracteristique,
                compatibilite = :compatibilite,
                utilisation = :utilisation,
                price = :price,
                quantite = :quantite
            WHERE
                id = :id
                    ';
    $query = DB()->prepare($sql);
    $query->execute([
            ':garage_id' => $garage_id,
            ':category_id' => $category_id,
            ':nom' => $nom,
            ':description' => $description,
            ':etat' => $etat,
            ':caracteristique' => $caracteristique,
            ':compatibilite' => $compatibilite,
            ':utilisation' => $utilisation,
            ':price' => $price,
            ':quantite' => $quantite,
            ':id' => $id
        ]);
    return true;
}

// Le nombre de categorie
function findCategoryGarageAdmin() {
    $sql = "SELECT cs.nom, cs.id
            FROM category_shop cs";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
function findCategoryShopById($id) {
    // 1. Récupérer le nom de la catégorie et le garage_id
    $sql = "SELECT * FROM category_shop WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// recuperer un category
function RecupCategoryShopById($id) {
    // 1. Récupérer le nom de la catégorie et le garage_id
    $sql = "SELECT * FROM category_shop WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_OBJ);
}
// Supprimer un commande
function deleteCommandeShop($id) {
    $sql = "DELETE FROM commande_shop WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
    ]);
    return true;
}
// Supprimer un categorie avec les produits liée
function deleteCategoryProduit($id) {
    // 1. Récupérer le nom de la catégorie et le garage_id
    $sql = "SELECT c.nom, c.id FROM category_shop c WHERE c.id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    $category = $query->fetch(PDO::FETCH_OBJ);

    if ($category) {
        // 2. Supprimer les produits associés à la catégorie
        $sql1 = "DELETE FROM produit_shop WHERE category_id = :category_id AND garage_id = :garage_id";
        $query1 = DB()->prepare($sql1);
        $query1->execute([
            ':category_id' => $category->id,
            ':garage_id' => $category->garage_id
        ]);

        // 3. Supprimer la catégorie elle-même
        $sql2 = "DELETE FROM category_shop WHERE id = :id";
        $query2 = DB()->prepare($sql2);
        $query2->execute([':id' => $id]);

        // Retourner le résultat
        return $query1->rowCount() > 0 && $query2->rowCount() > 0;
    }

    return false; // La catégorie n'existe pas
}
// Supprimer un  produit
function deleteProduit($id) {
    $sql = "DELETE FROM produit_shop WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    return $query->rowCount() > 0;
}

// Selectionner l'image d'un produit
function getAncienneImageProduit($id) {
    $sql = "SELECT picture 
            FROM produit_shop p
            INNER JOIN category_shop c
                ON p.category_id = c.id
            INNER JOIN garages g
                ON p.garage_id = g.id
                WHERE c.id = p.category_id
                    AND c.id = :id";
    $query = DB()->prepare($sql);
    $query->execute([':id' => $id]);
    $result = $query->fetch(PDO::FETCH_OBJ);
    return $result->picture; 

}
// Recuperer le capture de paiement
function getAncienneImageCapture($id) {
    $sql = "SELECT capture_paiement
            FROM commande_shop 
                WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
        ]);
    $result = $query->fetch(PDO::FETCH_OBJ);
    return $result->capture_paiement; 
}
// Recuperer le capture du CIN
function getAncienneImageCIN($id) {
    $sql = "SELECT capture_cin 
            FROM commande_shop 
                WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->execute([
        ':id' => $id
        ]);
    $result = $query->fetch(PDO::FETCH_OBJ);
    return $result->capture_cin; 
}

// USERS
function findAllProduit() {
    $sql = "SELECT p.* 
            FROM produit_shop p
            JOIN (
                SELECT nom, MAX(createdAt) AS last_date
                FROM produit_shop
                GROUP BY nom
            ) g ON p.nom = g.nom AND p.createdAt = g.last_date";
    $query = DB()->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}
// Produits filtrés (sans groupement)
function findAllProduitWithFiltre($category, $garage, $filtre) {
    $pdo = DB();

    $where = [];
    $params = [];
    if ($category == 'all' && $garage == 'all') {
        $where = "";
        $params = [];
    } 
    elseif ($category != 'all' && $garage != 'all') {
        $where = "WHERE cs.id = ? AND g.id = ?";
        $params[] = $category;
        $params[] = $garage;
    }
    elseif ($category == 'all' && $garage != 'all') {
        $where = "WHERE g.id = ?";
        $params[] = $garage;
    }
    elseif ($category != 'all' && $garage == 'all') {
        $where = "WHERE cs.id = ?";
        $params[] = $category;
    }
    $orderBy = "";
    switch ($filtre) {
        case 'prix_decroissant':
            $orderBy = "ORDER BY price DESC";
            break;
        case 'prix_croissant':
            $orderBy = "ORDER BY price ASC";
            break;
        case 'nom_alpha':
            $orderBy = "ORDER BY nom ASC";
            break;
    }

    $sql = "SELECT p.picture, p.price, p.nom, p.id, p.quantite,
                g.location
            FROM produit_shop p
            JOIN category_shop cs ON cs.id = p.category_id
            JOIN garages g ON g.id = p.garage_id
            $where
            $orderBy
            ";
    $query = $pdo->prepare($sql);
    $query->execute($params);

    return $query->fetchAll(PDO::FETCH_OBJ);
}
function getProduitById($id) {
    $sql = "SELECT
                p.*,
                c.id AS id_category,
                c.nom AS category_nom,
                g.nom AS garage_nom,
                g.image,
                g.location,
                g.phone
            FROM produit_shop p
            INNER JOIN category_shop c
                ON p.category_id = c.id
            INNER JOIN garages g
                ON p.garage_id = g.id
                WHERE p.id = ?";
    $query = DB()->prepare($sql);
    $query->execute([$id]);
    return $query->fetch(PDO::FETCH_OBJ);
}

function getQuantiteProduit($id){
    $sql = "SELECT quantite FROM produit_shop WHERE id = :id";
    $query = DB()->prepare($sql);
    $query->bindValue(':id', $id, PDO::PARAM_INT);
    $query->execute();
    
    return $query->fetch(PDO::FETCH_OBJ);
}
function insertCommandeShop($user_id,
                            $garage_id,
                            $produit_id,
                            $nom_client,
                            $numero,
                            $methode,
                            $nom_capture,
                            $nom_cin,
                            $quantite,
                            $montant) {
    $sql = "
        INSERT INTO commande_shop 
        (user_id, garage_id, produit_id, nom_client, numero, methode_paiement, 
        capture_paiement, capture_cin, quantite, montant)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";
    $query = DB()->prepare($sql);

    $query->execute([
        $user_id,
        $garage_id,
        $produit_id,
        $nom_client,
        $numero,
        $methode,
        $nom_capture,
        $nom_cin,
        $quantite,
        $montant
    ]);
    return true;
}



// Voir un commande
function UserVoirAllCommandeByGarage($commande_id) {
    // Requête pour récupérer les détails de la commande
    $sql = "SELECT
                co.id, co.garage_id, co.quantite, co.statut, co.montant, co.numero, co.nom_client,
                co.capture_paiement, co.capture_cin, co.methode_paiement,
                p.picture, p.nom AS produit_nom, p.quantite AS quantite_produit,
                g.nom AS garage_nom, g.location
            FROM commande_shop co
            INNER JOIN garages g
                ON co.garage_id = g.id
            INNER JOIN produit_shop p
                ON p.id = co.produit_id
                AND p.garage_id = co.garage_id
            WHERE co.id = :commande_id";  // Utilisation de l'ID de la commande ici

    $query = DB()->prepare($sql);
    $query->bindValue(':commande_id', (int)$commande_id, PDO::PARAM_INT); // Bind du paramètre
    $query->execute();

    // Retourner une seule commande récupérée
    return $query->fetch(PDO::FETCH_OBJ);
}
// Recuperer tout les services avec id
function userAllCommande($user_id, $limit, $offset) {
    $sql = "SELECT
                cs.id, cs.nom_client, cs.numero, cs.methode_paiement, cs.produit_id, cs.garage_id, cs.id, cs.statut,cs.montant, cs.date_commande AS createdAt,
                g.nom AS nom_garage,
                ps.nom AS nom_produit, ps.picture
            FROM commande_shop cs
            JOIN produit_shop ps ON ps.id = cs.produit_id
            JOIN garages g ON g.id = cs.garage_id
            JOIN users u ON u.id = cs.user_id
            WHERE cs.user_id = :user_id
            ORDER BY cs.date_commande DESC
            LIMIT :limit OFFSET :offset
            ";
    $query = DB()->prepare($sql);
    $query->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $query->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $query->bindValue(':user_id', (int)$user_id, PDO::PARAM_INT);
    $query->execute(); 

    // Retourner tous les produits récupérés
    return $query->fetchAll(PDO::FETCH_OBJ);
}

// Nombre de reservations
function userCountCommande($user_id) {
    $sql = "SELECT count(*) AS nb
            FROM commande_shop cs
            JOIN users u ON u.id = cs.user_id
            WHERE cs.user_id = :user_id";
    $query = DB()->prepare($sql);
    $query->execute([':user_id' => $user_id]);
    return $query->fetch(PDO::FETCH_OBJ)->nb;
}