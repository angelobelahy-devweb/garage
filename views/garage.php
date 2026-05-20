    <!-- A propos du garage -->
    <section class="home" id="about">
        <div class="home-anim scroll-right">
            <img src="/assets/img/car/anim1.gif" class="home-anim-gif" alt="animation-1">
        </div>
        <h1 class="home-titles scroll-left"><span class="home-titles-text scroll-right"><?= $g->location?></h1>
        <br><br><br>

        <p class="home-para  scroll-right">Notre entreprise regroupe <strong><?= $garage_count ?></strong> garages situés à <strong><?php foreach ($garages as $garage) { echo $garage->location . ',' . ' '; } ?></strong> et nous proposons une large gamme de services automobiles : vente de pièces détachées, lavage professionnel, réparation mécanique et dépannage à domicile.</p>
        <div class="home-bloc">
            <h2 class="home-bloc-equipe  scroll-left">Choisir un service :</h2>
            <div class="home-bloc-grid <?= count($services) >= 3 ? 'is-space-between' : '' ?>">
                <?php foreach ($services as $service) { ?>
                <div class="home-bloc-grid-fond scroll-left">
                    <div class="home-bloc-grid-fond-image">
                        <img src="/uploads/image/garage/<?= $g->image?>" alt="">
                    </div>
                    <div class="home-bloc-grid-fond-description">
                        <h2 class="home-bloc-grid-fond-description-titlePro"><i class="fas fa-wrench"></i><?= $service->nom ?></h2>
                        <p class="home-bloc-grid-fond-description-text">
                            <i class="fas fa-map-marker-alt"></i> <?= $g->location?>
                        </p><br><br>
                        <a class="home-bloc-grid-fond-description-info" href="/?url=garage/service&garage=<?= $g->id ?>&service=<?= $service->id ?>&chef=<?= $chef->id ?>"><i class="fas fa-eye"></i> Voir</a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

