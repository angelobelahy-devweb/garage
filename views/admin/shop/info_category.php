<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour créer des produits</h2>
            <a href="/?url=admin/shop" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        </div>
        <!-- Formulaire -->
        <form  method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($error['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $error['create'] ?></span>
            <?php } ?>
            <?php if (isset($error['image'])) { ?>
                <span class="equipes-form-error"><?= $error['image'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Titre :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $_POST['titre'] ?? '' ?>" placeholder="Entrez un titre" name="titre">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Prix en Ariary:</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $_POST['prix'] ?? '' ?>" placeholder="Entrez un prix en Ariary" name="prix">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Caractéristique :</i>
                    <textarea name="cara" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Entrez la caractéristique"><?= $_POST['cara'] ?? '' ?></textarea>
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Compatibilité :</i>
                    <textarea name="comp" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Entrez la compatibilité"><?= $_POST['comp'] ?? '' ?></textarea>
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <select name="etat" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Selectionnez l'état</option>
                    <option value="occasion" <?= (isset($_POST['etat']) && $_POST['etat'] == 'occasion') ? 'selected' : '' ?>>Occasion</option>
                    <option value="neuf" <?= (isset($_POST['etat']) && $_POST['etat'] == 'neuf') ? 'selected' : '' ?>>Neuf</option>
                </select>
                <span class="adminContent">
                    <i class="adminContent-label">Utilisation :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $_POST['utilisation'] ?? '' ?>" placeholder="Entrez l'utilisation" name="utilisation">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <select name="category" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Selectionnez un catégorie</option>
                    <?php foreach ($categories as $category) { ?>
                    <option value="<?= $category->id ?>" <?= (isset($_POST['category']) && $_POST['category'] == $category->id) ? 'selected' : '' ?>><?= $category->nom ?></option>
                    <?php } ?>
                </select>
                <select name="garage" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Selectionnez un garage</option>
                    <?php foreach ($garages as $garage) { ?>
                    <option value="<?= $garage->id ?>" <?= (isset($_POST['garage']) && $_POST['garage'] == $garage->id) ? 'selected' : '' ?>><?= $garage->location ?></option>
                    <?php } ?>
                </select>
            </div>
            
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Description :</i>
                    <textarea name="description" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Entrez la description"><?= $_POST['description'] ?? '' ?></textarea>
                </span>
            </div>

            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Quantité :</i>
                    <input type="number" class="admin-dashboard-column-form-row-input" value="<?= $_POST['qtt'] ?? '' ?>" placeholder="Entrez la quantité du produit" name="qtt" min="1">
                </span>
            </div>
            <!-- Image -->
                <div class="admin-dashboard-column-form-row">
                <label for="photo">Choisir une photo :</label>
            </div>
            <div class="admin-dashboard-column-form-row">
                <label for="photo" class="pageServices-top-form-btn" style="width: max-content; cursor: pointer;">
                    <input type="file" onchange="changeImage(event);" class="admin-dashboard-column-form-row-input" id="photo" name="picture" hidden>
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
            <button type="submit" class="admin-dashboard-column-form-row-btn">Ajouter</button>
        </form>
    </div>
</div>
