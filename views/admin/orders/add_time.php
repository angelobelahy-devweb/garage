<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Ajouter l'heure d'ouverture</h2>
            <a href="/?url=admin/rdv" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <!-- Formulaire -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create'] ?></span>
            <?php } ?>
            <!-- Utilisateur 1-->
            

            <div class="admin-dashboard-column-form-row">
                <select name="garage" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Selectionnez un garage</option>
                    <?php foreach ($garages_nom as $garage) { ?>
                    <option value="<?= $garage->id ?>"
                        <?= isset($_POST['garage']) && $_POST['garage'] == $garage->id ? 'selected' : '' ?>>
                        <?= $garage->location ?>
                    </option>
                    <?php } ?>
                </select>
                <span class="adminContent">
                    <i class="adminContent-label">Heure d'ouverture :</i>
                    <input type="time" name="ouverture" class="admin-dashboard-column-form-row-input" value="<?= $_POST['ouverture'] ?? '' ?>">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Heure de fermeture :</i>
                    <input type="time" name="fermeture" class="admin-dashboard-column-form-row-input" value="<?= $_POST['fermeture'] ?? '' ?>">
                </span>
            </div>
            <span style="display: flex; justify-content: flex-start; flex-wrap: wrap; width: 100%; gap: 5px;">
                <label for="lundi" class="admin-dashboard-column-form-row-btn" style="width: max-content; cursor: pointer;">
                    <input type="checkbox" name="jour[]" value="lundi" id="lundi" <?= isset($verify_garage) ? 'selected' : '' ?>> 
                    Lundi
                </label>
                <label for="mardi" class="admin-dashboard-column-form-row-btn" style="width: max-content; cursor: pointer;">
                    <input type="checkbox" name="jour[]" value="mardi" id="mardi"> 
                    Mardi
                </label>
                <label for="mercredi" class="admin-dashboard-column-form-row-btn" style="width: max-content; cursor: pointer;">
                    <input type="checkbox" name="jour[]" value="mercredi" id="mercredi"> 
                    Mercredi
                </label>
                <label for="jeudi" class="admin-dashboard-column-form-row-btn" style="width: max-content; cursor: pointer;">
                    <input type="checkbox" name="jour[]" value="jeudi" id="jeudi"> 
                    Jeudi
                </label>
                <label for="vendredi" class="admin-dashboard-column-form-row-btn" style="width: max-content; cursor: pointer;">
                    <input type="checkbox" name="jour[]" value="vendredi" id="vendredi"> 
                    Vendredi
                </label>
                <label for="samedi" class="admin-dashboard-column-form-row-btn" style="width: max-content; cursor: pointer;">
                    <input type="checkbox" name="jour[]" value="samedi" id="samedi"> 
                    Samedi
                </label>
                <label for="dimanche" class="admin-dashboard-column-form-row-btn" style="width: max-content; cursor: pointer;">
                    <input type="checkbox" name="jour[]" value="dimanche" id="dimanche"> 
                    Dimanche
                </label>
            </span>
            <div class="admin-dashboard-column-form-row">
                <button type="submit" name="btn-time" class="admin-dashboard-column-form-row-btn">Enregistrer</button>
            </div>
        </form>
    </div>
</div>