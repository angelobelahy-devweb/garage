<div class="admin-dashboard">
    <!-- Statistique -->
    <div class="admin-dashboard-flex">
        
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-store"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $nbr_category ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total catégorie</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-shopping-basket"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $nbr_produit ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total produit</p>
            </div>
        </div>
                    <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-user-clock"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $commande_attente ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Commande en attente</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $commande_confirme ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Commande confirmer</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon">
                <i class="fas fa-user-times"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $commande_annule ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Commande annuler</p>
            </div>
        </div>
        
    </div>
    <div class="admin-dashboard-column">
        <!----
                GESTIONS DES GARAGES 
        ---->
            <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des ventes</h2>
            <!-- <a href="/?url=admin/add-garage" class="admin-dashboard-column-between-btn">
                <span class="admin-dashboard-column-between-btn-icon">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="admin-dashboard-column-between-btn-text">Ajouter un garage</span>
            </a> -->
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Nos produits à Antananarivo </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <!-- Chefs -->
        <div class="admin-dashboard-column-grid">
            <!-- DEBUT -->
                <div class="admin-dashboard-column-grid-bloc">
                <div class="admin-dashboard-column-grid-bloc-garage">
                        <img src="/assets/img/joindre.jfif" alt="Category" class="admin-dashboard-column-grid-bloc-garage-img">
                </div>
                <br><br>
                <h1 class="admin-dashboard-column-grid-bloc-title">Catégorie :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email">Catégories des pieces</p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <a href="/?url=admin/voir-category" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-eye"></i>
                        Voir
                    </a>
                    <a href="/?url=admin/create/category" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-plus-circle"></i>
                        Créer
                    </a>
                </div>
            </div>
            <!-- FIN -->
            <!-- DEBUT -->
                <div class="admin-dashboard-column-grid-bloc">
                <div class="admin-dashboard-column-grid-bloc-garage">
                        <img src="/assets/img/car/shop.png" alt="Produit" class="admin-dashboard-column-grid-bloc-garage-img">
                </div>
                <br><br>
                <h1 class="admin-dashboard-column-grid-bloc-title">Produits :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email">Produits des pieces automobile</p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <a href="/?url=admin/info_category" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-eye"></i>
                        Voir
                    </a>
                    <a href="/?url=admin/create/info_category" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-plus-circle"></i>
                        Créer
                    </a>
                </div>
            </div>
            <!-- FIN -->
            <!-- DEBUT -->
                <div class="admin-dashboard-column-grid-bloc">
                <div class="admin-dashboard-column-grid-bloc-garage">
                        <img src="/assets/img/header-moteur.png" alt="Produit" class="admin-dashboard-column-grid-bloc-garage-img">
                </div>
                <br><br>
                <h1 class="admin-dashboard-column-grid-bloc-title">Voir les commandes :</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                <?php foreach ($garages as $garage) { ?>
                    <a href="/?url=admin/commande&garage=<?= $garage->id ?>" class="admin-dashboard-column-grid-bloc-role" title="<?= $garage->garage ?>">
                        <i class="fas fa-eye"></i>
                        <?= $garage->location ?>
                    </a>
                    <?php } ?>
                </div>

            </div>
            <!-- FIN -->

        </div>

        
    </div>
</div>
