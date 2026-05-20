<div class="admin-dashboard">
<div class="admin-dashboard-column">
    <!-- Retour à la liste des commandes -->
    <a href="/?url=admin/rdv" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
    
    <div class="admin-dashboard-column-row">
        <p class="admin-dashboard-column-row-text">Voir les détails de la commande</p>
        <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
    </div>
    
    <!-- Affichage des détails de la commande -->
    <div class="admin-dashboard-column-grids">
        <div class="admin-dashboard-column-grids-bloc">
            <div class="admin-dashboard-column-grids-bloc-rows">
                <div class="admin-dashboard-column-grids-bloc-rows-image">
                    <img src="/uploads/image/profil/<?= $rdv->photo ?>" alt="" class="admin-dashboard-column-grids-bloc-rows-image-img">
                </div>
                <div class="admin-dashboard-column-grids-bloc-rows-info">
                    <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                        <span class="icon-dark"><i class="fas fa-user-circle"></i> <?= $rdv->firstname . ' ' . $rdv->lastname ?></span>
                    </h2>
                    <a href="mailto:<?= $rdv->email ?>" class="admin-dashboard-column-grids-bloc-rows-info-email">
                        <span class="icon-dark"><i class="fas fa-envelope"></i></span>&nbsp;&nbsp;<?= $rdv->email ?>
                    </a>
                    <a href="tel:<?= $rdv->phone ?>" class="admin-dashboard-column-grids-bloc-rows-info-email">
                        <span class="icon-dark"><i class="fas fa-phone"></i></span>&nbsp;&nbsp;<?= formatPhone($rdv->phone) ?>
                    </a>
                </div>
            </div>
            <?php if ($rdv->modeles != NULL) { ?>
            <div class="admin-dashboard-column-grids-bloc-rows">
                <div class="admin-dashboard-column-grids-bloc-rows-info">
                    <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                        <span class="icon-dark"><i class="fas fa-car"></i> Modele / Marque / Plaque du véhicule :</span>
                    </h2>
                </div>
            </div>
            <div class="admin-dashboard-column-grids-bloc-rows">
                <div class="admin-dashboard-column-grids-bloc-rows-info">
                    <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                        <?= $rdv->modeles ?>
                    </h2>
                </div>
            </div>
            <?php } ?>
            <?php if ($rdv->description != NULL) { ?>
            <div class="admin-dashboard-column-grids-bloc-rows">
                <div class="admin-dashboard-column-grids-bloc-rows-info">
                    <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                        <span class="icon-dark"><i class="fas fa-list"></i> Description du service:</span>
                    </h2>
                </div>
            </div>
            <div class="admin-dashboard-column-grids-bloc-rows">
                <div class="admin-dashboard-column-grids-bloc-rows-info">
                    <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                        <?= $rdv->description ?>
                    </h2>
                </div>
            </div>
            <?php } ?>
            <?php if ($rdv->messages != NULL) { ?>
            <div class="admin-dashboard-column-grids-bloc-rows">
                <div class="admin-dashboard-column-grids-bloc-rows-info">
                    <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                        <span class="icon-dark"><i class="fas fa-comment"></i> Messages :</span>
                    </h2>
                </div>
            </div>
            <div class="admin-dashboard-column-grids-bloc-rows">
                <div class="admin-dashboard-column-grids-bloc-rows-info">
                    <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                        <?= $rdv->messages ?>
                    </h2>
                </div>
            </div>
            <?php } ?>

        </div>
        <div class="admin-dashboard-column-grids-bloc">
            <div class="admin-dashboard-column-grid-bloc-garage">
                <img src="/uploads/image/garage/<?= $rdv->img_garage ?>" alt="" class="admin-dashboard-column-grid-bloc-garage-img">
            </div>
            <h1 class="admin-dashboard-column-grids-bloc-title">Statut :</h1>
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
            <h1 class="admin-dashboard-column-grids-bloc-title">Localisation :</h1>
            <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-map-marker-alt"></i> <b><?= $rdv->location ?></b></span>
            <h1 class="admin-dashboard-column-grids-bloc-title">Type service :</h1>
            <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-wrench"></i> <?= $rdv->service ?></span>
            <?php if ($rdv->nom != NULL) { ?>
            <h1 class="admin-dashboard-column-grids-bloc-title">Nom service :</h1>
            <span class="admin-dashboard-column-grids-bloc-role"><?= $rdv->nom ?></span>
            <?php } ?>
            <?php if ($rdv->adresses != NULL) { ?>
            <h1 class="admin-dashboard-column-grids-bloc-title">Son adresse :</h1>
            <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-map-marker-alt"></i> <?= $rdv->adresses ?></span>
            <?php } ?>
            <?php if ($rdv->distances != NULL) { ?>
            <h1 class="admin-dashboard-column-grids-bloc-title">Distances à approximité :</h1>
            <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-tachometer-alt"></i> <?= $rdv->distances ?> km</span>
            <?php } ?>
            <?php 
                $mois = formatMois();
                $date = date('d F Y', strtotime($rdv->dates));
            ?>
            <h1 class="admin-dashboard-column-grids-bloc-title"> Date :</h1>
            <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-calendar"></i> le 
            <?= str_replace(
                    array_keys($mois),
                    array_values($mois), $date
                    ) ?>
            </span>
            <h1 class="admin-dashboard-column-grids-bloc-title"> Heure :</h1>
            <?php 
                $heure = date_create($rdv->times); 
            ?>
            <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-clock"></i> à 
                <?= date_format($heure, 'H') . ' h ' . 
                    date_format($heure, 'i') 
                ?>
            </span>


            <h1 class="admin-dashboard-column-grids-bloc-title">Action :</h1>
            <form method="POST" class="admin-dashboard-column-grid-bloc-row">
                <?php if ($rdv->statut == 'en attente' || $rdv->statut == 'annuler') { ?>
                <button type="submit" onclick="return confirm('Vous voulez confirmer ce rendez-vous ?')"  name="confirme_rdv" class="admin-dashboard-column-grid-bloc-row-eye">
                    <i class="fas fa-check"></i>
                    Confirmer
                </button>
                <?php } ?>
                <?php if ($rdv->statut != 'annuler') { ?>
                <button type="submit" name="annule_rdv" onclick="return confirm('Vous voulez annuler ce rendez-vous ?')" class="admin-dashboard-column-grid-bloc-row-trash">
                    <i class="fas fa-trash-alt"></i>
                    Annuler
                </button>
                <?php } ?>
            </form>
        </div>
    </div>
</div>
</div>
