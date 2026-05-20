<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour créer des categories</h2>
            <a href="/?url=admin/shop" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <!-- Formulaire -->
        <form  method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($error['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $error['create'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $_POST['category'] ?? '' ?>" placeholder="Entrez un category" name="nom">
                <button type="submit" class="admin-dashboard-column-form-row-btn">Ajouter</button>
            </div>
        </form>
    </div>
</div>
