<!-- Avis des client -->
<section class="avi" id="client">
    <?php if ($avis_clients != false) : ?>
    <div class="avi-top">
        <h1 class="avi-top-titles scroll-anim">Ce Que Nos <span class="avi-top-titles-text">Clients</span> Disent</h1>
        <p class="avi-top-description  stagger stagger-left">En donnant votre avis vous m'aidiez à me progressé dans mon domaine
        </p>
        <br>
    </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['user']) || isset($_SESSION['admin'])) : ?>
    <a href="/?url=donnez-avis" class="avi-donner stagger stagger-right">
        Donnez votre avis
    </a>
    <?php endif; ?>
    <?php if ($avis_clients != false) : ?>
    <div class="avi-center">
        <div class="next-icon stagger stagger-right">
            <i class="fas fa-arrow-right"></i>
        </div>
        <div class="prev-icon stagger stagger-left">
            <i class="fas fa-arrow-left"></i>
        </div>
    </div>
    <div class="avi-bottom stagger stagger-left">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <?php foreach ($avis_clients as $avi) : ?>
                <div class="swiper-slide ">
                    <div class="avi-slider">
                        <i class="fas fa-quote-left avi-slider-quote"></i>
                        <div class="avi-slider-row">
                            <img src="/uploads/image/profil/<?= $avi->photo ?>" class="avi-slider-row-image">
                            <h2 class="avi-slider-row-name"><?= $avi->nom ?></h2>
                        </div>
                        <p class="avi-slider-row-description"><?= nl2br($avi->message) ?></p>
                        <div class="avi-slider-row">
                            <?php if ($avi->avis == 1) { ?>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile-light"></i>
                                <i class="fas fa-star avi-slider-row-etoile-light"></i>
                                <i class="fas fa-star avi-slider-row-etoile-light"></i>
                                <i class="fas fa-star avi-slider-row-etoile-light"></i>
                            <?php }elseif ($avi->avis == 2) { ?>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile-light"></i>
                                <i class="fas fa-star avi-slider-row-etoile-light"></i>
                                <i class="fas fa-star avi-slider-row-etoile-light"></i>
                            <?php }elseif ($avi->avis == 3) { ?>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile-light"></i>
                                <i class="fas fa-star avi-slider-row-etoile-light"></i>
                            <?php }elseif ($avi->avis == 4) { ?>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile-light"></i>
                            <?php }elseif ($avi->avis == 5) { ?>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                                <i class="fas fa-star avi-slider-row-etoile"></i>
                            <?php } ?>
                        </div>
                        
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php else : ?>
    <div class="avi-top">
        <br><br><br><br><br>
        <h1 class="avi-top-titles scroll-anim">Y a aucun <span class="avi-top-titles-text">Avis</span> clients</h1>
        <br><br><br><br><br><br><br><br><br><br>
    </div>
    <?php endif; ?>
</section>