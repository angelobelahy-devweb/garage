<div class="admin-dashboard">
    <!-- Statistique -->
    <div class="admin-dashboard-flex">
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $user_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total utilisateur</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon">
                <i class="fas fa-user-cog"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $client_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total service client</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon">
                <i class="fas fa-user-cog"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $admin_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total admin</p>
            </div>
        </div>
        
    </div>
    <div class="admin-dashboard-column">
        <!---- 
            GESTIONS DES UTILISATEURS 
        ---->
        <!-- Message de suppression -->
            
            <?php if (isset($_SESSION['delete'])) : ?>
            <span class="equipes-form-succes"> <?= $_SESSION['delete'] ?> </span>
            <?php endif; ?>

        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des utilisateurs</h2>
            <a href="/?url=admin/creer-utilisateur" class="admin-dashboard-column-between-btn">
                <span class="admin-dashboard-column-between-btn-icon">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="admin-dashboard-column-between-btn-text">Ajouter un utilisateur</span>
            </a>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Tout les utilisateurs inscrit </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <form method="get" class="admin-dashboard-column-row">
            <input type="hidden" name="url" value="admin/utilisateur">
            <select name="role" class="admin-dashboard-column-form-row-select">
                <option value="all">Tout</option>
                <option value="utilisateur" <?= $role=='utilisateur'?'selected':'' ?>>Utilisateur</option>
                <option value="admin" <?= $role=='admin'?'selected':'' ?>>Admin</option>
                <option value="service client" <?= $role=='service client'?'selected':'' ?>>Service client</option>
            </select>
            <button class="admin-dashboard-column-form-row-btn">Rechercher</button>
        </form>
        <!-- Tableau -->
        <div  class="admin-dashboard-column-content">
            
            <table class="admin-dashboard-column-content-table">
                <tr class="admin-dashboard-column-content-table-tr">
                    <th class="admin-dashboard-column-content-table-tr-th">ID</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Nom et prénom</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Rôle</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Phone</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Date d'ajout</th>
                    <th class="admin-dashboard-column-content-table-tr-th">Action</th>
                </tr>
                <?php $num = $offset + 1; // compteur initial basé sur l'offset de la pagination ?>
                <?php foreach ($user_all as $user) { ?>
                <tr class="admin-dashboard-column-content-table-tr">
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <?= $num++ ?>
                    </td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= $user->firstname . ' ' . $user->lastname ?></td>
                    <td class=" admin-dashboard-column-content-table-tr-td ">
                        <span class="admin-dashboard-column-grid-bloc-role"><?= $user->role_name ?></span>
                    </td>
                    <td class="admin-dashboard-column-content-table-tr-td"><?= formatPhone($user->phone) ?></td>
                    <?php 
                        $mois = formatMois();
                        $date = date('d F Y', strtotime($user->createdAt));
                    ?>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <?= str_replace(
                        array_keys($mois),
                        array_values($mois), $date
                        ) ?>
                    </td>
                    <td class="admin-dashboard-column-content-table-tr-td">
                        <form method="POST" action="/?url=admin/delete-user" class="admin-dashboard-column-grid-bloc-row">
                            <a href="/?url=admin/voir-utilisateur&id=<?= $user->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="/?url=admin/modifier-utilisateur&id=<?= $user->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                                <i class="fas fa-edit"></i>
                            </a>
                            <input type="hidden" name="id" value="<?= (int)$user->id ?>">
                            <button type="submit" name="supprime_user" onclick="return confirm('Vous voulez supprimer cet utilisateur ?')" class="admin-dashboard-column-grid-bloc-row-trash">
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
                    <a href="/?url=admin/utilisateur&page=<?= $page - 1 ?>&role=<?= $role ?>"
                    class="admin-dashboard-column-grid-bloc-row-eye <?= ($page <= 1) ? 'disabled-btn' : '' ?>">
                        <i class="fas fa-arrow-left"></i>
                        Prev
                    </a>

                    <strong>Page <?= $page ?> / <?= $totalPages ?></strong>

                    <a href="/?url=admin/utilisateur&page=<?= $page + 1 ?>&role=<?= $role ?>"
                    class="admin-dashboard-column-grid-bloc-row-eye <?= ($page >= $totalPages) ? 'disabled-btn' : '' ?>">
                        Next
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
        </div>
    </div>
</div>
