<!-- A propos du garage -->
<section class="home" id="about">
    <div class="home-anim scroll-right">
        <img src="/assets/img/car/anim1.gif" class="home-anim-gif" alt="animation-1">
    </div>
    <h1 class="home-titles scroll-left"><span class="home-titles-text scroll-right">À propos</span> de nos garages</h1>
    <br><br>

    <p class="home-para scroll-right">
        Notre entreprise regroupe <strong><?= $garage_count ?></strong> garages situés à <strong><?php foreach ($garages as $garage) { echo $garage->location . ',' . ' '; } ?></strong> <br> 
        Nous proposons une large gamme de services automobiles : vente de pièces détachées, lavage professionnel, réparation mécanique et dépannage à domicile. 
        Chaque garage est équipé des technologies les plus récentes, permettant de réaliser des réparations de qualité dans les meilleurs délais.
    </p>


    <div class="home-bloc">
        <h2 class="home-bloc-equipe scroll-left"><?= $garage->garage ?> :</h2>
        <div class="home-bloc-grid <?= count( $garages) >= 3 ? 'is-space-between' : '' ?>">
            <?php foreach ($garages as $garage) { ?>
            <div class="home-bloc-grid-fond scroll-left">
                <div class="home-bloc-grid-fond-image">
                    <img src="/uploads/image/garage/<?= $garage->image ?>" alt="<?= $garage->garage ?>">
                </div>
                <div class="home-bloc-grid-fond-description">
                    <h2 class="home-bloc-grid-fond-description-titlePro"><i class="fas fa-map-marker-alt"></i> <?= $garage->location ?></h2>
                    <br><br>
                    <a class="home-bloc-grid-fond-description-info" href="/?url=garage&garage=<?= $garage->id ?>"><i class="fas fa-eye"></i> Voir plus</a>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>