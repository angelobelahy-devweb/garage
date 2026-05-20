<?php
    require_once ROOT . '/app/models/admin/utilisateur.php';
    require_once ROOT . '/app/models/parameter.php';
    require_once ROOT . '/app/models/admin/shop.php';
    require_once ROOT . '/app/models/admin/rdv.php';

    $service_client = userSelectInfoServiceClient();

    $count_message = countMessageNotVue();

    $commande_attente = adminCountEnAttenteCommande();

    $avis_pas_affichez = adminCountAvisNotAffiche();

    $rdv_attente = adminCountEnAttenteRDV();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garage | <?= htmlspecialchars($title) ?></title>

    <link rel="shortcut icon" href="/assets/img/header-moteur.png" type="image/x-icon">

    <link rel="stylesheet" href="/assets/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/aos.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/swiper.css">
    <link
  rel="stylesheet"
  href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>
</head>
<body>
    <main class="admin-main">
        <aside class="admin-main-aside">
            <ul class="admin-main-aside-list">
                <li class="admin-main-aside-list-item">
                    <a title="Dashbord" href="/?url=admin/dashboard" class="admin-main-aside-list-item-link <?= $title == 'Admin Dashboard' ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-home"></i></span>
                        <span class="admin-main-aside-list-item-link-text">Dashboard</span>
                    </a>
                </li>
                <li class="admin-main-aside-list-item">
                    <a title="Utilisateur" href="/?url=admin/utilisateur" class="admin-main-aside-list-item-link 
                    <?= $title == 'Admin Utilisateur' || 
                        $title == 'Admin Create User'|| 
                        $title == 'Admin Voir User' || 
                        $title == 'Admin Modifie User' 
                    ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-user"></i></span>
                        <span class="admin-main-aside-list-item-link-text">Utilisateur</span>
                    </a>
                </li>
                <li class="admin-main-aside-list-item">
                    <a title="Chef" href="/?url=admin/chefs" class="admin-main-aside-list-item-link 
                    <?= $title == 'Admin Voir Chef' ||
                        $title == 'Admin Modifier Chef' ||
                        $title == 'Admin Create Chef'  
                    ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-graduation-cap"></i></span>
                        <span class="admin-main-aside-list-item-link-text">Chef</span>
                    </a>
                </li>
                <li class="admin-main-aside-list-item">
                    <a title="Service" href="/?url=admin/services" class="admin-main-aside-list-item-link 
                    <?= $title == 'Admin Voir Service' ||
                        $title == 'Admin Modifier Service' ||
                        $title == 'Admin Create Service'||
                        $title == 'Admin Services' ||
                        $title == 'Admin Voir Services' ||
                        $title == 'Admin Ajouter Services'  
                    ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-car-crash"></i></span>
                        <span class="admin-main-aside-list-item-link-text">Service</span>
                    </a>
                </li>
                <li class="admin-main-aside-list-item">
                    <a title="Garage" href="/?url=admin/garages" class="admin-main-aside-list-item-link 
                    <?= $title == 'Admin Garages' ||
                        $title == 'Admin Add Garage' ||
                        $title == 'Admin Modifier Garage' 
                    ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-warehouse"></i></span>
                        <span class="admin-main-aside-list-item-link-text">Garage</span>
                    </a>
                </li>
                
                <li class="admin-main-aside-list-item">
                    <a title="Employée" href="/?url=admin/employee" class="admin-main-aside-list-item-link 
                    <?= $title == 'Admin Employee' ||
                        $title == 'Admin Voir Employee' ||
                        $title == 'Admin Modifier Employee' ||
                        $title == 'Admin Ajouter Employee'
                        ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-people-carry"></i></span>
                        <span class="admin-main-aside-list-item-link-text">Employée</span>
                    </a>
                </li>
                <li class="admin-main-aside-list-item">
                    <a title="Employée" href="/?url=admin/rdv" class="admin-main-aside-list-item-link 
                    <?= $title == 'Admin RDV' ||
                        $title == 'Admin Voir RDV'
                        ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-envelope-open-text"></i></span>
                        <span class="admin-main-aside-list-item-link-text">RDV</span>
                        <span class="admin-main-aside-list-item-link-count">
                            <?= $rdv_attente ?>
                        </span>
                    </a>
                </li>
                <li class="admin-main-aside-list-item">
                    <a title="Produit" href="/?url=admin/shop" class="admin-main-aside-list-item-link <?=
                     $title == 'Admin Shop' ||
                     $title == 'Admin Add Produit' ||
                     $title == 'Admin Produit' ||
                     $title == 'Admin Voir Produit' ||
                     $title == 'Admin Voir Category' ||
                     $title == 'Admin Commande' ||
                     $title == 'Admin Voir Commande' ||
                     $title == 'Admin Add Category'
                     ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-cart-arrow-down"></i></span>
                        <span class="admin-main-aside-list-item-link-text">Vente</span>
                        <span class="admin-main-aside-list-item-link-count">
                            <?= $commande_attente ?>
                        </span>
                    </a>
                </li>
                <li class="admin-main-aside-list-item">
                    <a title="Paramettre" href="/?url=admin/avis" class="admin-main-aside-list-item-link <?= $title == 'Admin Paramettre' ||
                        $title == 'Admin Avis' ||
                        $title == 'Admin Voir Avis'
                        ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-star"></i></span>
                        <span class="admin-main-aside-list-item-link-text">Avis</span>
                        <span class="admin-main-aside-list-item-link-count">
                            <?= $avis_pas_affichez ?>
                        </span>
                    </a>
                </li>
                <li class="admin-main-aside-list-item">
                    <a title="Paramettre" href="/?url=admin/parameter" class="admin-main-aside-list-item-link 
                    <?= $title == 'Admin Parameter' ||
                    $title == 'Admin add parameter'
                    ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-cog"></i></span>
                        <span class="admin-main-aside-list-item-link-text">Paramettre</span>
                    </a>
                </li>
                <li class="admin-main-aside-list-item">
                    <a title="Paramettre" href="/?url=logout" class="admin-main-aside-list-item-link <?= $title == 'Admin Paramettre' ? 'admin-active' : '' ?>">
                        <span class="admin-main-aside-list-item-link-icon"><i class="fas fa-power-off"></i></span>
                        <span class="admin-main-aside-list-item-link-text">Déconnexion</span>
                    </a>
                </li>
            </ul>
            </ul>
        </aside>
        <nav class="admin-main-nav">
            <a href="/?url=accueil" class="admin-main-nav-logo">
                <img src="/uploads/image/parameter/<?= $service_client->logo ?>" width="50" alt="Logo Garage">
            </a>
            <div class="admin-main-nav-row">
                <a href="/?url=admin/message" class="admin-main-nav-row-icon">
                    <span class="admin-main-nav-row-icon-count">
                        <?= $count_message ?>
                    </span>
                    <i class="fab fa-facebook-messenger"></i>
                </a>
                <a href="/?url=logout" class="admin-main-nav-row-btn">
                    Se déconnecter
                </a> 
                <label for="admin_menu" class="admin-main-nav-row-menu">
                    <i class="fas fa-bars"></i>
                </label>
                <input type="checkbox" id="admin_menu" class="admin-main-nav-row-menu-input" hidden>
            </div>
        </nav>
        <script>
            let menu = document.querySelector('.admin-main-nav-row-menu');
            let input = document.querySelector('.admin-main-nav-row-input');
            let aside = document.querySelector('.admin-main-aside');
            let dashboard = document.querySelector('.admin-dashboard');
            menu.addEventListener('click', function() {
                aside.style.position = 'fixed';
                aside.style.top = '0';
                aside.style.left = '0';
                aside.style.right = '0';
                aside.style.bottom = '0';
                aside.style.zIndex = '10';
                aside.style.display = 'flex';
                aside.style.justifyContent = 'center';
                aside.style.alignItems = 'center';
                aside.style.padding = '0';
                aside.style.gap = '10px';
                if (window.innerWidth > 768) {
                    aside.style.position = 'fixed';
                    aside.style.top = '0';
                    aside.style.left = '-100%';
                    aside.style.right = '0';
                    aside.style.bottom = '0';
                    aside.style.zIndex = '10';
                }
            });
        </script>