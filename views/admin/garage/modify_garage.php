<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour modifier un garage</h2>
            <a href="/?url=admin/garages" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        </div>
        <!-- Modification info -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full-nom'])) { ?>
                <span class="equipes-form-error"><?= $error['full-nom'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create-nom'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create-nom'] ?></span>
            <?php } ?>
            
            <!-- Utilisateur 1-->
            <div class="admin-dashboard-column-form-row">
                <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $user_one->nom_garage ?? '' ?>" placeholder="Nom du garage" name="nom">
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_nom">Modifier le nom</button>
            </div>
        </form>
        <!-- Modification info -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create'] ?></span>
            <?php } ?>
            <!-- Utilisateur 1-->
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Localisation :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $user_one->location ?? '' ?>" placeholder="Localisation du garage" name="location">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Phone :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $user_one->phone_garage ?? '' ?>" placeholder="Entrez un numéro de téléphone" name="phone">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Latitude :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $user_one->latitude ?? '' ?>" placeholder="Entrez la latitude du garage" name="latitude">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Longitude :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $user_one->longitude ?? '' ?>" placeholder="Entrez la longitude du garage" name="longitude">
                </span>
            </div>
            <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_info">Modifier l'info</button>
        </form>
        <!-- Modification chef -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['chef'])) { ?>
                <span class="equipes-form-error"><?= $error['chef'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create_chef'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create_chef'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <select name="chef" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Choisir un chef</option>
                    <?php foreach($chefs as $chef) { ?>
                    <option value="<?= $chef->id ?>" 
                        <?= isset($user_one) && 
                            $user_one->chef_firstname == $chef->firstname &&
                            $user_one->chef_lastname == $chef->lastname 
                            ? 'selected' : '' 
                        ?> 
                    >
                            <?= $chef->firstname . ' ' . $chef->lastname ?></option>
                    <?php } ?>
                </select>
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_chef">Modifier le chef</button>
            </div>
        </form>
        <!-- Modification service -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full_service'])) { ?>
                <span class="equipes-form-error"><?= $error['full_service'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create_service'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create_service'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <p>Type de services :</p>
                <select name="services[]" class="admin-dashboard-column-form-row-select" multiple>
                    <?php foreach ($service_types as $service_type) { ?>
                    <option value="<?= $service_type->id ?>"><?= $service_type->nom ?></option>
                    <?php } ?>
                </select>
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_service">Modifier le service</button>
            </div>
        </form>
        <!-- Modification profil -->
        <form  method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['full-profil'])) { ?>
                <span class="equipes-form-error"><?= $error['full-profil'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create_profil'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create_profil'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <label for="photo">Choisir une photo de profil :</label>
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
                        src="/uploads/image/garage/<?= $user_one->image ?>" 
                        alt="Photo actuelle"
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
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_profil">Modifier profil</button>
            </div>
        </form>
    </div>
</div>
