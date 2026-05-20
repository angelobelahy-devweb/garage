<div class="admin-dashboard">
    <div class="admin-dashboard-column ">
        <a href="/?url=admin/avis" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Voir tout les détails d'un avis </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <!-- Avis -->
        <div class="admin-dashboard-column-grids">
                <div class="admin-dashboard-column-grids-bloc">
                <h1 class="admin-dashboard-column-grids-bloc-title">Message :</h1>
                <p class="admin-dashboard-column-grids-bloc-row-info-email"><?= $user_one->message ?></p>
            </div>
            <div class="admin-dashboard-column-grids-bloc">
                <div class="admin-dashboard-column-grid-bloc-garage">
                        <img src="/uploads/image/profil/<?= $user_one->photo ?>" alt="" class="admin-dashboard-column-grid-bloc-garage-img">
                </div>
                <h1 class="admin-dashboard-column-grids-bloc-title">Nom et prénom :</h1>
                <p class="admin-dashboard-column-grids-bloc-row-info-email"><?= $user_one->firstname . ' ' . $user_one->lastname ?></p>
                
                <h1 class="admin-dashboard-column-grids-bloc-title">Email :</h1>
                <a href="mailto:<?= $user_one->email ?>" class="admin-dashboard-column-grids-bloc-rows-info-email">
                    <span class="icon-dark"><i class="fas fa-envelope"></i></span>&nbsp;&nbsp;<?= $user_one->email ?>
                </a>
                <h1 class="admin-dashboard-column-grids-bloc-title">Avis donnée :</h1>
                <p class="admin-dashboard-column-grids-bloc-row-info-email">
                    <?php if ($user_one->avis == 1) { ?>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                    <?php }elseif ($user_one->avis == 2) { ?>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                    <?php }elseif ($user_one->avis == 3) { ?>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                    <?php }elseif ($user_one->avis == 4) { ?>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile-light"></i>
                    <?php }elseif ($user_one->avis == 5) { ?>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                        <i class="fas fa-star avi-slider-row-etoile"></i>
                    <?php } ?>
                </p>
                <h1 class="admin-dashboard-column-grids-bloc-title">Statut :</h1>
                <?php if ($user_one->is_display == '1') { ?>
                <span class="admin-dashboard-column-grids-bloc-statut-actif">
                    <i class="fas fa-check-circle"></i> Afficher
                </span>
                <?php } else {  ?>
                <span class="admin-dashboard-column-grid-bloc-statut-rupture">
                    <i class="fas fa-times-circle"></i> Pas Afficher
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
                <div class="admin-dashboard-column-grid-bloc-row">
                    <form method="POST" class="admin-dashboard-column-grid-bloc-row">
                        <?php if ($user_one->is_display == '1') { ?>
                        <button type="submit" name="affiche_avis" class="admin-dashboard-column-grid-bloc-row-eye">
                            <i class="fas fa-times"></i> No public
                        </button>
                        <?php } else {  ?>
                        <button type="submit" name="affiche_avis" class="admin-dashboard-column-grid-bloc-row-eye">
                            <i class="fas fa-check"></i> Public
                        </button>
                        <?php } ?>
                    </form>
                    <form method="POST" action="/?url=admin/delete-avis" class="admin-dashboard-column-grid-bloc-row">
                        <input type="hidden" name="id" value="<?= (int)$user_one->id ?>">
                        <button type="submit" name="supprime_avis" onclick="return confirm('Vous voulez supprimer cet utilisateur ?')" class="admin-dashboard-column-grid-bloc-row-trash">
                            <i class="fas fa-trash-alt"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
