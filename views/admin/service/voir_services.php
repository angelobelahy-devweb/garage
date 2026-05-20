<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des services</h2>
            <a href="/?url=admin/garages" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Tout les membres dans les lavages </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <div class="admin-dashboard-column-grid">
            <div class="admin-dashboard-column-grid-bloc">
                <h1 class="admin-dashboard-column-grid-bloc-title">Type de services :</h1>
                <?php foreach ($services as $service) : ?>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $service->nom ?></p>
                <?php endforeach; ?>
            </div>
            <div class="admin-dashboard-column-grid-bloc">
                <h1 class="admin-dashboard-column-grid-bloc-titles">Chef</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <div class="admin-dashboard-column-grid-bloc-row-image">
                        <img src="/uploads/image/chef/<?= $chef->photo ?>" alt="" class="admin-dashboard-column-grid-bloc-row-image-img">
                    </div>
                    <div class="admin-dashboard-column-grid-bloc-row-info">
                        <h2 class="admin-dashboard-column-grid-bloc-row-info-name"><?= $chef->firstname . ' ' . $chef->lastname ?></h2>
                        <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $chef->email ?></p>
                    </div>
                </div>
                <h1 class="admin-dashboard-column-grid-bloc-title">Rôle :</h1>
                <span class="admin-dashboard-column-grid-bloc-role"><?= $chef->role_name ?></span>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <h1 class="admin-dashboard-column-grid-bloc-title">Statut :</h1>
                    <?php if ($chef->statut == 'actif') { ?>
                    <span class="admin-dashboard-column-grids-bloc-statut-actif">
                        <i class="fas fa-user-check"></i> Actif
                    </span>
                    <?php } elseif ($chef->statut == 'inactif') {  ?>
                    <span class="admin-dashboard-column-grid-bloc-statut-inactif">
                        <i class="fas fa-user-clock"></i> Inactif
                    </span>
                    <?php } else { ?>
                    <span class="admin-dashboard-column-grid-bloc-statut-rupture">
                        <i class="fas fa-user-times"></i> En pause
                    </span>
                    <?php } ?>
                </div>
                <h1 class="admin-dashboard-column-grid-bloc-title">Contact :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= formatPhone($chef->phone) ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Date d'ajout :</h1>
                <?php 
                    $mois = formatMois();
                    $date = date('d F Y', strtotime($chef->createdAt));
                ?>
                <p class="admin-dashboard-column-grid-bloc-row-info-email">
                    <?= str_replace(
                        array_keys($mois),
                        array_values($mois), $date
                        ) ?>
                </p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <a href="/?url=admin/modify-chef&garage=<?= $g->id ?>&chef=<?= $user_one->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-edit"></i>
                        Modifier
                    </a>
                    <a href="#" class="admin-dashboard-column-grid-bloc-row-trash">
                        <i class="fas fa-trash-alt"></i>
                        Supprimer
                    </a>
                </div>
            </div>
            
            <?php if (!empty($employee)) : ?>
            <div class="admin-dashboard-column-grid-bloc">
                <h1 class="admin-dashboard-column-grid-bloc-titles">Equipe</h1>
                <?php foreach ($employee as $employe) { ?>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <div class="admin-dashboard-column-grid-bloc-row-image">
                        <img src="/uploads/image/employee/<?= $employe->photo ?>" alt="" class="admin-dashboard-column-grid-bloc-row-image-img">
                    </div>
                    <div class="admin-dashboard-column-grid-bloc-row-info">
                        <h2 class="admin-dashboard-column-grid-bloc-row-info-name"><?= $employe->employe_firstname . ' ' . $employe->employe_lastname?></h2>
                        <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $employe->email ?></p>
                    </div>
                </div>
                <?php } ?>
                
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <?php foreach ($teams as $team) { ?>
                    <a href="/?url=admin/voir-teams&id=<?= $team->team_chef_id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-eye"></i>
                        Voir
                    </a>
                    <?php } ?>
                    <a href="#" class="admin-dashboard-column-grid-bloc-row-trash">
                        <i class="fas fa-trash-alt"></i>
                        Supprimer
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
