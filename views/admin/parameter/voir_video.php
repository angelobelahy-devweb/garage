<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <a href="/?url=admin/parameter" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Nos tutos : </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <?php if (isset($_SESSION['succes-delete-video'])) { ?>
            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['succes-delete-video'] ?></span>
        <?php } ?>
        <!-- Chefs -->
        <div class="admin-dashboard-column-grid">
                <?php foreach ($videos as $video) : ?>
                <div class="admin-dashboard-column-grid-bloc">
                <div style="width: 100%; height: 200px;">
                    <video style="width:100%; height: 100%;" src="/uploads/video/intro/<?= $video->video ?>" autoplay loop muted></video>
                </div>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <form method="POST" action="/?url=delete-video">
                        <input type="hidden" name="id" value="<?= $video->id ?>">
                        <button type="submit" name="supprime_video" onclick="return confirm('Vous voulez vraiment supprimer ce vidéo ?');" class="admin-dashboard-column-grid-bloc-row-trash">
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
