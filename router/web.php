<?php
// ----------------------------
// ESPACE UTILISATEUR
// ----------------------------
require_once ROOT . "/app/controllers/indexController.php";
require_once ROOT . "/app/controllers/loginController.php";
require_once ROOT . "/app/controllers/registerController.php";
require_once ROOT . "/app/controllers/aboutController.php";
require_once ROOT . "/app/controllers/errorController.php";
require_once ROOT . "/app/controllers/messageController.php";
require_once ROOT . "/app/controllers/garageController.php";

require_once ROOT . "/app/controllers/services/serviceController.php";

require_once ROOT . "/app/controllers/avis/avisController.php";
require_once ROOT . "/app/controllers/avis/donnezavisController.php";

require_once ROOT . "/app/controllers/contact/contactController.php";

require_once ROOT . "/app/controllers/home/shopController.php";
require_once ROOT . "/app/controllers/home/validate_paymentController.php";

require_once ROOT . "/app/controllers/home/profilController.php";


// ----------------------------
// ESPACE ADMIN ACCUEIL
// ----------------------------
require_once ROOT . "/app/controllers/admin/adminDashboardController.php";
// ----------------------------
//  ADMIN UTILISATEUR
// ----------------------------
require_once ROOT . "/app/controllers/admin/users/adminUtilisateurController.php";
// ----------------------------
//  ADMIN AVIS
// ----------------------------
require_once ROOT . "/app/controllers/admin/avis/adminAvisController.php";
// ----------------------------
//  ADMIN MESSAGE
// ----------------------------
require_once ROOT . "/app/controllers/admin/message/adminMessageController.php";
// ----------------------------
//  ADMIN GARAGE
// ----------------------------
require_once ROOT . "/app/controllers/admin/garage/adminServicesController.php";
require_once ROOT . "/app/controllers/admin/garage/adminGarageController.php";
// ----------------------------
// ESPACE ADMIN SHOP
// ----------------------------
require_once ROOT . "/app/controllers/admin/shop/indexAdminController.php";
require_once ROOT . "/app/controllers/admin/shop/categoryController.php";
require_once ROOT . "/app/controllers/admin/shop/info_categoryController.php";




// --------------------------------------------------------
//                 R O U T E   P R I N C I P A L
// --------------------------------------------------------
function root()
{

    // récupère l'URL propre
    $url = $_GET['url'] ?? '';

    // ------------------------
    // ROUTES UTILISATEUR
    // ------------------------
    switch ($url) {


        case '':
        // ------------------------
        // USER ACCUEIL
        // ------------------------
        case 'accueil':
            indexController();
            break;
        // ------------------------
        // USER MENTIONS LEGALE
        // ------------------------
        // Page de connexion
        case 'mentions-legales':
            mentionsLegalesController();
            break;

        // ------------------------
        // USER AUTH
        // ------------------------
        // Page de connexion
        case 'login':
            loginController();
            break;
        // Page d'inscription
        case 'register':
            registerController();
            break;

        // ------------------------
        // USER A PROPOS
        // ------------------------
        case 'about':
            aboutController();
            break;

        // ------------------------
        // USER SERVICE
        // ------------------------
        // Information sur les garages
        case 'garage/service':
            serviceController();
            break;
        // Voir les astuces
        case 'voir/astuces':
            voirAstucesController();
            break;
        
        // La liste des touts les garages avec les services
        case 'garage':
            garageController();
            break;
        // Page de rendez-vous
        case 'vos-rendez-vous':
            UserVoirRendezVous();
            break;
        // Page de rendez-vous
        case 'voir-rdv':
            UserVoirRendezVousDetail();
            break;
            // Supprimer un rendez-vous
        case 'delete-rdv':
            deleteRDV();
            break;

        // ------------------------
        // USER PROFIL
        // ------------------------
        case 'profil':
            profilController();
            break;

        // ------------------------
        // USER AVIS CLIENT
        // ------------------------
        case 'avis-client':
            avisController();
            break;
        // Donnez un avis
        case 'donnez-avis':
            donnezavisController();
            break;

        // ------------------------
        // USER CONTACT
        // ------------------------
        case 'contact':
            contactController();
            break;

        // ------------------------
        // USER SHOP
        // ------------------------
        case 'shop':
            shopController();
            break;

        case "cart_inc":
            cartIncreaseController();
            break;

        case "cart_dec":
            cartDecreaseController();
            break;

        case "cart_remove":
            cartRemoveController();
            break;
            
        case 'add_to_cart':
            addToCartController();
            break;

        case "clear_cart":
            clearCartController();
            break;
        // Valider un paiement
        case "checkout":
            checkoutController();
            break;
        // Valider un paiement
        case "voir_piece":
            voirPieceController();
            break;
        // Message de paiement
        case "confirmed":
            validate_paymentController();
            break;
            // Page de commandes
        case 'commandes':
            UserCommande();
            break;
            // Voir un commande
        case 'voir-commande':
            UserVoirCommande();
            break;

        // ------------------------
        // USER DECONNEXION
        // ------------------------
        case 'logout':
            logoutController();
            break;

        // ------------------------
        // USER MESSAGE
        // ------------------------
        case 'message' :
            messageController();
            break;
        case 'user/delete-message':
            userDeleteMessageController();
            break;
        
        // ------------------------
        // ADMIN ACCUEIL
        // ------------------------
        case 'admin/dashboard':
            adminDashboardController();
            break;
        // ------------------------
        // ADMIN UTILISATEURS
        // ------------------------
        case 'admin/utilisateur':
            adminUtilisateurController();
            break;
            // Créer un utilisateur
        case 'admin/creer-utilisateur':
            adminCreerUtilisateurController();
            break;
            // Voir un utilisateur
        case 'admin/voir-utilisateur':
            adminVoirUtilisateurController();
            break;
            // Modifier un utilisateur
        case 'admin/modifier-utilisateur':
            adminModifierUtilisateurController();
            break;
        // Supprimer un utilisateur
        case 'admin/delete-user':
            adminDelete();
            break;

        // ------------------------
        // ADMIN CHEFS
        // ------------------------
            // Voir tout les chefs
        case 'admin/chefs':
            adminChefController();
            break;
            // Créer un chef
        case 'admin/create-chef':
            adminAddChefController();
            break;
            // Voir un chef
        case 'admin/voir-chef':
            adminVoirChefController();
            break;
            // Modifier un chef
        case 'admin/modify-chef':
            adminModifyChefController();
            break;
            // Supprimer un chef
        case 'admin/delete-chef':
            adminDeleteChef();
            break;



        // ------------------------
        // ADMIN GARAGES
        // ------------------------
            // Tout les garages
        case 'admin/garages':
            adminGaragesController();
            break;
            // Modifier un garage
        case 'admin/modify-garage':
            adminModifyGaragesController();
            break;
            // Ajouter un garage
        case 'admin/add-garage':
            adminAddGarageController();
            break;
            // Supprimer un garage
        case 'delete-garage':
            deleteGarages();
            break;
        
        
        // ------------------------
        // ADMIN SERVICES
        // ------------------------
            // Tout les services
        case 'admin/services':
            adminServicesController();
            break;
            // Voir un service
        case 'admin/voir-services':
            adminVoirServicesController();
            break;
            // Voir les équipes
        case 'admin/voir-teams':
            adminVoirTeamsController();
            break;
            // Ajouter un service
        case 'admin/add-services':
            adminAddServicesController();
            break;
        case 'admin/delete-service':
            adminDeleteServiceItem();
            break;
            // Modifier un service
        case 'admin/modif-services':
            adminModifyServicesController();
            break;
        
        // ------------------------
        // ADMIN COMMANDES
        // ------------------------
        case 'admin/rdv':
            adminRDVController();
            break;
            // Voir rdv
        case 'admin/voir-rdv':
            adminVoirRDVController();
            break;
            // Supprimer un rendez-vous
        case 'admin/delete-rdv':
            adminDeleteRDV();
            break;
            // Ajouter l'heure d'ouverture
        case 'admin/add-time':
            adminTimeController();
            break;
        
        // ------------------------
        // ADMIN EMPLOYEE
        // ------------------------
            // Voir un employée
        case 'admin/voir-employee':
            adminVoirEmployeesController();
            break;
            // Modifiez un employee
        case 'admin/modify-employee':
            adminModifyEmployeesController();
            break;
            // Voir tout les employées
        case 'admin/employee':
            adminEmployeeController();
            break;
            // Ajoutez un employée
        case 'admin/add-employee':
            adminAddEmployeesController();
            break;
            // Supprimer un employee
        case 'admin/delete-employee':
            adminDeleteEmployee();
            break;


        // ------------------------
        // ADMIN MESSAGE
        // ------------------------
            // Listes des messages
        case 'admin/message':
            adminMessageController();
            break;
        case 'admin/delete-message':
            adminDeleteMessageController();
            break;

        // ------------------------
        // ADMIN AVIS
        // ------------------------
            // Tout les avis
        case 'admin/avis':
            adminAvisController();
            break;
            // Voir un avis
        case 'admin/voir-avis':
            adminVoirAvisController();
            break;
            // Supprimer un avis
        case 'admin/delete-avis':
            adminDeleteAvis();
            break;
        
        // ------------------------
        // ADMIN VENTE DE PIECE
        // ------------------------
        case 'admin/shop':
            indexAdminController();
            break;
            // Liste des commandes
        case 'admin/commande':
            adminCommandeController();
            break;
            // Voir un commande
        case 'admin/voir-commande':
            adminVoirCommandeController();
            break;
        // Création des catégories
        case 'admin/create/category':
            categoryController();
            break;
        // Voir les catégories
        case 'admin/voir-category':
            VoirCategoryController();
            break;
        // Création des produits
        case 'admin/create/info_category':
            info_categoryController();
            break;
        // Modifier un produit
        case 'admin/modify-produit':
            modifierProduitController();
            break;
        // Modifier un produit
        case 'admin/modify-category':
            modifierCategoryController();
            break;
        // Listes des produits
        case 'admin/info_category':
            voirProduitController();
            break;
        // Un produits
        case 'admin/voir-produit':
            ProduitController();
            break;
        case 'admin/delete-category':
            adminDeleteCategory();
            break;
        case 'admin/delete-commande':
            adminDeleteCommande();
            break;
            // Supprimer un utilisateur
        case 'admin/delete-produit':
            adminDeleteProduit();
            break;

        // ------------------------
        // ADMIN PARAMETTRE
        // ------------------------
        case 'admin/parameter':
            adminParameterController();
            break;
        case 'admin/create/service-client':
            adminAddServiceClientController();
            break;
            // Creer des astuces
        case 'admin/create/astuce':
            adminAddAstuceController();
            break;
            // Voir les astuces
        case 'admin/voir/astuce':
            adminVoirAstucesController();
            break;
            // supprimer les astuces
        case 'delete-astuce':
            deleteAstuce();
            break;
            // Creer des videos d'intro
        case 'admin/create/video':
            adminAddVideoController();
            break;
            // Voir des videos d'intro
        case 'admin/voir/video':
            adminVoirVideoController();
            break;
            // Supprimer une vidéo d'intro
        case 'delete-video':
            deleteIntroVideo();
            break;
            // Pourquoi nous
        case 'admin/create/pourquoi':
            adminAddWhyUsController();
            break;
            // Pourquoi nous
        case 'admin/voir/pourquoi':
            adminVoirWhyUsController();
            break;
            // supprimer pourquoi nous
        case 'delete-why':
            deleteWhyUs();
            break;

        // ------------------------
        // PAGE 404
        // ------------------------
        default:
            errorController();
            break;
    }
}