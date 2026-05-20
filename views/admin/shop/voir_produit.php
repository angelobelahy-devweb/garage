<div class="admin-dashboard">
    <!-- Statistique -->
        <div class="admin-dashboard-flex">
            <?php foreach ($nbr_produit_garage as $produit) { ?>
            <div class="admin-dashboard-flex-between">
                <div class="admin-dashboard-flex-between-icon1">
                    <i class="fas fa-check"></i>
                </div>
                <div class="admin-dashboard-flex-between-column">
                    <h1 class="admin-dashboard-flex-between-column-title"><?= $produit->produit_stock ?></h1>
                    <p class="admin-dashboard-flex-between-column-info">Produit à <?= $produit->location ?></p>
                </div>
            </div>
            <?php } ?>
            <!-- Produit en rupture -->
            <?php foreach ($produit_rupture as $rupture) { ?>
            <div class="admin-dashboard-flex-between">
                <div class="admin-dashboard-flex-between-icon">
                    <i class="fas fa-times"></i>
                </div>
                <div class="admin-dashboard-flex-between-column">
                    <h1 class="admin-dashboard-flex-between-column-title"><?= $rupture->produit_rupture ?></h1>
                    <p class="admin-dashboard-flex-between-column-info">Produit à <?= $rupture->location ?></p>
                </div>
            </div>
            <?php } ?>
            
        </div>
    <div class="admin-dashboard-column">
        <!-- GESTIONS DES UTILISATEURS -->
        <a href="/?url=admin/shop" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Voir tous les détails des produits</p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>

        <?php if (isset($_SESSION['delete-produit'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['delete-produit'] ?></span>
        <?php } ?>
        <!-- Formulaire de filtre -->
        <form method="get" class="admin-dashboard-column-row">
            <input type="hidden" name="url" value="admin/info_category">

            <!-- Filtre par Garage -->
            <select name="garage_id" class="admin-dashboard-column-form-row-select">
                <option value="filtrer" disabled>Filtrer les produits par garages</option>
                <option value="all" <?= isset($_GET['garage_id']) && $_GET['garage_id'] == 'all' ? 'selected' : '' ?>>Produit dans : Tout les garages</option>
                <?php foreach ($garages as $garage) { ?>
                    <option value="<?= $garage->id ?>" <?= isset($_GET['garage_id']) && $_GET['garage_id'] == $garage->id ? 'selected' : '' ?>>Produit à : <?= $garage->location ?></option>
                <?php } ?>
            </select>
            <!-- Filtre par quantite -->
            <select name="quantite_id" class="admin-dashboard-column-form-row-select">
                <option value="filtrer" disabled>Filtrer les quantite</option>
                <option value="all" <?= isset($_GET['quantite_id']) && $_GET['quantite_id'] == 'all' ? 'selected' : '' ?>>Tout statut quantité</option>
                <option value="stock" <?= isset($_GET['quantite_id']) && $_GET['quantite_id'] == 'stock' ? 'selected' : '' ?>>En stock</option>
                <option value="rupture" <?= isset($_GET['quantite_id']) && $_GET['quantite_id'] == 'rupture' ? 'selected' : '' ?>>En rupture</option>
            </select>

            <button class="admin-dashboard-column-form-row-btn">Rechercher</button>
        </form>

        <!-- Affichage des produits -->

        <div  class="admin-dashboard-column-content">
                <?php if (empty($all_produits)) { ?>
                <p class="admin-dashboard-column-row-text">Il n'y a aucun produit dans ce garage</p>
                <?php }else{ ?>

                <table class="admin-dashboard-column-content-table">
                    <tr class="admin-dashboard-column-content-table-tr">
                        <th class="admin-dashboard-column-content-table-tr-th">ID</th>
                        <th class="admin-dashboard-column-content-table-tr-th">Produit</th>
                        <th class="admin-dashboard-column-content-table-tr-th">Statut produit</th>
                        <th class="admin-dashboard-column-content-table-tr-th">Localisation</th>
                        <th class="admin-dashboard-column-content-table-tr-th">Prix</th>
                        <th class="admin-dashboard-column-content-table-tr-th">Action</th>
                    </tr>
                    <?php $num = $offset + 1; // compteur initial basé sur l'offset de la pagination ?>
                    <?php foreach ($all_produits as $produit) { ?>
                    <tr class="admin-dashboard-column-table-tr">
                        <td class="admin-dashboard-column-content-table-tr-td"><?= $num++ ?></td>
                        <td class="admin-dashboard-column-content-table-tr-td"><?= $produit->produit_nom ?></td>
                        <td class="admin-dashboard-column-content-table-tr-td">
                            <?php if ($produit->quantite > 0) { ?>
                            <span class="admin-dashboard-column-grids-bloc-statut-actif">
                                <i class="fas fa-check"></i> En stock
                            </span>
                            <?php } else { ?>
                            <span class="admin-dashboard-column-grid-bloc-statut-rupture">
                                <i class="fas fa-times"></i> En rupture
                            </span>
                            <?php } ?>
                        </td>
                        <td class="admin-dashboard-column-content-table-tr-td"><?= $produit->location ?></td>
                        <td class="admin-dashboard-column-content-table-tr-td"><?= number_format($produit->price, 0, ' ', ' ') ?> Ar</td>
                        
                        <td class="admin-dashboard-column-content-table-tr-td">
                            <form method="POST" action="/?url=admin/delete-produit" class="admin-dashboard-column-grid-bloc-row">
                                <a href="/?url=admin/voir-produit&id=<?= $produit->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/?url=admin/modify-produit&id=<?= $produit->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <input type="hidden" name="id" value="<?= (int)$produit->id ?>">
                                <button type="submit" onclick="return confirm('Vous voulez supprimer cet utilisateur ?')" class="admin-dashboard-column-grid-bloc-row-trash">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>

                </table>

                <!-- Pagination -->
                 <br>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <a href="/?url=admin/info_category&page=<?= $page - 1 ?>&garage_id=<?= $garage_id ?>&quantite_id=<?= $quantite_id ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page <= 1) ? 'disabled-btn' : '' ?>">
                        <i class="fas fa-arrow-left"></i>
                        Prev
                    </a>
                    <strong>Page <?= $page ?> / <?= $totalPages ?></strong>
                    <a href="/?url=admin/info_category&page=<?= $page + 1 ?>&garage_id=<?= $garage_id ?>&quantite_id=<?= $quantite_id ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page >= $totalPages) ? 'disabled-btn' : '' ?>">
                        Next
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <?php } ?>

            </div>
    </div>
</div>
