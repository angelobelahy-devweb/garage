<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Ajouter un service</h2>
            <a href="/?url=admin/services" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <!-- Formulaire -->
            <?php if ($count_service == 3) : ?>
            <h1 class="home-titles"><span class="home-titles-text">Rupture d'ajout de service</span></h1>
        <?php else : ?>
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full-1'])) { ?>
                <span class="equipes-form-error"><?= $error['full-1'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create-1'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create-1'] ?></span>
            <?php } ?>
            <!-- Utilisateur 1-->
            <div class="admin-dashboard-column-form-row">
                <input type="text" class="admin-dashboard-column-form-row-input" name="nom_type" placeholder="Entrez le nom du service" value="<?= $_POST['nom_type'] ?? '' ?>">
                <button type="submit" name="form-1" class="admin-dashboard-column-form-row-btn">Enregistrer</button>
            </div>
        </form>
        <?php endif; ?>
    </div>
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text"> Ajouter un élément à un type de service</h2>
        </div>
        <!-- Formulaire -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full-2'])) { ?>
                <span class="equipes-form-error"><?= $error['full-2'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create-2'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create-2'] ?></span>
            <?php } ?>
            <!-- Utilisateur 1-->
            <div class="admin-dashboard-column-form-row">
                <select name="service" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Type de services</option>
                    <?php foreach ($service_types as $service_type) { ?>
                    <option value="<?= $service_type->id ?>"><?= $service_type->nom ?></option>
                    <?php } ?>
                </select>
                <input type="text" class="admin-dashboard-column-form-row-input" placeholder="Nom de l'élément" name="nom_item" value="<?= $_POST['nom_item'] ?? '' ?>">
            </div>
            
            <textarea name="description" id="" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Description"><?= $_POST['description'] ?? '' ?></textarea>
            <div class="admin-dashboard-column-form-row">
                <input type="number" name="price" value="<?= $_POST['price'] ?? '' ?>" class="admin-dashboard-column-form-row-input" placeholder="Prix en Ariary">
                <button type="submit" name="form-2" class="admin-dashboard-column-form-row-btn">Enregistrer</button>
            </div>
            <!-- <div class="admin-dashboard-column-form-row">
                <input type="text" class="admin-dashboard-column-form-row-input" placeholder="Entrez le contact du chef" value="">
                <input type="number" class="admin-dashboard-column-form-row-input" placeholder="Entrez le nombre d'employée" id="add_employee" min="0" value="">
            </div>
            <div class="admin-dashboard-column-form-row" id="affichage">

            </div> -->
            <!-- <div class="admin-dashboard-column-form-row">
                <input type="text" class="admin-dashboard-column-form-row-input" placeholder="Entrez le nom d'un employée" value="">
            </div> -->
            
        </form>
    </div>
</div>
