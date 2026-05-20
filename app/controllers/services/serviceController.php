<?php

require_once ROOT . '/include/number.php';
require_once ROOT . '/app/models/admin/garage.php';
require_once ROOT . '/app/models/parameter.php';
function serviceController() {
    if (!isset($_GET['chef']) || !isset($_GET['garage']) || !isset($_GET['service'])) {
        return errorController(); // Sécurité
    }
    
    // TOUT LES EMPLOYEE D'UN CHEF
    $chef_id = (int) $_GET['chef'];
    $chef_one = findChefById($chef_id);
    
    $is = userSelectInfoServiceClient();
    $sc = userSelectServiceClientInSite();


    $garage = (int) $_GET['garage'];
    // Trouver un garage
    $g = findGarageById($garage);
    // TITRE
    // $title = $g->location ?? '';
    $title = 'Garage';
    // Recuperer une seule service
    $s = (int) $_GET['service'];
    $service_one = findOneService($garage, $s);

    // Sécurité
    if (!$chef_one || !$g || !$service_one) {
        header("Location: /?url=erreur");
        exit;
    }
    // Trouver tout service dans un garage
    $services = userFindServiceGarageById($garage, $s);

    // Récuperer le nombre de reservation de chaque garage
    $nbr_reservations = getGaragesWithReservationsCount();

    // Grouper les services
    $groupe_services = groudServiceById($garage, $s);

    // Récuperer tout les types de service
    $formulaires = findTypeServiceGarageLimitOne( $s);
    // Trouver un chef dans un garage
    $chef = findChefServiceGarageById($garage);
    // Affiche un employée dans un garage
    $employee = userFindEmployeeServiceGarageById($garage, $s);

    // Trouver tout les heures d'ouverture
    $heures = userFindTimeGarage($garage);
    

    // DEMANDEZ UN LAVAGISTE
    if (isset($_POST['lavage-btn'])) {
        $valid = true;
        $error = [];

        // Nettoyage
        $dates        = $_POST['dates'] ?? '';
        $times        = $_POST['times'] ?? '';
        // var_dump($dates);die;
        
        $type_service = $_POST['type_service'] ?? '';
        $modeles = trim(ucfirst($_POST['modeles'] ?? ''));
        
        // Recupération du jour (Monday->Sunday)
        $recup_jour = date('l', strtotime($dates));
        // Remplaçons les jours en français
        $jour_remplacer = [
                    'Monday' => 'lundi',
                    'Tuesday' => 'mardi',
                    'Wednesday' => 'mercredi',
                    'Thursday' => 'jeudi',
                    'Friday' => 'vendredi',
                    'Saturday' => 'samedi',
                    'Sunday' => 'dimanche'
                ];
        // Recupération du Jour (lundi->dimanche)
        $jour = str_replace(
                            array_keys($jour_remplacer),
                            array_values($jour_remplacer), $recup_jour
                            );

        // Tab vide pour inserer les jours
        $days = [];
        foreach ($heures as $key => $h) {
            $days[] = $h->jour;
        }
        
        //  Vérification champs obligatoires
        if (
            empty($dates) ||
            empty($times) ||
            empty($type_service) ||
            empty($modeles)
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
        } 
        elseif (strlen($modeles) > 30) {
            $valid = false;
            $error['full'] = 'Votre text est trop long';
        }

        
        // Validation de la DATE
        elseif ($valid) {
            $rdv = new DateTime("$dates $times");
            $now = new DateTime();
            
            $threeMonthsLater = (new DateTime())->modify('+3 months');

            if ($rdv <= $now) {
                $valid = false;
                $error['full'] = 'Desolé la date doit être future';
            }
            elseif ($rdv > $threeMonthsLater) {
                $valid = false;
                $error['full'] = 'La date ne peut pas dépasser 3 mois à partir d’aujourd’hui';
            }
            elseif (!in_array($jour, $days)){
                $valid = false;
                $error['full'] = 'Desolé nous sommes fermer dans ce jour';
            }
        }

         // 1 - Validation HEURE
        if (!empty($times)) {
            // Validation HEURE
            foreach ($heures as $key => $h) {
                if ($times < $h->ouverture || 
                    $times >= $h->fermeture
                ) {
                    $valid = false;
                    $error['full'] = 'Desolé à cette heure nous sommes fermer';
                }
            }
        }

        // Vérification du SERVICE ITEM
        $verif_service = findServiceItemById($type_service, $s);
        if (empty($verif_service)) {
            $valid = false;
            $error['full'] = 'Le service est incorrect';
        }
        

        if (!empty($dates)) {
            // Vérification de la date de rendez-vous
            $verif_date = findConfirmeRDV($dates, $garage, $s);
            $rdv_confirme = listAllRdvConfirme($dates, $garage, $s);
            if ($verif_date != false || $rdv_confirme != false) {
                $valid = false;
                $error['full'] = 'Désolée la date de rendez-vous est déjà pris';
            }
        }
        

        // Message pour le défilement
        if (isset($error['full']) && $error['full'] || isset($error['create']) && $error['create']) {
            echo '<script>
                    document.getElementById("form_section").scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                </script>';
        }

        
        // Si tout est bon
  
        if ($valid) {

                insertDemandezLavagiste(
            $garage, 
            $s, 
            $type_service, 
            $chef_id, 
            $_SESSION['user']['id'], 
            $dates, 
            $times, 
            $modeles);
            

            $error['create'] = "Votre demande a été envoyé avec succès";
        }

    }
    // DEMANDEZ UN LAVAGISTE
    if (isset($_POST['mecanique-btn'])) {
        $valid = true;
        $error = [];

        // Nettoyage
        $dates        = $_POST['dates'] ?? '';
        $times        = $_POST['times'] ?? '';
        $modeles = trim(ucfirst($_POST['modeles'] ?? ''));
        $messages = trim(ucfirst($_POST['messages'] ?? ''));

         // Recupération du jour (Monday->Sunday)
        $recup_jour = date('l', strtotime($dates));
        // Remplaçons les jours en français
        $jour_remplacer = [
                    'Monday' => 'lundi',
                    'Tuesday' => 'mardi',
                    'Wednesday' => 'mercredi',
                    'Thursday' => 'jeudi',
                    'Friday' => 'vendredi',
                    'Saturday' => 'samedi',
                    'Sunday' => 'dimanche'
                ];
        // Recupération du Jour (lundi->dimanche)
        $jour = str_replace(
                            array_keys($jour_remplacer),
                            array_values($jour_remplacer), $recup_jour
                            );

        // Tab vide pour inserer les jours
        $days = [];
        foreach ($heures as $key => $h) {
            $days[] = $h->jour;
        }
        if (
            empty($dates) || 
            empty($times) ||
            empty($messages) ||
            empty($modeles)
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
        } 
        elseif (strlen($modeles) > 30 || strlen($messages) > 30) {
            $valid = false;
            $error['full'] = 'Votre text est trop long';
        }
        
        // Validation de la DATE
        elseif ($valid) {
            $rdv = new DateTime("$dates $times");
            $now = new DateTime();
            
            $threeMonthsLater = (new DateTime())->modify('+3 months');

            if ($rdv <= $now) {
                $valid = false;
                $error['full'] = 'Desolé la date doit être future';
            }
            elseif ($rdv > $threeMonthsLater) {
                $valid = false;
                $error['full'] = 'La date ne peut pas dépasser 3 mois à partir d’aujourd’hui';
            }
            elseif (!in_array($jour, $days)){
                $valid = false;
                $error['full'] = 'Desolé nous sommes fermer dans ce jour';
            }
            elseif (!empty($dates)) {
                // Vérification de la date de rendez-vous
                $verif_date = findConfirmeRDV($dates, $garage, $s);
                $rdv_confirme = listAllRdvConfirme($dates, $garage, $s);
                if ($verif_date != false || $rdv_confirme != false) {
                    $valid = false;
                    $error['full'] = 'Désolée la date de rendez-vous est déjà pris';
                }
            }
        }
         // 1 - Validation HEURE
        if (!empty($times)) {
            // Validation HEURE
            foreach ($heures as $key => $h) {
                if ($times < $h->ouverture || 
                    $times >= $h->fermeture
                ) {
                    $valid = false;
                    $error['full'] = 'Desolé à cette heure nous sommes fermer';
                }
            }
        }
        
        
        
        
        // Message pour le défilement
        if (isset($error['full']) && $error['full'] || isset($error['create']) && $error['create']) {
            echo '<script>
                    document.getElementById("form_section").scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                </script>';
        }

        // Si tout est bon
  
        if ($valid) {

                insertDemandezMecanicien(
            $garage, 
            $s,
            $chef_id, 
            $_SESSION['user']['id'], 
            $dates, 
            $times, 
            $modeles,
           $messages);
            

            $error['create'] = "Votre demande a été envoyé avec succès";
        }

    }
    // DEMANDEZ DEPANNEUR INSERTION

    if (isset($_POST['depannage-btn'])) {

        $valid = true;
        $error = [];


        $dates        = $_POST['dates'] ?? '';
        $times        = $_POST['times'] ?? '';
        $distances    = $_POST['distances'] ?? '';
        $adresses     = trim(ucfirst($_POST['adresses'] ?? ''));
        $type_service = $_POST['type_service'] ?? '';
        $messages     = trim(ucfirst($_POST['messages'] ?? ''));

         // Recupération du jour (Monday->Sunday)
        $recup_jour = date('l', strtotime($dates));
        // Remplaçons les jours en français
        $jour_remplacer = [
                    'Monday' => 'lundi',
                    'Tuesday' => 'mardi',
                    'Wednesday' => 'mercredi',
                    'Thursday' => 'jeudi',
                    'Friday' => 'vendredi',
                    'Saturday' => 'samedi',
                    'Sunday' => 'dimanche'
                ];
        // Recupération du Jour (lundi->dimanche)
        $jour = str_replace(
                            array_keys($jour_remplacer),
                            array_values($jour_remplacer), $recup_jour
                            );

        // Tab vide pour inserer les jours
        $days = [];
        foreach ($heures as $key => $h) {
            $days[] = $h->jour;
        }
        
        if (
            empty($dates) ||
            empty($times) ||
            empty($distances) ||
            empty($adresses) ||
            empty($type_service) ||
            empty($messages)
        ) {
            $valid = false;
            $error['full'] = 'Veuillez compléter tous les champs';
        }

         
        // Validation distance (numérique)
        elseif (!is_numeric($distances) || $distances <= 0) {
            $valid = false;
            $error['full'] = 'Distance invalide';
        }
        elseif (strlen($adresses) > 30) {
            $valid = false;
            $error['full'] = 'Votre adresse est trop long';
        }
         // 1 - Validation HEURE
        // Validation de la DATE
        elseif ($valid) {
            $rdv = new DateTime("$dates $times");
            $now = new DateTime();
            
            $threeMonthsLater = (new DateTime())->modify('+3 months');

            if ($rdv <= $now) {
                $valid = false;
                $error['full'] = 'Desolé la date doit être future';
            }
            elseif ($rdv > $threeMonthsLater) {
                $valid = false;
                $error['full'] = 'La date ne peut pas dépasser 3 mois à partir d’aujourd’hui';
            }
            elseif (!in_array($jour, $days)){
                $valid = false;
                $error['full'] = 'Desolé nous sommes fermer dans ce jour';
            }
            elseif (!empty($dates)) {
                // Vérification de la date de rendez-vous
                $verif_date = findConfirmeRDV($dates, $garage, $s);
                $rdv_confirme = listAllRdvConfirme($dates, $garage, $s);
                if ($verif_date != false || $rdv_confirme != false) {
                    $valid = false;
                    $error['full'] = 'Désolée la date de rendez-vous est déjà pris';
                }
            }
        }
         // 1 - Validation HEURE
        if (!empty($times)) {
            // $timeObj = DateTime::createFromFormat('H:i', $times);
            // // Heure
            // $recup_heure = date_format($timeObj,"H");
            // // Minute
            // $recup_minute = date_format($timeObj,"i");
            // Validation HEURE
            foreach ($heures as $key => $h) {
                if ($times < $h->ouverture || 
                    $times >= $h->fermeture
                ) {
                    $valid = false;
                    $error['full'] = 'Desolé à cette heure nous sommes fermer';
                }
            }
        }

        

        // Vérification du SERVICE ITEM
        $verif_service = findServiceItemById($type_service, $s);
        if (empty($verif_service)) {
            $valid = false;
            $error['full'] = 'Le service est incorrect';
        }
        

        

        // Message pour le défilement
        if (isset($error['full']) && $error['full'] || isset($error['create']) && $error['create']) {
            echo '<script>
                    document.getElementById("form_section").scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                </script>';
        }

        if ($valid) {

            insertDemandezDepanneur(
                (int)$garage,
                $s,
                $type_service,
                (int)$chef_id,
                $_SESSION['user']['id'],
                $dates,
                $times,
                $messages,
                $distances,
                $adresses
            );

            $error['create'] = "Votre demande a été envoyée avec succès";
        }
    }

    require_once ROOT . "/views/layouts/header.php"; 
    require_once ROOT . "/views/services/service.php";
    require_once ROOT . "/views/layouts/footer.php";

}
function voirAstucesController() {
    
    // TITRE
    $title = 'Astuces';
    $astuces = findAstucesAll();
    
    require_once ROOT . "/views/layouts/header.php"; 
    require_once ROOT . "/views/services/voir-astuces.php";
    require_once ROOT . "/views/layouts/footer.php";

}

