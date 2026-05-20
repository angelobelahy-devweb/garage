
<main class="main-connexion">
    <!-- REGISTER -->
    <section class="main-connexion-bloc">
        <h1 class="main-connexion-bloc-title">Inscription</h1><br>
        <?php if (isset($error['full'])): ?>
                <span class="form-invalid"><i class="fas fa-times-circle"></i>&nbsp;&nbsp;<?= $error['full']; ?></span>
        <?php endif; ?>
        <form method="POST" class="main-connexion-bloc-form">
            <br>
            <div class="page-register-flex">
                <span class="adminContent">
                    <i class="adminContent-label">Nom :</i>
                    <input type="text" name="nom" id="nom" placeholder="Nom" class="main-connexion-bloc-form-input" value="<?= $_POST['nom'] ?? '' ?>">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Prénom :</i>
                    <input type="text" name="prenom" id="prenom" placeholder="Prénom" class="main-connexion-bloc-form-input" value="<?= $_POST['prenom'] ?? '' ?>">
                </span>
            </div>
            
            <div class="page-register-flex">
                <span class="adminContent">
                    <i class="adminContent-label">Email :</i>
                    <input type="email" name="email" id="email" placeholder="E-mail" class="main-connexion-bloc-form-input" value="<?= $_POST['email'] ?? '' ?>">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Phone :</i>
                    <input type="tel" name="phone" id="phone" placeholder="Téléphone" class="main-connexion-bloc-form-input" value="<?= $_POST['phone'] ?? '' ?>">
                </span>
            </div>
            <span class="adminContent">
                <i class="adminContent-label">Mot de passe :</i>
                <input type="password" name="password" id="password" placeholder="Mot de passe" class="main-connexion-bloc-form-input">
            </span>
            <span class="adminContent">
                <i class="adminContent-label">Confirmation du mot de passe :</i>
                <input type="password" name="conf_password" id="conf_password" placeholder="Comfirmation mot de passe"
                class="main-connexion-bloc-form-input">
            </span>
            <div class="btn-fixed">
                <img class="btn-fixed-img" src="/assets/img/btn-car.png" alt="car">
                <button type="submit" class="main-connexion-bloc-form-btn">S'inscrire</button>
            </div>
            <span class="main-connexion-bloc-form-hr"></span>
            <p class="main-connexion-bloc-form-description">Déjà membre? <a href="/?url=login"
                    class="main-connexion-bloc-form-description-color">Veuillez vous conneter</a></p>
        </form>
    </section>
            
</main>


