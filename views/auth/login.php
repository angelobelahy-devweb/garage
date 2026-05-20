
<!-- Page de connexion -->
<main class="main-connexion">
    <!-- LOGIN -->
    <section class="main-connexion-bloc" style="width: 500px; max-width: 100%;">
        <h1 class="main-connexion-bloc-title">Connexion</h1><br>
        <?php if (isset($error['full'])): ?>
                <span class="form-invalid"><i class="fas fa-times-circle"></i>&nbsp;&nbsp;<?= $error['full']; ?></span>   
        <?php endif; ?>
        <form method="POST" class="main-connexion-bloc-form">
            <br>
            <span class="adminContent">
                <i class="adminContent-label">Email :</i>
                <input type="email" name="email" id="email" placeholder="E-mail" class="main-connexion-bloc-form-input">
            </span>
            <span class="adminContent">
                <i class="adminContent-label">Mot de passe :</i>
                <div class="main-connexion-bloc-form-position">
                    <input type="password" name="password" id="pwd" placeholder="Mot de passe" class="main-connexion-bloc-form-position-input">
                    <span class="main-connexion-bloc-form-position-eye" id="eye">
                        <i class="fa-solid fa-eye" id="eye-login"></i>
                    </span>
                </div>
            </span>
            <div class="btn-fixed">
                <button type="submit" class="main-connexion-bloc-form-btn">Se connecter</button>
            </div>
            <span class="main-connexion-bloc-form-hr"></span>
            <p class="main-connexion-bloc-form-description">Pas encore membre? <a href="/?url=register"
                    class="main-connexion-bloc-form-description-color">Veuillez vous s'inscrire</a></p>
        </form>
    </section>
            
</main>



 