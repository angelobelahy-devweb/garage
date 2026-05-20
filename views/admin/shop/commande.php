<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <a href="/?url=admin/shop" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Liste de tout les commandes à <?= $commande_garage_id->location ?></p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <?php if (isset($_SESSION['delete-commande'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['delete-commande'] ?></span>
        <?php } ?>
        <!-- Utilisateurs -->
        <div  class="admin-dashboard-column-content">
            <?php if ($no_commande) { ?>
            <p class="admin-dashboard-column-content-no-commande">Aucune commande pour ce garage.</p>
            <?php } else { ?>
            <table class="admin-dashboard-column-content-table">
                <tr class="admin-dashboard-column-content-table-tr">
                    <th class="admin-dashboard-column-content-table-tr-th">ID</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Nom</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Produit</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Statut produit</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Quantité</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Statut</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Action</th>
                </tr>
                <?php $num = $offset + 1; // compteur initial basé sur l'offset de la pagination ?>
                <?php foreach ($commande_all as $commande) { ?>
                <tr class="admin-dashboard-column-table-tr">
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $num++ ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $commande->nom_client ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $commande->produit_nom ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <?php if ($commande->quantite_produit > 0) { ?>
                        <span class="admin-dashboard-column-grids-bloc-statut-actif">
                            <i class="fas fa-check"></i> En stock
                        </span>
                        <?php } else { ?>
                        <span class="admin-dashboard-column-grid-bloc-statut-rupture">
                            <i class="fas fa-times"></i> En rupture
                        </span>
                        <?php } ?>
                    </td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $commande->quantite ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <?php if ($commande->statut == 'confirmer') { ?>
                        <span class="admin-dashboard-column-grid-bloc-statut-actif">
                            <i class="fas fa-check-circle"></i> <?= $commande->statut ?>
                        </span>
                        <?php } elseif ($commande->statut == 'en attente') { ?>
                            <span class="admin-dashboard-column-grids-bloc-statut-inactif">
                                <i class="fas fa-clock"></i> <?= $commande->statut ?>
                            </span>
                        <?php } else { ?>
                            <span class="admin-dashboard-column-grids-bloc-statut-rupture">
                                <i class="fas fa-times"></i> <?= $commande->statut ?>
                            </span>
                        <?php } ?>
                    </td>
                    
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <form method="POST" action="/?url=admin/delete-commande" class="admin-dashboard-column-grid-bloc-row">
                            <a href="/?url=admin/voir-commande&id=<?= $commande->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                <i class="fas fa-eye"></i>
                            </a>
                            <input type="hidden" name="id" value="<?= (int)$commande->id ?>">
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
                <a href="/?url=admin/commande&garage=<?= $commande_garage_id->garage_id ?>&page=<?= $page - 1 ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page <= 1) ? 'disabled-btn' : '' ?>">
                    <i class="fas fa-arrow-left"></i>
                    Prev
                </a>
                <strong>Page <?= $page ?> / <?= $totalPages ?></strong>
                <a href="/?url=admin/commande&garage=<?= $commande_garage_id->garage_id ?>&page=<?= $page + 1 ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page >= $totalPages) ? 'disabled-btn' : '' ?>">
                    Next
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <?php } ?>
        </div>
    </div>
</div>
