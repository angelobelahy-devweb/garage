<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <a href="/?url=admin/parameter" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Pourquoi nous choisir ? </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <?php if (isset($_SESSION['succes-delete-why'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['succes-delete-why'] ?></span>
        <?php } ?>
        <!-- Chefs -->
        <div class="admin-dashboard-column-grid">
                <!-- DEBUT -->
            <?php foreach ($why as $w) : ?>
                <div class="admin-dashboard-column-grid-bloc">
                <div class="admin-dashboard-column-grid-bloc-garage">
                    <img src="/uploads/image/why/<?= $w->image ?>" alt="Annonce" class="admin-dashboard-column-grid-bloc-garage-img">
                </div>
                <br><br>
                <i class="fas <?= $w->icon ?>"></i>
                <h1 class="admin-dashboard-column-grid-bloc-title">Titre</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $w->titre ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Description</h1>
                <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $w->description ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <form method="POST" action="/?url=delete-why">
                        <input type="hidden" name="id" value="<?= $w->id ?>">
                        <button type="submit" name="supprime_why" onclick="return confirm('Vous voulez vraiment supprimer cet annonce ?');" class="admin-dashboard-column-grid-bloc-row-trash">
                            <i class="fas fa-trash-alt"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
            <!-- FIN -->
        </div>
    </div>
</div>
