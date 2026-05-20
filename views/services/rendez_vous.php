<div class="rdv">
    <div class="rdv-column">
    <div class="rdv-column-content">
        <!-- Retour au profil -->
        <a href="/?url=profil" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        <br>
        <?php if (empty($all_rdv)) { ?>
            <h1 class="home-titles scroll-left">
                <span class="home-titles-text scroll-right">Vous n'avez</span> aucun rendez-vous
            </h1>

            <!-- <p class="pageServices-top-para">Vous avez aucun rendez-vous</p> -->
        <?php } else { ?>
        <h2 class="propos-bloc-equipe">Listes de vos rendez-vous :</h2><br>
        <?php if (isset($_SESSION['delete-rdv'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['delete-rdv'] ?></span>
        <?php } ?>
        <table class="rdv-column-content-table">
            <tr class="rdv-column-content-table-tr">
                <th class="rdv-column-content-table-tr-th">ID</th>
                <th class="rdv-column-content-table-tr-th">Localisation</th>
                <th class="rdv-column-content-table-tr-th">Service</th>
                <th class="rdv-column-content-table-tr-th">Statut</th>
                <th class="rdv-column-content-table-tr-th">Date</th>
                <th class="rdv-column-content-table-tr-th">Heure</th>
                <th class="rdv-column-content-table-tr-th">Action</th>
            </tr>
            <?php $num = 1; // compteur initial basé sur l'offset de la pagination ?>
            <?php foreach ($all_rdv as $rdv) : ?>

            
            <tr class="rdv-column-table-tr">
                <td class="rdv-column-content-table-tr-td"><?= $num++ ?></td>
                <td class="rdv-column-content-table-tr-td">
                    <span class="admin-dashboard-column-grids-bloc-email">
                        <i class="fas fa-map-marker-alt"></i> <b><?= $rdv->location ?></b>
                    </span>
                </td>
                <td class="rdv-column-content-table-tr-td">
                    <span class="admin-dashboard-column-grids-bloc-email">
                        <i class="fas fa-wrench"></i> <?= $rdv->service ?>
                    </span>
                </td>
                <td class="rdv-column-content-table-tr-td">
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
                <td class="rdv-column-content-table-tr-td">
                    <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-calendar"></i> le 
                    <?= str_replace(
                            array_keys($mois),
                            array_values($mois), $date
                            ) ?>
                    </span>
                </td>
                <td class="rdv-column-content-table-tr-td">
                    <?php 
                        $heure = date_create($rdv->times); 
                    ?>
                    <span class="admin-dashboard-column-grids-bloc-role">à 
                        <?= date_format($heure, 'H') . ' h ' . 
                            date_format($heure, 'i') 
                        ?>
                    </span>
                </td>
                <td class="admin-dashboard-column-content-table-tr-td">
                    <a href="/?url=voir-rdv&id=<?= $rdv->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>

            
            <?php endforeach; ?>

        </table>
        <!-- Pagination -->
        <br><br>
        <div class="rdv-column-grid-bloc-row">
            <a href="/?url=vos-rendez-vous&page=<?= $page - 1 ?>" class="rdv-column-grid-bloc-row-eye <?= ($page <= 1) ? 'disabled-btn' : '' ?>">
                <i class="fas fa-arrow-left"></i>
                Prev
            </a>
            <strong class="rdv-column-grid-bloc-row-page">Page <?= $page ?> / <?= $totalPages ?></strong>
            <a href="/?url=vos-rendez-vous&page=<?= $page + 1 ?>" class="rdv-column-grid-bloc-row-eye <?= ($page >= $totalPages) ? 'disabled-btn' : '' ?>">
                Next
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <?php } ?>
    </div>
    </div>
</div>

