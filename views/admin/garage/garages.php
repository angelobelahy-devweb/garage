

<div class="admin-dashboard">
    <!-- Statistique -->
    <div class="admin-dashboard-flex">
        
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-car"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $garage_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total garage</p>
            </div>
        </div>
        
    </div>
    <div class="admin-dashboard-column">
        <!----
                GESTIONS DES GARAGES 
        ---->
            <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des garages</h2>
            <a href="/?url=admin/add-garage" class="admin-dashboard-column-between-btn">
                <span class="admin-dashboard-column-between-btn-icon">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="admin-dashboard-column-between-btn-text">Ajouter un garage</span>
            </a>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Nos garage à <?= $info_site->location ?> </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <?php if (isset($_SESSION['succes-delete-garage'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['succes-delete-garage'] ?></span>
        <?php } ?>
        <?php if (isset($_SESSION['delete-garage'])) { ?>
            <span class="equipes-form-error"><i class="fas fa-times-circle"></i>&nbsp;&nbsp;<?= $_SESSION['delete-garage'] ?></span>
        <?php } ?>
        <!-- Chefs -->
        <div class="admin-dashboard-column-grid">
            <!-- Chef d'équipe à Ivandry-->
            
            <!-- Chef d'équipe à Ampefiloha-->
                <?php foreach ($garages as $garage) : ?>
                <div class="admin-dashboard-column-grid-bloc">
                <div class="admin-dashboard-column-grid-bloc-garage">
                        <img src="/uploads/image/garage/<?= $garage->image ?>" alt="" class="admin-dashboard-column-grid-bloc-garage-img">
                </div>
                <h1 class="admin-dashboard-column-grid-bloc-title">Nom :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $garage->garage ?></p>
                    <h1 class="admin-dashboard-column-grid-bloc-title">Localisation :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $garage->location ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Phone :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= formatPhone($garage->phone) ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Nom du chef :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $garage->chef ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Date d'ajout :</h1>
                <?php 
                    $mois = formatMois();
                    $date = date('d F Y', strtotime($garage->createdAt));
                ?>
                <p class="admin-dashboard-column-grid-bloc-row-info-email">
                    <?= str_replace(
                        array_keys($mois),
                        array_values($mois), $date
                        ) ?>
                </p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <a href="/?url=admin/modify-garage&id=<?= $garage->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-edit"></i>
                        Modifier
                    </a>
                    <form method="POST" action="/?url=delete-garage">
                        <input type="hidden" name="id" value="<?= $garage->id ?>">
                        <button type="submit" name="supprime_garage" onclick="return confirm('Vous voulez vraiment supprimer ce garages ?');" class="admin-dashboard-column-grid-bloc-row-trash">
                            <i class="fas fa-trash-alt"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
                <br>
                <div class="admin-dashboard-center">
                    <a href="/?url=admin/voir-services&garage=<?= $garage->id ?>&chef=<?= $garage->id_chef ?>" class="admin-dashboard-center-btn">Voir services</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
