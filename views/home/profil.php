<!-- Page d'accueil -->
<div class="paramettre">
    <!-- <br><br><br><br> -->
    <div class="paramettre-bloc">
        <!-- Changez l'image -->
        <form method="POST" enctype="multipart/form-data" class="paramettre-bloc-right">
            <?php if (isset($error['full-profil'])) { ?>
                <span class="equipes-form-error"><?= $error['full-profil'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create-profil'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create-profil'] ?></span>
            <?php } ?>
            <div class="paramettre-bloc-right-image scroll-anim">
                <!-- <i class="fas fa-user"></i> -->
                <img src="/uploads/image/profil/<?= $user_one->photo ?>" class="paramettre-bloc-right-image-img" alt="Profil" id="oldImage">
                <img src="" class="paramettre-bloc-right-image-img" style="display: none;" id="image" >
            </div>
            <h2 class="paramettre-bloc-right-name"><?= $user_one->firstname . ' ' . $user_one->lastname ?></h2>
            <label for="profil" class="paramettre-bloc-right-btn-border stagger stagger-left"><i class="fas fa-edit"></i> Changez l'image</label>
            <input type="file" onchange="changeImage(event);" name="photo-user" id="profil" hidden>
            <button type="submit" class="paramettre-bloc-right-btn stagger stagger-right" name="btn-profil">Sauvegardez</button>
        </form>
        <section class="paramettre-bloc-left">
            <br><br>
            <h2 class="propos-bloc-equipe scroll-anim">Changez l'Information</h2><br>
            <!-- Changez les nom, prenom, email, telephone -->
            <form method="POST" class="paramettre-bloc-left-form">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create-info'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create-info'] ?></span>
            <?php } ?>
                <div class="paramettre-bloc-left-form-flex">
                    <span class="adminContent">
                        <i class="adminContent-label stagger stagger-left">Nom :</i>
                        <input type="text" name="nom" id="nom" placeholder="Entrez votre nom"
                        class="paramettre-bloc-left-form-flex-input stagger stagger-left" value="<?= $user_one->firstname ?>">
                    </span>
                    <span class="adminContent">
                        <i class="adminContent-label stagger stagger-right">Prénom :</i>
                        <input type="text" name="prenom" id="prenom" placeholder="Entrez votre prénom"
                        class="paramettre-bloc-left-form-flex-input stagger stagger-right" value="<?= $user_one->lastname ?>">
                    </span>
                </div>
                <div class="paramettre-bloc-left-form-flex">
                    <span class="adminContent">
                        <i class="adminContent-label stagger stagger-left">Email :</i>
                        <input type="email" name="email" id="email" placeholder="Entrez votre E-mail"
                        class="paramettre-bloc-left-form-flex-input stagger stagger-left" value="<?= $user_one->email ?>">
                    </span>
                    <span class="adminContent">
                        <i class="adminContent-label stagger stagger-right">Phone :</i>
                        <input type="tel" name="phone" id="phone" placeholder="Entrez votre numéro téléphone"
                        class="paramettre-bloc-left-form-flex-input stagger stagger-right" value="<?= $user_one->phone ?>">
                    </span>
                </div>
                <button type="submit" class="paramettre-bloc-right-btn stagger stagger-right" name="btn-info">Sauvegardez</button><br>
            </form>
            <!-- Changez les mot de passe -->
            <form method="POST" class="paramettre-bloc-left-form">
                <?php if (isset($error['full_password'])) { ?>
                    <span class="equipes-form-error"><?= $error['full_password'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
                <?php } ?>
                <?php if (isset($_SESSION['create-password'])) { ?>
                    <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create-password'] ?></span>
                <?php } ?>
                <input type="password" name="password"  placeholder="Ancien mot de passe"
                    class="paramettre-bloc-left-form-flex-input stagger stagger-left" value="<?= $_POST['password'] ?? '' ?>">
                <input type="password" name="password_new"  placeholder="Nouveau mot de passe" class="paramettre-bloc-left-form-flex-input stagger stagger-right">
                <input type="password" name="password_confirm"  placeholder="Confirmation du nouveau mot de passe" class="paramettre-bloc-left-form-flex-input stagger stagger-left">
                <button type="submit" class="paramettre-bloc-right-btn stagger stagger-right" name="btn-password">Sauvegardez</button>
            </form>
        </section>
    </div>
</div>
<!-- Listes -->
<div class="liste">
<div class="liste-bloc">
    <h2 class="liste-bloc-equipe scroll-left"><i class="fas fa-clipboard"></i> Vos listes :</h2>
    <div class="liste-bloc-grid">
        <div class="liste-bloc-grid-fond scroll-anim">
            <div class="liste-bloc-grid-fond-image">
                <img src="/assets/img/rdv.JPG" alt="rendez-vous">
            </div>
            <div class="liste-bloc-grid-fond-description">
                <h2 class="liste-bloc-grid-fond-description-titlePro"><i class="fas fa-car"></i>Rendez-vous</h2>
                <p class="liste-bloc-grid-fond-description-text">
                    <i class="fas fa-list-alt"></i> Listes de vos rendez-vous
                </p><br><br>
                <a class="liste-bloc-grid-fond-description-info" href="/?url=vos-rendez-vous"><i class="fas fa-eye"></i> Voir</a>
            </div>
        </div>
        <div class="liste-bloc-grid-fond scroll-left">
            <div class="liste-bloc-grid-fond-image">
                <img src="/assets/img/commande.JPG" alt="commande">
            </div>
            <div class="liste-bloc-grid-fond-description">
                <h2 class="liste-bloc-grid-fond-description-titlePro"><i class="fas fa-shopping-cart"></i>Commande</h2>
                <p class="liste-bloc-grid-fond-description-text">
                    <i class="fas fa-list-alt"></i> Listes de vos commande de pièce
                </p><br><br>
                <a class="liste-bloc-grid-fond-description-info" href="/?url=commandes"><i class="fas fa-eye"></i> Voir</a>
            </div>
        </div>
    </div>
</div>
</div>