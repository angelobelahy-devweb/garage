<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour ajouté des vidéos d'introduction</h2>
            <a href="/?url=admin/parameter" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <!-- Modification info -->
        <form  method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create'] ?></span>
            <?php } ?>
            <p class="admin-dashboard-column-between-text" style="text-align: start; width: 100%;">Selectionnez un vidéo :</p>
            <span style="display: flex; justify-content: flex-start; flex-wrap: wrap; width: 100%; gap: 5px;">
                <label for="video" class="pageServices-top-form-btn" style="width: max-content; cursor: pointer;">
                    <input type="file" class="admin-dashboard-column-form-row-input" id="video" name="video" hidden>
                    <i class="fas fa-video"></i> Cliquez ici
                </label>
            </span>
            <div class="admin-dashboard-column-form-row">
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_video">Enregistrez</button>
            </div>
        </form>
    </div>
</div>
