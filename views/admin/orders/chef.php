<div class="admin-dashboard">
    <!-- Statistique -->
    <div class="admin-dashboard-flex">
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon">
                <b>N.B</b>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <p class="admin-dashboard-flex-between-column-info"> Si vous voulez créer un chef vous devez créer un garage pour mettre le chef que vous vennez de créer pour que le chef le dirige</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-user-cog"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $chef_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total chef</p>
            </div>
        </div>
        
    </div>
    <div class="admin-dashboard-column">
        <!---- 
            GESTIONS DES UTILISATEURS 
        ---->
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des chefs</h2>
            <a href="/?url=admin/create-chef" class="admin-dashboard-column-between-btn">
                <span class="admin-dashboard-column-between-btn-icon">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="admin-dashboard-column-between-btn-text">Ajouter un chef</span>
            </a>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Tout les chefs inscrit </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <?php if (isset($_SESSION['delete-chef'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['delete-chef'] ?></span>
        <?php } ?>
        <!-- Utilisateurs -->
        <div  class="admin-dashboard-column-content">
            <table class="admin-dashboard-column-content-table">
                <tr class="admin-dashboard-column-content-table-tr">
                    <th class="admin-dashboard-column-content-table-tr-th">ID</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Nom</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Statut</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Localisation</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Phone</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Date d'ajout</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Action</th>
                </tr>
                <?php $num = $offset + 1; // compteur initial basé sur l'offset de la pagination ?>
                <?php foreach ($affiche_chefs as $chef) { ?>
                <tr class="admin-dashboard-column-table-tr">
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $num++ ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $chef->firstname ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $chef->nom_garage == false ? 'Nouveau' : 'Ancien' ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $chef->location ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= formatPhone($chef->phone) ?></td>
                    <?php 
                        $mois = formatMois();
                        $date = date('d F Y', strtotime($chef->createdAt));
                    ?>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <?= str_replace(
                        array_keys($mois),
                        array_values($mois), $date
                        ) ?>
                    </td>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <form method="POST" action="/?url=admin/delete-chef" class="admin-dashboard-column-grid-bloc-row">
                            <a href="/?url=admin/voir-chef&chef=<?= $chef->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="/?url=admin/modify-chef&chef=<?= $chef->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                <i class="fas fa-edit"></i>
                            </a>
                            <input type="hidden" name="id" value="<?= (int)$chef->id ?>">
                            <button type="submit" name="supprime_chef" onclick="return confirm('Vous voulez supprimer cet utilisateur ?')" class="admin-dashboard-column-grid-bloc-row-trash">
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
                <a href="/?url=admin/chefs&page=<?= $page - 1 ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page <= 1) ? 'disabled-btn' : '' ?>">
                    <i class="fas fa-arrow-left"></i>
                    Prev
                </a>
                <strong>Page <?= $page ?> / <?= $totalPages ?></strong>
                <a href="/?url=admin/chefs&page=<?= $page + 1 ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page >= $totalPages) ? 'disabled-btn' : '' ?>">
                    Next
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
