<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour modifier des produits</h2>
            <a href="/?url=admin/info_category" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        </div>
        <!-- Formulaire -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create-info'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create-info'] ?></span>
            <?php } ?>
            
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Titre :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= isset($error['full']) ? $_POST['titre'] : $produit->nom ?>" placeholder="Entrez un titre" name="titre">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Prix :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= isset($error['full']) ? $_POST['prix'] : $produit->price ?>" placeholder="Entrez un prix en Ariary" name="prix">
                </span>
                
            </div>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Caracteristique :</i>
                    <textarea name="cara" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Entrez la caractéristique"><?= isset($error['full']) ? $_POST['cara'] : $produit->caracteristique ?></textarea>
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Compatibilite :</i>
                    <textarea name="comp" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Entrez la compatibilité"><?= isset($error['full']) ? $_POST['comp'] : $produit->compatibilite ?></textarea>
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <select name="etat" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Selectionnez l'état</option>
                    <option value="occasion" <?= isset($produit) && $produit->etat == 'occasion' ? 'selected' : '' ?>>Occasion</option>
                    <option value="neuf" <?= isset($produit) && $produit->etat == 'neuf' ? 'selected' : '' ?>>Neuf</option>
                </select>
                <select name="category" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Selectionnez un catégorie</option>
                    <?php foreach ($categories as $category) { ?>
                    <option value="<?= $category->id ?>" <?= isset($produit) && $category->id == $produit->category_id ? 'selected' : '' ?>><?= $category->nom ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="admin-dashboard-column-form-row">
                
                <select name="garage" class="admin-dashboard-column-form-row-select">
                    <option value="" selected disabled>Selectionnez un garage</option>
                    <?php foreach ($garages as $garage) { ?>
                    <option value="<?= $garage->id ?>" <?= isset($produit) && $garage->id == $produit->garage_id ? 'selected' : '' ?>><?= $garage->location ?></option>
                    <?php } ?>
                </select>
            </div>
            
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Utilisation :</i>
                    <textarea name="utilisation" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Entrez la utilisation"><?= isset($error['full']) ? $_POST['utilisation'] : $produit->utilisation ?></textarea>
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Description :</i>
                    <textarea name="description" rows="5" class="admin-dashboard-column-form-row-input" placeholder="Entrez la description"><?= isset($error['full']) ? $_POST['description'] : $produit->description ?></textarea>
                </span>
            </div>

            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Quantité :</i>
                    <input type="number" class="admin-dashboard-column-form-row-input" value="<?= isset($error['full']) ? $_POST['qtt'] : $produit->quantite ?>" placeholder="Entrez la quantité du produit" name="qtt" min="1">
                </span>
            </div>
            <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn-info">Modifier info</button>

        </form>
        <!-- Image -->
        <h2 class="admin-dashboard-column-between-text">Formulaire pour modifier d'image du produit</h2>
        <form  method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['image'])) { ?>
                <span class="equipes-form-error"><?= $error['image'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create-image'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create-image'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <label for="photo" class="pageServices-top-form-btn" style="width: max-content; cursor: pointer;">
                    <input type="file" onchange="changeImage(event);" class="admin-dashboard-column-form-row-input" id="photo" name="picture" hidden>
                    <i class="fas fa-camera"></i> Choisir un fichier
                </label>
            </div>
            <div class="admin-dashboard-column-form-row">
                <div class="admin-dashboard-column-grids-bloc-rows-image">
                    <!-- Image actuelle (visible au chargement) -->
                    <img 
                        src="/uploads/image/shop/<?= $produit->picture ?>" 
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
            <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn-image">Modifier image</button>
        </form>
    </div>
</div>
