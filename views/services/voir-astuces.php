<div class="services" id="service">
    <br><br>
    <?php if (!empty($astuces)) : ?>
    <h1 class="services-titles scroll-anim"><span class="services-titles-text">Astuces en </span>mécanique Automobile</h1>
    <div class="services-bloc">
        <div class="services-bloc-grid">
        <?php foreach ($astuces as $astuce) : ?>
            <div class="services-bloc-grid-fond" data-aos="flip-left" data-aos-duration="3000">
                <i class="services-bloc-grid-fond-icon <?= $astuce->icon ?>"></i>
                <h3 class="services-bloc-grid-fond-title"><?= $astuce->titre ?></h3>
                <p class="services-bloc-grid-fond-para"><?= $astuce->description ?></p>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
    <?php else : ?>
    <h1 class="services-titles scroll-anim"><span class="services-titles-text">Y a aucun astuce </span>mécanique Automobile</h1>
    <?php endif; ?>
</div>