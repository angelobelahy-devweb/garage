

    <div class="admin-dashboard">
        <div class="admin-dashboard-column ">
            <!---- 
                GESTIONS DES UTILISATEURS 
            ---->
            <a href="javascript:history.back();" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
            
            <div class="admin-dashboard-column-row">
                <p class="admin-dashboard-column-row-text">Voir tout les détails d'un utilisateurs </p>
                <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
            </div>
            <!-- Utilisateurs -->
            <div class="admin-dashboard-column-grids">
                <!-- Utilisateur 1-->
                 <div class="admin-dashboard-column-grids-bloc">
                    <div class="admin-dashboard-column-grids-bloc-rows">
                        <div class="admin-dashboard-column-grids-bloc-rows-image">
                            <img src="/uploads/image/profil/<?= $user_one->photo ?>" alt="" class="admin-dashboard-column-grids-bloc-rows-image-img">
                        </div>
                        <div class="admin-dashboard-column-grids-bloc-rows-info">
                            <h2 class="admin-dashboard-column-grids-bloc-rows-info-name"><?= $user_one->firstname . ' ' . $user_one->lastname ?></h2>
                            <a href="mailto:<?= $user_one->email ?>" class="admin-dashboard-column-grids-bloc-rows-info-email">
                                <span class="icon-dark"><i class="fas fa-envelope"></i></span>&nbsp;&nbsp;<?= $user_one->email ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="admin-dashboard-column-grids-bloc">
                    <h1 class="admin-dashboard-column-grids-bloc-title">Rôle :</h1>
                    <span class="admin-dashboard-column-grids-bloc-role"><?= $user_one->role_name ?></span>
                    <h1 class="admin-dashboard-column-grids-bloc-title">Phone :</h1>
                    <a href="tel:<?= $user_one->phone ?>">
                        <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-phone"></i> <?= formatPhone($user_one->phone) ?></span>
                    </a>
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
                    <h1 class="admin-dashboard-column-grids-bloc-title">Date d'ajout :</h1>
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
                    <form method="POST" action="/?url=admin/delete-user" class="admin-dashboard-column-grid-bloc-row">
                        <a href="/?url=admin/modifier-utilisateur&id=<?= $user_one->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
          
                        <input type="hidden" name="id" value="<?= (int)$user_one->id ?>">
                        <button type="submit" name="supprime_user" onclick="return confirm('Vous voulez supprimer cet utilisateur ?')" class="admin-dashboard-column-grid-bloc-row-trash">
                            <i class="fas fa-trash-alt"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
                
            </div>
            <!-- <div class="admin-dashboard-center">
                <a href="#" class="admin-dashboard-center-btn">Voir tout les utilisateurs</a>
            </div> -->
        </div>
    </div>
