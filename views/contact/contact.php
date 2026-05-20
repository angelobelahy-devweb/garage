<!-- Contact -->
<div class="contact" id="contact">
    <div class="ligneContact">
        <div class="ligneContact-left scroll-anim">
            <div class="ligneContact-left-image">
                <img src="../assets/img/nous-joindre.png" alt="">
            </div>
        </div>
        <div class="ligneContact-right">
            <img src="../assets/img/car-black.png" alt="" class="ligneContact-right-car">
            <form action="/?url=contact" method="post" class="ligneContact-right-form">
                <h1 class="ligneContact-right-form-title scroll-top">Nous joindre</h1>
                <!-- Afficher le message de succès -->
                <?php if (!empty($successMessage)): ?>
                    <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $successMessage ?></span>
                <?php endif; ?>

                <!-- Afficher le message d'erreur -->
                <?php if (!empty($errorMessage)): ?>
                    <span class="form-invalid"><i class="fas fa-times-circle"></i>&nbsp;&nbsp;<?= $errorMessage ?></span>
                <?php endif; ?>
                <input type="text" name="nom" id="nom" placeholder="Nom et prénom" class="ligneContact-right-form-input scroll-left">
                <input type="email" name="email" id="email" placeholder="E-mail" class="ligneContact-right-form-input scroll-right">
                <textarea name="message" id="message" placeholder="Message" class="ligneContact-right-form-textarea scroll-left"></textarea>
                <br>
                <div class="btn-fixed">
                    <img class="btn-fixed-img" src="/assets/img/btn-car.png" alt="car">
                    <button type="submit" class="main-connexion-bloc-form-btn scroll-right">Envoyez</button>
                </div>
            </form>
        </div>
    </div>
</div>