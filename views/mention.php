
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garage | Mentions legales</title>
    <link rel="shortcut icon" href="/assets/img/header-moteur.png" type="image/x-icon">

    <link rel="stylesheet" href="/assets/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/aos.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .services-bloc-grid-fond {
            text-align: left;
        }
        .admin-dashboard-column-grids-bloc-rows-info-email {
            color: black;
        }
    </style>
</head>
<body>
    <div class="services" id="service">
        <!-- <div class="services-bloc-bottom"></div> -->
        <h1 class="services-titles ">MENTIONS LEGALES</h1>
        <div class="services-bloc">
            <div class="services-bloc-grid">
                <!-- Bloc 1 -->
                <div class="services-bloc-grid-fond" data-aos="flip-right" data-aos-duration="1000">
                    <h3 class="services-bloc-grid-fond-title">Éditeur du site </h3>
                    <p class="admin-dashboard-column-grids-bloc-rows-info-email">
                        Le présent site est édité par le réseau <strong><?= $garage->nom ?></strong>, 
                        exploitant actuellement <strong><?= $garage_count ?> garages automobiles</strong>, 
                        avec une capacité maximale de <strong>trois (3) garages</strong>.
                    </p><br>
                    <h1 class="admin-dashboard-column-grids-bloc-title">
                        Responsable de publication :
                    </h1><br>
                    <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-user-circle"></i> <b>An-Gnen Angelo</b></span>
                    <br><br>
                    <p class="admin-dashboard-column-grids-bloc-title">
                        Adresse :
                        <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-map-marker-alt"></i> <b><?= htmlspecialchars($info_site->location) ?></b></span>
                    </p><br>
                    <p class="admin-dashboard-column-grids-bloc-title">
                        Phone :
                        <a href="tel:<?= $service_client->phone ?>" class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-phone"></i> <b><?= htmlspecialchars(formatPhone($service_client->phone)) ?></b></a>
                    </p><br>
                    <p class="admin-dashboard-column-grids-bloc-title">
                        Email :
                    </p><br>
                    <a href="mailto:<?= $service_client->email ?>"  class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-envelope"></i> <b><?= htmlspecialchars($service_client->email) ?></b></a>
                </div>
                <!-- Bloc 2 -->
                <div class="services-bloc-grid-fond" data-aos="flip-left" data-aos-duration="1000">
                    <h3 class="services-bloc-grid-fond-title">Activité </h3>
                    <p class="admin-dashboard-column-grids-bloc-rows-info-email">
                        <strong><?= $garage->nom ?></strong> propose des services automobiles incluant notamment :
                        entretien, réparation, lavage automobile, vente de pièces détachées
                        ainsi que des conseils et astuces liés à l’entretien des véhicules.
                    </p>
                </div>
                <!-- Bloc 3 -->
                <div class="services-bloc-grid-fond" data-aos="flip-right" data-aos-duration="1000">
                    <h3 class="services-bloc-grid-fond-title">Hébergement </h3>
                    <h1 class="admin-dashboard-column-grids-bloc-title">
                        Le site est hébergé par :
                    </h1><br>
                    <p class="admin-dashboard-column-grids-bloc-title">
                        Nom de l’hébergeur :
                    </p><br>
                    <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-user-circle"></i> <b>À compléter</b></span>
                    <br><br>
                    <p class="admin-dashboard-column-grids-bloc-title">
                        Adresse :
                    </p><br>
                    <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-map-marker-alt"></i> <b><?= htmlspecialchars($info_site->location) ?></b></span><br><br>
                    <p class="admin-dashboard-column-grids-bloc-title">
                        Pays :
                    </p><br>
                    <span  class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-envelope"></i> <b>À compléter</b></span>
                </div>
                <!-- Bloc 4 -->
                <div class="services-bloc-grid-fond " data-aos="flip-left" data-aos-duration="1000">
                    <h3 class="services-bloc-grid-fond-title">Propriété intellectuelle </h3>
                    <p class="admin-dashboard-column-grids-bloc-rows-info-email">
                        L’ensemble du contenu présent sur ce site (textes, images, logos, icônes,
                        graphismes, structure du site) est la propriété exclusive de 
                        <strong><?= $garage->nom ?></strong>, sauf mention contraire.
                    </p>
                    <p class="admin-dashboard-column-grids-bloc-rows-info-email">
                        Toute reproduction, représentation, modification, publication ou adaptation,
                        totale ou partielle, des éléments du site, par quelque procédé que ce soit,
                        est interdite sans l’autorisation écrite préalable de <strong><?= $garage->nom ?></strong>.
                    </p>
                </div>
                <!-- Bloc 5 -->
                <div class="services-bloc-grid-fond " data-aos="flip-right" data-aos-duration="1000">
                    <!-- <i class="services-bloc-grid-fond-icon "></i> -->
                    <h3 class="services-bloc-grid-fond-title">Responsabilité </h3>
                    <p class="admin-dashboard-column-grids-bloc-rows-info-email">
                        Les informations fournies sur ce site sont données à titre indicatif.
                        <strong><?= $garage->nom ?></strong> s’efforce d’assurer l’exactitude des informations diffusées,
                        mais ne saurait être tenu responsable des erreurs, omissions ou d’une
                        indisponibilité temporaire du service.
                    </p>
                    <p class="admin-dashboard-column-grids-bloc-rows-info-email">
                        L’utilisateur reconnaît utiliser les informations du site sous sa responsabilité exclusive.
                    </p>
                </div>
                <!-- Bloc 6 -->
                <div class="services-bloc-grid-fond" data-aos="flip-left" data-aos-duration="1000">
                    <h3 class="services-bloc-grid-fond-title">Liens externes </h3>
                    <p class="admin-dashboard-column-grids-bloc-rows-info-email">
                        Le site peut contenir des liens vers des sites tiers.
                        <strong><?= $garage->nom ?></strong> ne dispose d’aucun contrôle sur ces sites et décline toute responsabilité quant à leur contenu.
                    </p>
                </div>
                <!-- Bloc 7 -->
                <div class="services-bloc-grid-fond" data-aos="flip-right" data-aos-duration="1000">
                    <h3 class="services-bloc-grid-fond-title">Données personnelles </h3>
                    <p class="admin-dashboard-column-grids-bloc-rows-info-email">
                        Les informations personnelles collectées via les formulaires de contact sont destinées uniquement à <strong><?= $garage->nom ?></strong> et ne sont jamais cédées à des tiers.
                    </p>
                    <p class="admin-dashboard-column-grids-bloc-rows-info-email">
                        Conformément à la législation en vigueur, l’utilisateur dispose d’un droit
                        d’accès, de rectification et de suppression de ses données personnelles,
                        en adressant une demande à l’adresse suivante : <br><br> <a href="mailto:<?= $service_client->email ?>"  class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-envelope"></i> <b><?= htmlspecialchars($service_client->email) ?></b></a>
                    </p>
                </div>
                <!-- Bloc 8 -->
                <div class="services-bloc-grid-fond" data-aos="flip-left" data-aos-duration="1000">
                    <h3 class="services-bloc-grid-fond-title">Droit applicable </h3>
                    <p class="admin-dashboard-column-grids-bloc-rows-info-email">
                        Les présentes mentions légales sont soumises au droit en vigueur
                        dans le pays d’exploitation du réseau <strong><?= $garage->nom ?></strong>.
                        Tout litige sera soumis aux juridictions compétentes.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <ul class="footer-lists">
            <!-- <h6 class="footer-left">&copy; 2025 - An-Gnen Angelo</h6> -->
            <li class="footer-lists-title">
                <h2 class="footer-lists-item-link">Nos Services</h2>
            </li>
            <?php foreach ($nos_services as $service) { ?>
            <li class="footer-lists-item">
                <a href="<?= $service->nom == 'Lavage' ? '/?url=garage/service&garage=1&service=1&chef=6' : '/?url=about' ?>" class="footer-lists-item-link"><?= $service->nom ?></a>
            </li>
            <?php } ?>
            <li class="footer-lists-item">
                <a href="/?url=shop" class="footer-lists-item-link">Vente de pièce</a>
            </li>
        </ul>

        <ul class="footer-lists ">
            <li class="footer-lists-title">
                <h2 class="footer-lists-item-link">Heure d'ouverture</h2>
            </li>
            <?php foreach ($heures as $heure) : ?> 
                <?php $heure_ouverture = date_create($heure->ouverture) ?>
                <?php $heure_fermeture = date_create($heure->fermeture) ?>         
            <li class="footer-lists-item">
                <span class="footer-lists-item-link">
                    <b><?= ucfirst($heure->jour) ?> :</b> 
                    <?= date_format($heure_ouverture, 'H') . 'h' . date_format($heure_ouverture, 'i') ?> - <?= date_format($heure_fermeture, 'H') . 'h' . date_format($heure_fermeture, 'i') ?>
                </span>
            </li>
            <?php endforeach; ?> 
        </ul>
        <ul class="footer-lists ">
            <li class="footer-lists-title">
                <h2 class="footer-lists-item-link">Navigation</h2>
            </li>
            <li class="footer-lists-item"><a href="/?url=accueil" class="footer-lists-item-link">Accueil</a></li>
            <li class="footer-lists-item"><a href="/?url=about" class="footer-lists-item-link">Garages</a></li>
            <li class="footer-lists-item"><a href="/?url=garage&garage=1" class="footer-lists-item-link">Services</a></li>
            <li class="footer-lists-item"><a href="/?url=avis-client" class="footer-lists-item-link">Avis clients</a></li>
            <li class="footer-lists-item"><a href="/?url=voir/astuces" class="footer-lists-item-link">Astuces</a></li>
        </ul>

        <ul class="footer-lists ">
            <li class="footer-lists-title">
                <h2 class="footer-lists-item-link">Contact</h2>
            </li>
            <?php if ($service_client != false) : ?>
            <li class="footer-lists-item">
                <a href="mailto:<?= $service_client->email ?>"  class="footer-lists-item-link">
                    <i class="fas fa-envelope footer-color-icon"></i>&nbsp;
                    <?= $service_client->email ?>
                </a></li>
            <li class="footer-lists-item">
                <a href="tel:<?= $service_client->phone ?>" class="footer-lists-item-link">
                    <i class="fas fa-phone footer-color-icon"></i>&nbsp;
                    <?= htmlspecialchars(formatPhone($service_client->phone)) ?>
                </a></li>
            <li class="footer-lists-item"><a href="#" class="footer-lists-item-link">
                    <i class="fas fa-location-dot footer-color-icon"></i>&nbsp;
                    <?= htmlspecialchars($info_site->location) ?></a></li>
            <?php endif; ?>
            
            <div class="footer-right">
                <a href="<?= htmlspecialchars($info_site->facebook) ?>" target="_blank" class="footer-right-icon">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="<?= htmlspecialchars($info_site->instagram) ?>" target="_blank" class="footer-right-icon">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="<?= htmlspecialchars($info_site->whatsapp) ?>" target="_blank" class="footer-right-icon">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
            </div>
        </ul>
        

        <ul class="footer-lists" id="footer-fixed">
            <li class="footer-lists-item">
                <a href="/" class="footer-lists-item-logo">
                    <img src="/uploads/image/parameter/<?= $info_site->logo ?>" class="footer-lists-item-logo-image" alt="LOGO">
                </a>
            </li>
        </ul>

        <ul>
            <li class="mentions-legal">
                <span class="mentions-legal-item">
                    &copy; <?= date('Y') ?>&nbsp;
                    <span>An-Gnen Angelo</span> &nbsp; - &nbsp;
                    <a href="/?url=mentions-legales" target="_blank" class="mentions-legal-item-link">
                        Mentions légales
                    </a>
                </span>
            </li>
        </ul>
    </footer>

    <!-- AOS -->
    <script src="/assets/js/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>