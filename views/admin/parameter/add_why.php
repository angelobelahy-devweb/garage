<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour ajouté des textes pour les utilisateurs :</h2>
            <a href="/?url=admin/parameter" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <!-- Modification info -->
        <form  method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create'] ?></span>
            <?php } ?>
            <p class="admin-dashboard-column-between-text" style="text-align: start; width: 100%;">Choisir un icon :</p>
            <span style="display: flex; justify-content: flex-start; flex-wrap: wrap; width: 100%; gap: 5px;">
                <label for="icon1" class="admin-dashboard-column-form-row-btn" style="width: max-content; cursor: pointer;">
                    <input type="radio" name="icon" value="fas fa-check-circle" id="icon1"> 
                    <i class="fas fa-check-circle"></i>
                </label>
                <label for="icon2" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-handshake" id="icon2"> 
                    <i class="fas fa-handshake"></i>
                </label>
                <label for="icon3" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-stopwatch" id="icon3"> 
                    <i class="fas fa-stopwatch"></i>
                </label>
                <label for="icon4" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-money-bill-wave" id="icon4"> 
                    <i class="fas fa-money-bill-wave"></i>
                </label>
                
            </span>
            <div class="admin-dashboard-column-form-row">
                <input type="text" class="admin-dashboard-column-form-row-input" value="<?= isset($_SESSION['create']) ? '' : $_POST['titre'] ?? '' ?>" placeholder="Entrez un titre" name="titre">
            </div>
            <div class="admin-dashboard-column-form-row">
                <textarea name="description" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Entrez la description"><?= isset($_SESSION['create']) ? '' : $_POST['description'] ?? '' ?></textarea>
            </div>
            <p class="admin-dashboard-column-between-text" style="text-align: start; width: 100%;">Choisir une image :</p>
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
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_why">Enregistrez l'astuce</button>
            </div>
        </form>
        
    </div>
</div>
