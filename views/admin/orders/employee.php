<div class="admin-dashboard">
    <!-- Statistique -->
    <div class="admin-dashboard-flex">
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-user-cog"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $employee_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total employée</p>
            </div>
        </div>
    </div>
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des employées</h2>
            <a href="/?url=admin/add-employee" class="admin-dashboard-column-between-btn">
                <span class="admin-dashboard-column-between-btn-icon">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="admin-dashboard-column-between-btn-text">Ajouter un employée</span>
            </a>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Tout les employées ajouter </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <!-- Message de suppression -->
        <?php if (isset($_SESSION['delete-employee'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['delete-employee'] ?></span>
        <?php } ?>
        <!-- Tableau -->
        <div  class="admin-dashboard-column-content">
            <table class="admin-dashboard-column-content-table">
                <tr class="admin-dashboard-column-content-table-tr">
                    <th class="admin-dashboard-column-content-table-tr-th">ID</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Nom d'employée</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Nom du chef</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Localisation</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Service</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Action</th>
                </tr>
                <?php $num = $offset + 1; // compteur initial basé sur l'offset de la pagination ?>
                <?php foreach ($affiche_chefs as $equipe) { ?>
                <tr class="admin-dashboard-column-table-tr">
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $num++ ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $equipe->employee ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $equipe->chef ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $equipe->location ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $equipe->service ?></td>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <form method="POST" action="/?url=admin/delete-employee" class="admin-dashboard-column-grid-bloc-row">
                            <a href="/?url=admin/voir-employee&id=<?= $equipe->employee_id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                <i class="fas fa-eye"></i>
                                
                            </a>
                            <a href="/?url=admin/modify-employee&id=<?= $equipe->employee_id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                <i class="fas fa-edit"></i>
                            </a>
                            <input type="hidden" name="id" value="<?= (int)$equipe->employee_id ?>">
                            <button type="submit" name="supprime_employee" onclick="return confirm('Vous voulez supprimer cet utilisateur ?')" class="admin-dashboard-column-grid-bloc-row-trash">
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
                <a href="/?url=admin/employee&page=<?= $page - 1 ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page <= 1) ? 'disabled-btn' : '' ?>">
                    <i class="fas fa-arrow-left"></i>
                    Prev
                </a>
                <strong>Page <?= $page ?> / <?= $totalPages ?></strong>
                <a href="/?url=admin/employee&page=<?= $page + 1 ?>" class="admin-dashboard-column-grid-bloc-row-eye <?= ($page >= $totalPages) ? 'disabled-btn' : '' ?>">
                    Next
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>