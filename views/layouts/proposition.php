<?php
    require_once ROOT . '/app/models/user.php';
    $services = userServiceAll();
    $videos = findVideoIntroAll();
    $why = findWhyUsAll();
?>
<!-- Services -->
<div class="services" id="service">
     <!-- <div class="services-bloc-bottom"></div> -->
    <h1 class="services-titles scroll-anim"><span class="services-titles-text">Nos</span> Services</h1>
    <div class="services-bloc">
        <div class="services-bloc-grid">
            <?php foreach ($services as $service) : ?>
            <div class="services-bloc-grid-fond " data-aos="flip-right" data-aos-duration="2000">
                <i class="services-bloc-grid-fond-icon <?= $service->icon ?>"></i>
                <h3 class="services-bloc-grid-fond-title"><?= $service->nom ?></h3>
                <p class="services-bloc-grid-fond-para"><?= nl2br($service->description) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Vidéo -->
<?php if (!empty($videos)) : ?>
<div class="container">
    <div class="why" id="about">
        <div class="why-bloc">
            <h2 class="why-bloc-equipe stagger stagger-left">Tuto :</h2>
            <div class="why-bloc-grid <?= count( $videos) >= 3 ? 'is-space-between' : '' ?>">
                <?php foreach ($videos as $v) : ?>
                <div class="why-bloc-grid-fond scroll-anim">
                    <div class="why-bloc-grid-fond-image">
                        <video style="width: 100%; height: 100%;" autoplay loop muted src="/uploads/video/intro/<?= $v->video ?>"></video>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<!-- WHY US -->
<?php if (!empty($why)) : ?>
<div class="container">
    <div class="why" id="about">
        <div class="why-bloc">
            <h2 class="why-bloc-equipe stagger stagger-left">Pourquoi nous choisir ?</h2>
            <div class="why-bloc-grid <?= count($why) >= 3 ? 'is-space-between' : '' ?>">
                <?php foreach ($why as $w) : ?>
                <div class="why-bloc-grid-fond scroll-anim">
                    <div class="why-bloc-grid-fond-image">
                        <img src="/uploads/image/why/<?= $w->image ?>" alt="<?= $w->titre ?>">
                    </div>
                    <div class="why-bloc-grid-fond-description">
                        <h2 class="why-bloc-grid-fond-description-titlePro"><i class="<?= $w->icon ?>"></i>
                            <?= $w->titre ?></h2>
                        <p class="why-bloc-grid-fond-description-text">
                            <?= $w->description ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>





