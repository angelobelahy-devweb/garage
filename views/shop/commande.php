

    <!-- Page d'accueil -->
    <div class="commande">
        <div class="commande-column">
        
        <div class="commande-column-content">
            <!-- Retour au profil -->
            <a href="/?url=profil" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
            <br>
            <?php if (empty($all_commande)) { ?>
                <h1 class="home-titles scroll-left">
                    <span class="home-titles-text scroll-right">Vous n'avez</span> aucun commande
                </h1>

                <!-- <p class="pageServices-top-para">Vous avez aucun rendez-vous</p> -->
            <?php } else { ?>
            <h2 class="propos-bloc-equipe">Listes de vos commande :</h2><br>
            <table class="commande-column-content-table">
                <tr class="commande-column-content-table-tr">
                    <th class="commande-column-content-table-tr-th">Photo</th>
                    <th class="commande-column-content-table-tr-th">Nom produit</th>
                    <th class="commande-column-content-table-tr-th">Montant</th>
                    <th class="commande-column-content-table-tr-th">Statut</th>
                    <th class="commande-column-content-table-tr-th">Date</th>
                    <th class="commande-column-content-table-tr-th">Action</th>
                </tr>
                <?php foreach ($all_commande as $commande) : ?>

                
                <tr class="commande-column-table-tr">
                    <td class="commande-column-content-table-tr-td">
                        <img src="/uploads/image/shop/<?= $commande->picture ?>" alt="" class="admin-dashboard-column-grids-bloc-rows-image-img" style="width: 50px; height: 50px;">
                    </td>
                    <td class="commande-column-content-table-tr-td"><?= $commande->nom_produit ?></td>
                    <td class="commande-column-content-table-tr-td">
                        <span class="admin-dashboard-column-grids-bloc-email icon-dark">
                            <i class="fas fa-money-bill-wave"></i> <?= number_format($commande->montant, 0, ' ', ' ') ?> Ar
                        </span>
                    </td>
                    <td class="commande-column-content-table-tr-td">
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
                    <?php 
                        $mois = formatMois();
                        $date = date('d F Y', strtotime($commande->createdAt));
                    ?>
                    <td class="commande-column-content-table-tr-td">
                        <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-calendar"></i> le 
                        <?= str_replace(
                                array_keys($mois),
                                array_values($mois), $date
                                ) ?>
                        </span>
                    </td>
                    <td class="admin-dashboard-column-content-table-tr-td">
                       <a href="/?url=voir-commande&id=<?= $commande->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                            <i class="fas fa-eye"></i>
                            Voir
                        </a>
                    </td>
                </tr>

                
                <?php endforeach; ?>

            </table>
            <!-- Pagination -->
            <br><br>
            <div class="commande-column-grid-bloc-row">
                <a href="/?url=commande&page=<?= $page - 1 ?>" class="commande-column-grid-bloc-row-eye <?= ($page <= 1) ? 'disabled-btn' : '' ?>">
                    <i class="fas fa-arrow-left"></i>
                    Prev
                </a>
                <strong class="commande-column-grid-bloc-row-page">Page <?= $page ?> / <?= $totalPages ?></strong>
                <a href="/?url=commande&page=<?= $page + 1 ?>" class="commande-column-grid-bloc-row-eye <?= ($page >= $totalPages) ? 'disabled-btn' : '' ?>">
                    Next
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <?php } ?>
        </div>
        </div>
    </div>

