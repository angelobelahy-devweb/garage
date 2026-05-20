<div class="admin-dashboard">
    <!-- Statistique -->
    <div class="admin-dashboard-flex">
        <?php foreach ($nbr_category_garage as $category) { ?>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon">
                <i class="fas fa-warehouse"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $category->nombre_de_category ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total categorie</p>
            </div>
        </div>
        <?php } ?>
        
    </div>
    <div class="admin-dashboard-column">
        <a href="/?url=admin/shop" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        <!----
                GESTIONS DES CATEGORY 
        ---->
            <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des ventes</h2>
            <a href="/?url=admin/create/category" class="admin-dashboard-column-between-btn">
                <span class="admin-dashboard-column-between-btn-icon">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="admin-dashboard-column-between-btn-text">Ajouter un category</span>
            </a>
        </div>
        <?php if (isset($_SESSION['delete-category'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['delete-category'] ?></span>
        <?php } ?>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Tout nos categorie de produit dans tout les garages </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <!-- Chefs -->
        <div class="admin-dashboard-column-grid">
            <!-- DEBUT -->
                <?php foreach($category_garage as $category) { ?>
                <div class="admin-dashboard-column-grid-bloc">
                <!-- <div class="admin-dashboard-column-grid-bloc-garage">
                        <img src="/uploads/image/garage/<?= $category->image ?>" alt="Category" class="admin-dashboard-column-grid-bloc-garage-img">
                </div>
                <br><br> -->
                <h1 class="admin-dashboard-column-grid-bloc-title">Catégorie :</h1>
                <h1 class="admin-dashboard-column-grid-bloc-titles"><?= $category->nom ?></h1>
                <!-- <h1 class="admin-dashboard-column-grid-bloc-title">Localisation :</h1>
                <p class="admin-dashboard-column-grid-bloc-role"><?= $category->location ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Nom du garage :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $category->nom_garage ?></p> -->
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <form method="POST" action="/?url=admin/delete-category" class="admin-dashboard-column-grid-bloc-row">
                    <a href="/?url=admin/modify-category&category=<?= $category->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-edit"></i>
                        Modifier
                    </a>
                    <input type="hidden" name="id" value="<?= (int)$category->id ?>">
                    <button type="submit" onclick="return confirm('Vous voulez supprimer ce produit ?')" class="admin-dashboard-column-grid-bloc-row-trash">
                        <i class="fas fa-trash-alt"></i>
                        Supprimer
                    </button>
                </form>
            </div>
                <?php } ?>
            <!-- FIN -->
        </div>
    </div>
</div>
