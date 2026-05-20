<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour ajouté des garages</h2>
            <a href="/?url=admin/garages" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <!-- Formulaire -->
        <form  method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create'] ?></span>
            <?php } ?>
            <!-- Utilisateur 1-->
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Nom :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" name="nom" placeholder="Entrez le nom du garage" value="<?= isset($nom_garage->nom) ? $nom_garage->nom : $_POST['nom'] ?? '' ?>">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Localisation :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" name="location" placeholder="Entrez la localisation du garage" value="<?= $_POST['location'] ?? '' ?>">
                </span>
            </div>
            
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Phone :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" name="phone" placeholder="Entrez le contact du garage" value="<?= $_POST['phone'] ?? '' ?>">
                </span>
                <select name="chef" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Choisir un chef</option>
                    <?php foreach ($chefs_nom as $chef_nom) { ?>
                    <option value="<?= $chef_nom->id ?>"><?= $chef_nom->firstname . ' ' . $chef_nom->lastname ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Latitude :</i>
                    <input type="text" readonly class="admin-dashboard-column-form-row-input" name="latitude" placeholder="Entrez la latitude du garage" value="<?= $_POST['latitude'] ?? '' ?>">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Longitude :</i>
                    <input type="text" readonly class="admin-dashboard-column-form-row-input" name="longitude" placeholder="Entrez la longitude du garage" value="<?= $_POST['longitude'] ?? '' ?>">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <p>Type de services :</p>
                <select name="services[]" class="admin-dashboard-column-form-row-select" multiple>
                    <?php foreach ($service_types as $service_type) { ?>
                    <option value="<?= $service_type->id ?>"><?= $service_type->nom ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="admin-dashboard-column-form-row">
                <label for="image">Choisir une photo du garage :</label>
            </div>
            <div class="admin-dashboard-column-form-row">
                <label for="photo" class="pageServices-top-form-btn" style="width: max-content; cursor: pointer;">
                    <input type="file" onchange="changeImage(event);" class="admin-dashboard-column-form-row-input" id="photo" name="image" hidden>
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
                <!-- MAP -->
                <div id="map" style="background: black; height: 300px; width: 100%;">
                </div>
            </div>
            <div class="admin-dashboard-column-form-row">
                <button type="submit" class="admin-dashboard-column-form-row-btn">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
