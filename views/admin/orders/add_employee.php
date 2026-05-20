<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour ajouté des employées</h2>
            <a href="/?url=admin/employee" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <!-- Formulaire -->
        <form method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($error['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $error['create'] ?></span>
            <?php } ?>
            <?php if (isset($error['image'])) { ?>
                <span class="equipes-form-succes"><?= $error['image'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($error['email'])) { ?>
                <span class="equipes-form-error"><?= $error['email'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($error['phone'])) { ?>
                <span class="equipes-form-error"><?= $error['phone'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($error['service'])) { ?>
                <span class="equipes-form-error"><?= $error['service'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Nom :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= isset($error['create']) ? '' : ($_POST['nom'] ?? '') ?>" placeholder="Entrez un nom" name="nom">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Prénom :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= isset($error['create']) ? '' : ($_POST['prenom'] ?? '') ?>" placeholder="Entrez un prenom" name="prenom">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Email :</i>
                    <input type="email" class="admin-dashboard-column-form-row-input" value="<?= isset($error['create']) ? '' : ($_POST['email'] ?? '') ?>" placeholder="Entrez un email" name="email">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Phone :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= isset($error['create']) ? '' : ($_POST['phone'] ?? '') ?>" placeholder="Entrez un numéro de téléphone" name="phone">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <input type="password" name="password" class="admin-dashboard-column-form-row-input" placeholder="Entrez un mot de passe" value="<?= isset($error['create']) ? '' : ($_POST['password'] ?? '') ?>">
                <select name="chef" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Choisir un chef</option>
                    <?php foreach ($chefs_nom as $chef_nom) { ?>
                    <option value="<?= $chef_nom->id ?>" <?= (isset($_POST['chef']) && $_POST['chef'] == $chef_nom->id) ? 'selected' : '' ?>>
                        <?= $chef_nom->firstname . ' ' . $chef_nom->lastname ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            <div class="admin-dashboard-column-form-row">
                <select name="service" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Choisir un service</option>
                    <?php foreach ($service_types as $service_type) { ?>
                    <option value="<?= $service_type->id ?>" <?= (isset($_POST['service']) && $_POST['service'] == $service_type->id) ? 'selected' : '' ?>>
                        <?= $service_type->nom ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            <div class="admin-dashboard-column-form-row">
                <label for="photo">Choisir une photo de profil :</label>
                <!-- <input type="file" class="admin-dashboard-column-form-row-input" id="photo" name="photo"> -->
            </div>
            <div class="admin-dashboard-column-form-row">
                <label for="photo" class="pageServices-top-form-btn" style="width: max-content; cursor: pointer;">
                    <input type="file" onchange="changeImage(event);" class="admin-dashboard-column-form-row-input" id="photo" name="photo" hidden>
                    <i class="fas fa-camera"></i> Choisir un fichier
                </label>
            </div>
            <div class="admin-dashboard-column-form-row">
                <div class="admin-dashboard-column-grids-bloc-rows-image">
                    <!-- Nouvelle image (cachée au départ) -->
                    <img 
                        src="" 
                        class="admin-dashboard-column-grids-bloc-rows-image-img"
                        id="image"
                        style="display: none;">
                </div>
            </div>
            <div class="admin-dashboard-column-form-row">
                <button type="submit" class="admin-dashboard-column-form-row-btn">Enregistrer</button>
            </div>
        </form>

    </div>
</div>
