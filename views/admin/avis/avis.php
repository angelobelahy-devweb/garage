<div class="admin-dashboard">
    <!-- Statistique -->
    <div class="admin-dashboard-flex">
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-star"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $avis_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total Avis</p>
            </div>
        </div>
        
    </div>
    <div class="admin-dashboard-column">
        <!-- Message de suppression -->
            
            <?php if (isset($_SESSION['delete'])) : ?>
            <span class="equipes-form-succes"> <?= $_SESSION['delete'] ?> </span>
            <?php endif; ?>

        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des avis</h2>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Tout les avis des utilisateurs </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <?php if (isset($_SESSION['delete-avis'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['delete-avis'] ?></span>
        <?php } ?>
        <!-- Tableau -->
        <div  class="admin-dashboard-column-content">
            
            <table class="admin-dashboard-column-content-table">
                <tr class="admin-dashboard-column-content-table-tr">
                    <th class="admin-dashboard-column-content-table-tr-th">ID</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Nom</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Message</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Statut</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Nombre d'étoile</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Action</th>
                </tr>
                <?php $num = $offset + 1; // compteur initial basé sur l'offset de la pagination ?>
                <?php foreach ($user_all as $user) { ?>
                <tr class="admin-dashboard-column-content-table-tr">
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <?= $num++ ?>
                    </td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $user->firstname ?></td>
                
                    <td class="admin-dashboard-column-content-table-tr-td content-paragraph"><?= $user->message ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td content-paragraph">
                        <?php if ($user->is_display == '1') { ?>
                        <span class="admin-dashboard-column-grids-bloc-statut-actif">
                            <i class="fas fa-check-circle"></i> Afficher
                        </span>
                        <?php } else {  ?>
                        <span class="admin-dashboard-column-grid-bloc-statut-rupture">
                            <i class="fas fa-times-circle"></i> Pas Afficher
                        </span>
                        <?php } ?>
                    </td>
                    <td class="admin-dashboard-column-content-table-tr-td content-paragraph">
                        <?php if ($user->avis == 1) { ?>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                    <?php }elseif ($user->avis == 2) { ?>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                    <?php }elseif ($user->avis == 3) { ?>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                    <?php }elseif ($user->avis == 4) { ?>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                    <?php }elseif ($user->avis == 5) { ?>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                    <?php } ?>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <form method="POST" action="/?url=admin/delete-avis" class="admin-dashboard-column-grid-bloc-row">
                            <a href="/?url=admin/voir-avis&id=<?= $user->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                <i class="fas fa-eye"></i>
                            </a>
                            <input type="hidden" name="id" value="<?= (int)$user->id ?>">
                            <button type="submit" name="supprime_avis" onclick="return confirm('Vous voulez supprimer cet utilisateur ?')" class="admin-dashboard-column-grid-bloc-row-trash">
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
                    <a href="/?url=admin/avis&page=<?= $page - 1 ?>"
                    class="admin-dashboard-column-grid-bloc-row-eye <?= ($page <= 1) ? 'disabled-btn' : '' ?>">
                        <i class="fas fa-arrow-left"></i>
                        Prev
                    </a>
                    <strong>Page <?= $page ?> / <?= $totalPages ?></strong>
                    <a href="/?url=admin/avis&page=<?= $page + 1 ?>"
                    class="admin-dashboard-column-grid-bloc-row-eye <?= ($page >= $totalPages) ? 'disabled-btn' : '' ?>">
                        Next
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <br>
        </div>
    </div>
</div>