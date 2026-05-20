<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour modifier l'info sur le site</h2>
            <a href="/?url=admin/parameter" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <!-- Modification info -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create'] ?></span>
            <?php } ?>
            <?php if (isset($error['image'])) { ?>
                <span class="equipes-form-succes"><?= $error['image'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($error['email'])) { ?>
                <span class="equipes-form-error"><?= $error['email'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <!-- <?php if (isset($error['phone'])) { ?>
                <span class="equipes-form-error"><?= $error['phone'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?> -->
            <!-- Utilisateur 1-->
            
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">localisation :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $service_client->location ?? '' ?>" placeholder="Entrez le nom de la ville (localisation)" name="location">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Lien facebook :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $service_client->facebook ?? '' ?>" placeholder="Entrez un lien facebook" name="facebook">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Lien instagram :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $service_client->instagram ?? '' ?>" placeholder="Entrez un lien instagram" name="instagram">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Lien whatsapp :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $service_client->whatsapp ?? '' ?>" placeholder="Entrez un lien whatsapp" name="whatsapp">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_info">Modifier l'info</button>
            </div>
        </form>
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Ajoutez un mot de passe d'application au contact de l'email</h2>
        </div>
        <!-- Modification info -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['pwd'])) { ?>
                <span class="equipes-form-error"><?= $error['pwd'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create_pwd'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create_pwd'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Mot de passe d'application email :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $pwd_app->pwd ?? '' ?>" placeholder="Entrez le nom de passe de l'application de l'email" name="pwd">
                </span>
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_pwd">Modifier password</button>
            </div>
        </form>
        <!-- Modification profil -->
        <form  method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['full_profil'])) { ?>
                <span class="equipes-form-error"><?= $error['full_profil'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create_profil'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create_profil'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <label for="photo">Choisir un logo :</label>
            </div>
            <div class="admin-dashboard-column-form-row">
                <label for="photo" class="pageServices-top-form-btn" style="width: max-content; cursor: pointer;">
                    <input type="file" onchange="changeImage(event);" class="admin-dashboard-column-form-row-input" id="photo" name="photo" hidden>
                    <i class="fas fa-camera"></i> Choisir un fichier
                </label>
            </div>
            <div class="admin-dashboard-column-form-row">
                <div class="admin-dashboard-column-grids-bloc-rows-image">
                    <!-- Image actuelle (visible au chargement) -->
                    <img 
                        src="/uploads/image/parameter/<?= $service_client->logo ?>" 
                        alt="Logo actuelle"
                        class="admin-dashboard-column-grids-bloc-rows-image-img"
                        id="oldImage"
                    >

                    <!-- Nouvelle image (cachée au départ) -->
                    <img 
                        src="" 
                        class="admin-dashboard-column-grids-bloc-rows-image-img"
                        id="image"
                        style="display: none;">
                </div>
            </div>
            
            <div class="admin-dashboard-column-form-row">
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_logo">Modifier logo</button>
            </div>
        </form>
    </div>
</div>
