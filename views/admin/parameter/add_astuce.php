<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour ajouté des astuces</h2>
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
            <p class="admin-dashboard-column-between-text" style="text-align: start; width: 100%;">Choisir un icon :</p>
            <span style="display: flex; justify-content: flex-start; flex-wrap: wrap; width: 100%; gap: 5px;">
                <label for="icon1" class="admin-dashboard-column-form-row-btn" style="width: max-content; cursor: pointer;">
                    <input type="radio" name="icon" value="fas fa-oil-can" id="icon1"> 
                    <i class="fas fa-oil-can"></i>
                </label>
                <label for="icon2" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-gauge-high" id="icon2"> 
                    <i class="fas fa-gauge-high"></i>
                </label>
                <label for="icon3" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-ear-listen" id="icon3"> 
                    <i class="fas fa-ear-listen"></i>
                </label>
                <label for="icon4" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-car-burst" id="icon4"> 
                    <i class="fas fa-car-burst"></i>
                </label>
                <label for="icon5" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-car-battery" id="icon5"> 
                    <i class="fas fa-car-battery"></i>
                </label>
                <label for="icon6" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-triangle-exclamation" id="icon6"> 
                    <i class="fas fa-triangle-exclamation"></i>
                </label>
                <label for="icon7" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-filter" id="icon7"> 
                    <i class="fas fa-filter"></i>
                </label>
                <label for="icon8" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-temperature-high" id="icon8"> 
                    <i class="fas fa-temperature-high"></i>
                </label>
                <label for="icon9" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-compact-disc" id="icon9"> 
                    <i class="fas fa-compact-disc"></i>
                </label>
                <label for="icon10" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-tools" id="icon10"> 
                    <i class="fas fa-tools"></i>
                </label>
            </span>
            <div class="admin-dashboard-column-form-row">
                <input type="text" class="admin-dashboard-column-form-row-input" value="<?= isset($_SESSION['create']) ? '' : $_POST['titre'] ?? '' ?>" placeholder="Entrez un titre" name="titre">
            </div>
            <div class="admin-dashboard-column-form-row">
                <textarea name="description" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Entrez la description"><?= isset($_SESSION['create']) ? '' : $_POST['description'] ?? '' ?></textarea>
            </div>
            <div class="admin-dashboard-column-form-row">
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_astuce">Enregistrez l'astuce</button>
            </div>
        </form>
    </div>
</div>