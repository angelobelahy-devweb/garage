<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <a href="/?url=voir-rdv" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Voir les détails de vos rendez-vous</p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <div class="admin-dashboard-column-grids">
            <div class="admin-dashboard-column-grids-bloc">
                <h1 class="admin-dashboard-column-grids-bloc-title">Infos sur le chef du garage :</h1>
                <div class="admin-dashboard-column-grids-bloc-rows">
                    <div class="admin-dashboard-column-grids-bloc-rows-image">
                        <img src="/uploads/image/chef/<?= $rdv->chef_photo ?>" alt="<?= $rdv->chef_photo ?>" class="admin-dashboard-column-grids-bloc-rows-image-img" style="object-fit: contain">
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows-info">
                        <h2 class="admin-dashboard-column-grids-bloc-rows-info-name">
                            <span class="icon-dark"><i class="fas fa-user"></i></span>&nbsp;&nbsp;<?= $rdv->chef_firstname . ' ' . $rdv->chef_lastname ?>
                        </h2>
                        <a href="mailto:<?= $rdv->chef_email ?>" class="admin-dashboard-column-grids-bloc-rows-info-email">
                            <span class="icon-dark"><i class="fas fa-envelope"></i></span>&nbsp;&nbsp;<?= $rdv->chef_email ?>
                        </a>
                        <a href="tel:<?= $rdv->chef_phone ?>" class="admin-dashboard-column-grids-bloc-rows-info-email">
                            <span class="icon-dark"><i class="fas fa-phone"></i></span>&nbsp;&nbsp;<?= formatPhone($rdv->chef_phone) ?>
                        </a>
                    </div>
                </div>
                <h1 class="admin-dashboard-column-grids-bloc-title">Vos informations :</h1>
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
                <?php if ($rdv->statut == 'en attente' || $rdv->statut == 'annuler') { ?>
                <h1 class="admin-dashboard-column-grids-bloc-title">Action :</h1>
                <form method="POST" action="/?url=delete-rdv" class="admin-dashboard-column-grid-bloc-row">
                    <input type="hidden" name="id" value="<?= (int)$rdv->id ?>">
                    <button type="submit" onclick="return confirm('Vous voulez confirmer ce rendez-vous ?')"  name="supprime_rdv" class="admin-dashboard-column-grid-bloc-row-trash">
                        <i class="fas fa-trash-alt"></i>
                        Supprimer
                    </button>
                </form>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
