<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour modifier un service</h2>
            <a href="/?url=admin/services" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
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
            <span style="display: flex; justify-content: flex-start; width: 100%; gap: 5px;">
                <label for="icon1" class="admin-dashboard-column-form-row-btn" style="width: max-content; cursor: pointer;">
                    <input type="radio" name="icon" value="fas fa-car-crash"
                    <?= isset($service_one->icon) && $service_one->icon == 'fas fa-car-crash' ? 'checked' : ''  ?> id="icon1"> 
                    <i class="fas fa-car-crash"></i>
                </label>
                <label for="icon2" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-wrench" 
                    <?= isset($service_one->icon) && $service_one->icon == 'fas fa-wrench' ? 'checked' : ''  ?> id="icon2"> 
                    <i class="fas fa-wrench"></i>
                </label>
                <label for="icon3" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-shower" 
                    <?= isset($service_one->icon) && $service_one->icon == 'fas fa-shower' ? 'checked' : ''  ?> id="icon3"> 
                    <i class="fas fa-shower"></i>
                </label>
                <label for="icon4" class="admin-dashboard-column-form-row-btn" style="width: max-content;">
                    <input type="radio" name="icon" value="fas fa-laptop-code"
                    <?= isset($service_one->icon) && $service_one->icon == 'fas fa-laptop-code' ? 'checked' : ''  ?> id="icon4"> 
                    <i class="fas fa-laptop-code"></i>
                </label>
            </span>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Nom service type :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $service_one->nom_service ?>" placeholder="Entrez un nom" name="nom">
                </span>
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_service1">Modifier un service</button>
            </div>
        </form>
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour modifier un info service</h2>
        </div>
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full_item'])) { ?>
                <span class="equipes-form-error"><?= $error['full_item'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create_service'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create_service'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Nom service item :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= isset($error['full_item']) ? $_POST['nom1'] : $service_one->nom ?>" placeholder="Entrez un nom" name="nom1">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Prix :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= isset($error['full_item']) ? $_POST['prix'] ?? '' : $service_one->prix  ?>" placeholder="Entrez un prix" name="prix">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Description :</i>
                    <textarea name="description" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Entrez la description"><?= isset($error['full_item']) ? $_POST['description'] : $service_one->description  ?></textarea>
                </span>
            </div>
            <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_item1">Modifier le service</button>
        </form>
    </div>
</div>
