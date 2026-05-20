<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des services</h2>
            <a href="javascript:history.back();" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Tout les membres dans les lavages </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <div class="admin-dashboard-column-grid">
            <!-- Tout les équipes -->
                
                <?php foreach ($teams as $team) { ?>
            <div class="admin-dashboard-column-grid-bloc">
                <h1 class="admin-dashboard-column-grid-bloc-titles">Employée</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <div class="admin-dashboard-column-grid-bloc-row-image">
                        <img src="/uploads/image/employee/<?= $team->photo ?>" alt="" class="admin-dashboard-column-grid-bloc-row-image-img">
                    </div>
                    <div class="admin-dashboard-column-grid-bloc-row-info">
                        <h2 class="admin-dashboard-column-grid-bloc-row-info-name"><?= $team->firstname . ' ' . $team->lastname ?></h2>
                        <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $team->email ?></p>
                    </div>
                </div>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <h1 class="admin-dashboard-column-grid-bloc-title">Statut :</h1>
                    <?php if ($team->statut == 'actif') { ?>
                    <span class="admin-dashboard-column-grids-bloc-statut-actif">
                        <i class="fas fa-user-check"></i> Actif
                    </span>
                    <?php } elseif ($team->statut == 'inactif') {  ?>
                    <span class="admin-dashboard-column-grid-bloc-statut-inactif">
                        <i class="fas fa-user-clock"></i> Inactif
                    </span>
                    <?php } else { ?>
                    <span class="admin-dashboard-column-grid-bloc-statut-rupture">
                        <i class="fas fa-user-times"></i> En pause
                    </span>
                    <?php } ?>
                </div>
                <h1 class="admin-dashboard-column-grid-bloc-title">Service :</h1>
                <p class="admin-dashboard-column-grid-bloc-role"><i class="fas fa-car-crash"></i> <?= $team->nom_service ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Localisation :</h1>
                <p class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-map-marker-alt"></i> <?= $team->location ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Contact :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= formatPhone($team->phone) ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Date d'ajout :</h1>
                <?php 
                    $mois = formatMois();
                    $date = date('d F Y', strtotime($team->createdAt));
                ?>
                <p class="admin-dashboard-column-grid-bloc-row-info-email">
                    <?= str_replace(
                        array_keys($mois),
                        array_values($mois), $date
                        ) ?>
                </p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <a href="/?url=admin/modify-employee&id=<?= $team->id_emp ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-edit"></i>
                        Modifier
                    </a>
                    <a href="#" class="admin-dashboard-column-grid-bloc-row-trash">
                        <i class="fas fa-trash-alt"></i>
                        Supprimer
                    </a>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>
