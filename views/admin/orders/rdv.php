<div class="admin-dashboard">
    <!-- Statistique -->
    <div class="admin-dashboard-flex">
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-clock"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $rdv_attente ?></h1>
                <p class="admin-dashboard-flex-between-column-info">RDV en attente</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-check"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $rdv_confirme ?></h1>
                <p class="admin-dashboard-flex-between-column-info">RDV confirmer</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon">
                <i class="fas fa-times"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $rdv_annule ?></h1>
                <p class="admin-dashboard-flex-between-column-info">RDV annuler</p>
            </div>
        </div>
        
    </div>
    <div class="admin-dashboard-column">
        
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des RDV</h2>
            <a href="/?url=admin/add-time" class="admin-dashboard-column-between-btn">
                <span class="admin-dashboard-column-between-btn-icon">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="admin-dashboard-column-between-btn-text">Ajouter l'heure d'ouverture</span>
            </a>
        </div>
        <?php if (isset($_SESSION['delete-rdv'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['delete-rdv'] ?></span>
        <?php } ?>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Tout les rendez-vous </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <!-- Utilisateurs -->
        <div  class="admin-dashboard-column-content">
            <table class="admin-dashboard-column-content-table">
                <tr class="admin-dashboard-column-content-table-tr">
                    <th class="admin-dashboard-column-content-table-tr-th">ID</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Nom</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Localisation</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Service</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Statut</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Date</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Action</th>
                </tr>
                <?php $num = $offset + 1; // compteur initial basé sur l'offset de la pagination ?>
                <?php foreach ($all_rdv as $rdv) { ?>
                <tr class="admin-dashboard-column-table-tr">
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $num++ ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $rdv->firstname ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-map-marker-alt"></i> <?= $rdv->location ?></span>
                    </td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $rdv->service ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <?php if ($rdv->statut == 'confirmer') { ?>
                        <span class="admin-dashboard-column-grid-bloc-statut-actif">
                            <i class="fas fa-check-circle"></i> <?= $rdv->statut ?>
                        </span>
                        <?php } elseif ($rdv->statut == 'en attente') { ?>
                            <span class="admin-dashboard-column-grids-bloc-statut-inactif">
                                <i class="fas fa-clock"></i> <?= $rdv->statut ?>
                            </span>
                        <?php } else { ?>
                            <span class="admin-dashboard-column-grids-bloc-statut-rupture">
                                <i class="fas fa-times"></i> <?= $rdv->statut ?>
                            </span>
                        <?php } ?>
                    </td>
                    <?php 
                        $mois = formatMois();
                        $date = date('d F Y', strtotime($rdv->dates));
                    ?>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <span class="admin-dashboard-column-grids-bloc-role">
                            <i class="fas fa-calendar"></i> <?= str_replace(
                        array_keys($mois),
                        array_values($mois), $date
                        ) ?></span>
                    </td>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <form method="POST" action="/?url=admin/delete-rdv" class="admin-dashboard-column-grid-bloc-row">
                            <a href="/?url=admin/voir-rdv&rdv=<?= $rdv->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                <i class="fas fa-eye"></i>
                            </a>
                            <input type="hidden" name="id" value="<?= (int)$rdv->id ?>">
                            <button type="submit" name="supprime_rdv" onclick="return confirm('Vous voulez supprimer ce rendez-vous ?')" class="admin-dashboard-column-grid-bloc-row-trash">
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
                <a href="/?url=admin/rdv&page=<?= $page - 1 ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page <= 1) ? 'disabled-btn' : '' ?>">
                    <i class="fas fa-arrow-left"></i>
                    Prev
                </a>
                <strong>Page <?= $page ?> / <?= $totalPages ?></strong>
                <a href="/?url=admin/rdv&page=<?= $page + 1 ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page >= $totalPages) ? 'disabled-btn' : '' ?>">
                    Next
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
