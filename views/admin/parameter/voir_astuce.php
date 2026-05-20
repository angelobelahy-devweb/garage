
<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <a href="/?url=admin/parameter" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Voir tout les astuces </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <?php if (isset($_SESSION['succes-delete-astuce'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['succes-delete-astuce'] ?></span>
        <?php } ?>
        <!-- Chefs -->
        <div class="admin-dashboard-column-grid">
                <?php foreach ($astuces as $astuce) : ?>
                <div class="admin-dashboard-column-grid-bloc">
                <i class="fas <?= $astuce->icon ?>"></i>
                <h1 class="admin-dashboard-column-grid-bloc-title">Titre :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $astuce->titre ?></p>
                    <h1 class="admin-dashboard-column-grid-bloc-title">Description :</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $astuce->description ?></p>
                
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <form method="POST" action="/?url=delete-astuce">
                        <input type="hidden" name="id" value="<?= $astuce->id ?>">
                        <button type="submit" name="supprime_astuce" onclick="return confirm('Vous voulez vraiment supprimer cet astuce ?');" class="admin-dashboard-column-grid-bloc-row-trash">
                            <i class="fas fa-trash-alt"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>

        </div>

        
    </div>
</div>
