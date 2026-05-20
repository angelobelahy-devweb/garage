<!-- Page d'accueil -->
<header class="header" id="accueil">

    <!-- <img class="header-fond" src="../assets/img/header-1.jpg" alt="Moteur"> -->
    <img class="header-fond" src="../assets/img/gif/vilebrequin.GIF" alt="Vilebrequin">
    <img class="header-moteur scroll-anim" src="../assets/img/header-moteur.png" alt="Bloc moteur" id="moteur">
    <span class="header-play_moteur scroll-anim" id="play_moteur">
        <span id="play_btn">
            <i class="fas fa-play"></i>
        </span>
        <span id="pause_btn">
            <i class="fas fa-pause"></i>
        </span>
    </span>
    <div class="header-bloc">
        <!-- Si y a une session -->
        <?php if (isset($_SESSION['user']) || isset($_SESSION['admin'])) { ?>
            <h1 class="header-bloc-title  scroll-anim">Bienvenue <span class="header-bloc-title-text scroll-anim"><?= $user_one->firstname . ' ' . $user_one->lastname ?></span></h1>
        <?php } else { ?>
            <!-- Si y a pas une session -->
            <h1 class="header-bloc-title scroll-anim">Un garage <span class="header-bloc-title-text"> moderne</span> & <span class="header-bloc-title-text scroll-anim"> professionnel</span></h1>
        <?php } ?>
        

        
        <!-- <p class="header-bloc-para  scroll-anim">Depuis plus de 10 ans, notre garage accompagne ses clients avec sérieux, transparence et expertise. Nous proposons des services de haute qualité grâce à une équipe expérimentée et des équipements modernes.</p> -->
        <p class="header-bloc-para  scroll-anim">Nous proposons des services de haute qualité grâce à une équipe expérimentée et des équipements modernes.</p>
        <p class="header-bloc-para  scroll-anim">Trouvez rapidement un garage fiable où que vous soyez.</p>
        <i class="header-bloc-italic   scroll-anim">Votre voiture mérite le meilleur service</i>
        
        <button id="savoirPlusBtn" class="header-bloc-btn scroll-anim">En savoir plus</button>
    </div>
</header>

<!-- En savoir plus -->
<div id="savoirPlus">
    <div class="savoir-plus  scroll-anim">
        <button id="savoirClose" class="savoir-plus-times">
            <i class="fas fa-times"></i>
        </button>
        <h1 class="propos-titles">Savoir plus :</h1>
        <br>
        <div class="savoir-plus-para">
            <p class="header-bloc-para">Notre <strong><?= $garage->garage ?></strong> existe depuis plusieurs années et s’est construit une solide réputation auprès de nos clients, grâce à un travail sérieux, une expertise continue et une vraie passion pour la mécanique automobile. Nous ne sommes pas simplement un lieu où l’on répare des véhicules : nous sommes un centre d’accompagnement automobile complet, dédié à la sécurité, au bien-être et à la satisfaction de chaque conducteur. Dès votre arrivée, nous vous accueillons avec bienveillance, car votre confiance est notre priorité. Chaque véhicule mérite un soin particulier, quelle que soit sa marque ou son ancienneté, et cela fait partie de notre engagement quotidien. Notre équipe est composée de mécaniciens certifiés, formés aux technologies les plus récentes du
                secteur automobile. Les voitures modernes embarquent de plus en plus de systèmes électroniques avancés, et
                nous mettons à jour nos compétences pour rester à la hauteur de ces innovations.
            </p>
        </div>

    </div>
</div>

<!-- A propos du garage -->
<?php   require_once ROOT . "/views/about.php"; ?>

<!-- Services -->
<?php require_once ROOT . "/views/layouts/proposition.php"; ?>

<!-- Avis des client -->
<?php require_once ROOT . "/views/avis/client.php"; ?>

<!-- Contact -->
<?php require_once ROOT . "/views/contact/contact.php"; ?>