<?php
    require_once ROOT . '/app/models/admin/garage.php';
    require_once ROOT . '/app/models/user.php';
    require_once ROOT . '/app/models/parameter.php';
    require_once ROOT . '/app/models/admin/message.php';
    $service_client = userSelectInfoServiceClient();
    $garages = findGaragesAll();
    if (isset($_SESSION['user'])) {
        $user_one = findUserById($_SESSION['user']['id']);
    } elseif (isset($_SESSION['admin'])) {
        $user_one = findUserById($_SESSION['admin']['id']);
    }
    // ID du service client
    $sc_id = userFindUserReceiver();

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garage | <?= htmlspecialchars($title) ?></title>

    <link rel="shortcut icon" href="/assets/img/header-moteur.png" type="image/x-icon">

    <link rel="stylesheet" href="/assets/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/aos.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/swiper.css">
    <link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>

<body>

<!-- ESPACE UTILISATEUR -->
<!-- SESSION EXIST -->
<?php if (isset($_SESSION['user']) && $title !== 'voir piece' || isset($_SESSION['admin']) && $title !== 'voir piece') { ?>
    <nav class="nav">
        <!-- PAGE PROFIL -->
        <?php if ((isset($_SESSION['user']) || isset($_SESSION['admin'])) && 
                    $title === 'profil') { ?>
            <a href="/?url=accueil">
                <span class="nav-list-item-link-profil">
                    <i class="fas fa-home"></i>
                </span>
                Accueil
            </a>
            <a href="/?url=logout" id="logout"><i class="fas fa-power-off"></i>&nbsp;&nbsp; Se déconnecter</a>
        <?php } elseif ((isset($_SESSION['user']) || isset($_SESSION['admin'])) && 
                        $title !== 'profil' && 
                        $title !== 'send message' && 
                        $title !== 'Voir commande' && 
                        $title !== 'Commande' && 
                        $title !== 'Rendez-vous') { ?>
            <a href="<?= isset($_SESSION['user']) ? '/?url=accueil' : '/?url=admin/dashboard' ?>" class="nav-logo">
                <img src="/uploads/image/parameter/<?= $service_client->logo ?>" class="image" alt="LOGO">
            </a>
            <ul class="nav-list">
                <li class="nav-list-item">
                    <a href="/?url=accueil"
                    class="nav-list-item-link <?= $title === 'index' ? 'actives' : '' ?>">
                    Accueil
                    </a>
                </li>
                <li class="nav-list-item">
                    <a href="/?url=shop"
                    class="nav-list-item-link <?= 
                                        $title === 'shop' || 
                                        $title === 'confirmation' || 
                                        $title === 'checkout' 
                                        ? 'actives' : '' ?>">
                    <?php if ($title === 'checkout' || $title === 'confirmation')  { ?>
                        Commande
                    <?php } else { ?>
                        Vente
                    <?php } ?>
                    </a>
                </li>
                <li class="nav-list-item">
                    <a href="/?url=about"
                    class="nav-list-item-link <?= $title === 'about' ? 'actives' : '' ?>">
                    Garages
                    </a>
                </li>
                <li class="nav-list-item service">
                    <a class="nav-list-item-link <?= $title === 'Garage' ? 'actives' : '' ?>">
                        Services
                    </a>
                    <ul class="drowpdwon-list">
                        <?php foreach ($garages as $garage) { ?>
                        <li>
                            <a class="nav-list-item-link <?= 
                                        $title === $garage->garage ?
                                        'actives' : '' ?>"
                                        href="/?url=garage&garage=<?= $garage->id ?>">
                                <?= $garage->location ?>
                            </a>
                        </li>
                        <?php } ?>
                    </ul>
                </li>
                <li class="nav-list-item">
                    <a href="/?url=avis-client"
                    class="nav-list-item-link <?= 
                                                    $title === 'avis client' ||
                                                    $title === 'Donnez votre avis' 
                                                    ? 'actives' : '' ?>">
                    <?= $title === 'Donnez votre avis' ? 'Donnez un avis' : 'Avis clients'?>
                    </a>
                </li>
                <li class="nav-list-item">
                    <a href="/?url=contact"
                    class="nav-list-item-link <?= $title === 'contact' ? 'actives' : '' ?>">
                    Contact
                    </a>
                </li>
                <li class="nav-list-item">
                    <a href="/?url=profil" class="nav-list-item-link-profil" title="<?= $user_one->firstname . ' ' . $user_one->lastname ?>">
                        <!-- <i class="fas fa-user"></i> -->
                         <img src="/uploads/image/profil/<?= $user_one->photo ?>" alt="" >
                    </a>
                </li>
            </ul>
        <?php } ?>
        <!-- INTERDICTION DU MENU -->
        <?php if (!in_array($title, ['profil', 'message', 'Rendez-vous', 'Voir commande', 'Commande', 'send message'])): ?>
        <div id="menuHumbergers" class="menuHumberger">
            <span class="menuHumberger-span"></span>
            <span class="menuHumberger-span"></span>
            <span class="menuHumberger-span"></span>
        </div>
        <?php endif; ?>
    </nav>






<!-- SESSION NOT EXIST -->
<?php } elseif (!isset($_SESSION['user']) && $title !== 'voir piece' && $title !== 'Mot de passe oublié' || 
                !isset($_SESSION['admin']) && $title !== 'voir piece' && $title !== 'Mot de passe oublié') { ?>
    <nav class="nav">
        <a href="/?url=accueil" class="nav-logo">
            <img src="/uploads/image/parameter/<?= $service_client->logo ?>" class="image" alt="LOGO">
        </a>

        <ul class="nav-list">
            <li class="nav-list-item">
                <a href="/?url=accueil"
                class="nav-list-item-link <?= $title === 'index' ? 'actives' : '' ?>">
                Accueil
                </a>
            </li>
            <li class="nav-list-item">
                <a href="/?url=about"
                class="nav-list-item-link <?= $title === 'about' ? 'actives' : '' ?>">
                Garages
                </a>
            </li>
            <li class="nav-list-item service">
                <a class="nav-list-item-link <?= $title === 'Garage' ? 'actives' : '' ?>">
                    Services
                </a>
                <ul class="drowpdwon-list">
                    <?php foreach ($garages as $garage) { ?>
                    <li>
                        <a class="nav-list-item-link <?= 
                                    $title === $garage->garage ?
                                    'actives' : '' ?>"
                                    href="/?url=garage&garage=<?= $garage->id ?>">
                            <?= $garage->location ?>
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </li>
            <li class="nav-list-item">
                <a href="/?url=avis-client"
                class="nav-list-item-link <?= 
                                                $title === 'avis client' ||
                                                $title === 'Donnez votre avis' 
                                                ? 'actives' : '' ?>">
                <?= $title === 'Donnez votre avis' ? 'Donnez un avis' : 'Avis clients'?>
                </a>
            </li>
            <li class="nav-list-item">
                <a href="/?url=contact"
                class="nav-list-item-link <?= $title === 'contact' ? 'actives' : '' ?>">
                Contact
                </a>
            </li>
            <li class="nav-list-item">
                <a href="/?url=login" class="nav-list-item-link desactive-user">
                    Se connecter
                </a>
            </li>
        </ul>
        <div id="menuHumbergers" class="menuHumberger">
            <span class="menuHumberger-span"></span>
            <span class="menuHumberger-span"></span>
            <span class="menuHumberger-span"></span>
        </div>
    </nav>
<?php } ?>




<?php if (isset($_SESSION['user']) && 
            $title !== 'send message' && 
            $title !== 'profil' && 
            $title !== 'Rendez-vous' && 
            $title !== 'Voir commande' &&
            $title !== 'Commande' &&
            $title !== 'voir piece'): ?>
    <a href="/?url=message&id=<?= $sc_id->id ?>" title="Ouvrir une discussion" id="btn-fixed">
        <i class="fab fa-facebook-messenger"></i>
    </a>
<?php endif; ?>








