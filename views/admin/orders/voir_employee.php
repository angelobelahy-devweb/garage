<div class="admin-dashboard">
    <div class="admin-dashboard-column ">
        <!---- 
            GESTIONS DES UTILISATEURS 
        ---->
        <a href="/?url=admin/employee" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Voir tout les détails d'un employée </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <!-- Utilisateurs -->
        <div class="admin-dashboard-column-grids">
            <!-- Utilisateur 1-->
                <div class="admin-dashboard-column-grids-bloc">
                <div class="admin-dashboard-column-grids-bloc-rows">
                    <div class="admin-dashboard-column-grids-bloc-rows-image">
                        <img src="/uploads/image/employee/<?= $user_one->photo ?>" alt="" class="admin-dashboard-column-grids-bloc-rows-image-img">
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows-info">
                        <h2 class="admin-dashboard-column-grids-bloc-rows-info-name">
                            <span class="icon-dark"><i class="fas fa-user"></i></span>&nbsp;&nbsp;<?= $user_one->employe_firstname . ' ' .$user_one->employe_lastname ?>
                        </h2>
                        <a href="mailto:<?= $user_one->email ?>" class="admin-dashboard-column-grids-bloc-rows-info-email">
                            <span class="icon-dark"><i class="fas fa-envelope"></i></span>&nbsp;&nbsp;<?= $user_one->email ?>
                        </a>
                        <a href="tel:<?= $user_one->phone ?>" class="admin-dashboard-column-grids-bloc-rows-info-email">
                            <span class="icon-dark"><i class="fas fa-phone"></i></span>&nbsp;&nbsp;<?= formatPhone($user_one->phone) ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="admin-dashboard-column-grids-bloc">
                <div class="admin-dashboard-column-grid-bloc-garage">
                        <img src="/uploads/image/chef/<?= $user_one->photo_chef ?>" alt="" class="admin-dashboard-column-grid-bloc-garage-img">
                </div>
                <h1 class="admin-dashboard-column-grids-bloc-title">Nom du chef :</h1>
                <p class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-user-cog"></i> <?= $user_one->chef_firstname . ' ' .$user_one->chef_lastname ?></p>
                <h1 class="admin-dashboard-column-grids-bloc-title">Rôle :</h1>
                <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-male"></i> <?= $user_one->role_name ?></span>
                <h1 class="admin-dashboard-column-grids-bloc-title">Localisation :</h1>
                <p class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-map-marker-alt"></i> <?= $user_one->location ?></p>
                <h1 class="admin-dashboard-column-grids-bloc-title">Service :</h1>
                <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-wrench"></i> <?= $user_one->service ?></span>
                <h1 class="admin-dashboard-column-grids-bloc-title">Statut :</h1>
                <?php if ($user_one->statut == 'actif') { ?>
                <span class="admin-dashboard-column-grids-bloc-statut-actif">
                    <i class="fas fa-user-check"></i> Actif
                </span>
                <?php } elseif ($user_one->statut == 'inactif') {  ?>
                <span class="admin-dashboard-column-grid-bloc-statut-inactif">
                    <i class="fas fa-user-clock"></i> Inactif
                </span>
                <?php } else { ?>
                <span class="admin-dashboard-column-grid-bloc-statut-rupture">
                    <i class="fas fa-user-times"></i> En pause
                </span>
                <?php } ?>
                <?php 
                    $mois = formatMois();
                    $date = date('d F Y', strtotime($user_one->createdAt));
                ?>
                <p class="admin-dashboard-column-grid-bloc-row-info-email">
                    <?= str_replace(
                        array_keys($mois),
                        array_values($mois), $date
                        ) ?>
                </p>
                <h1 class="admin-dashboard-column-grids-bloc-title">Action :</h1>
                <form method="POST" action="/?url=admin/delete-employee" class="admin-dashboard-column-grid-bloc-row">
                    <a href="/?url=admin/modify-employee&id=<?= $user_one->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-edit"></i>
                    </a>
                    <input type="hidden" name="id" value="<?= (int)$user_one->id ?>">
                    <button type="submit" name="supprime_employee" onclick="return confirm('Vous voulez supprimer cet utilisateur ?')" class="admin-dashboard-column-grid-bloc-row-trash">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
