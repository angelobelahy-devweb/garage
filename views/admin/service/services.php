<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <!---- 
            GESTIONS DES UTILISATEURS 
        ---->
            <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des services</h2>
            <a href="/?url=admin/add-services" class="admin-dashboard-column-between-btn">
                <span class="admin-dashboard-column-between-btn-icon">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="admin-dashboard-column-between-btn-text">Ajouter un services</span>
            </a>
        </div>
        <?php if (isset($_SESSION['delete-service-item'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['delete-service-item'] ?></span>
            <?php } ?>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Nos services à Ivandry </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <!-- Chefs -->
        <!-- Tableau -->
        <div  class="admin-dashboard-column-content">
            <table class="admin-dashboard-column-content-table">
                <tr class="admin-dashboard-column-content-table-tr">
                    <th class="admin-dashboard-column-content-table-tr-th">ID</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Service</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Type de service</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Action</th>
                </tr>
                <?php $num = $offset + 1; // compteur initial basé sur l'offset de la pagination ?>
                <?php foreach ($services as $service) { ?>
                <tr class="admin-dashboard-column-content-table-tr">
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $num++ ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $service->nom_service ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $service->nom_item ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <form method="POST" action="/?url=admin/delete-service" class="admin-dashboard-column-grid-bloc-row">
                            <a href="/?url=admin/modif-services&id=<?= $service->id ?>&type=<?= $service->service_id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                <i class="fas fa-edit"></i>
                            </a>
                            <input type="hidden" name="id" value="<?= (int)$service->id ?>">
                            <button type="submit" name="supprime_service_item" onclick="return confirm('Vous voulez supprimer cet utilisateur ?')" class="admin-dashboard-column-grid-bloc-row-trash">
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
                <a href="/?url=admin/services&page=<?= $page - 1 ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page <= 1) ? 'disabled-btn' : '' ?>">
                    <i class="fas fa-arrow-left"></i>
                    Prev
                </a>
                <strong>Page <?= $page ?> / <?= $totalPages ?></strong>
                <a href="/?url=admin/services&page=<?= $page + 1 ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page >= $totalPages) ? 'disabled-btn' : '' ?>">
                    Next
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
