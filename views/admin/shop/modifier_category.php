<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour modifier le nom d'un categorie</h2>
            <a href="/?url=admin/voir-category" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        </div>
        <!-- Formulaire -->
        <form  method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <input type="text" class="admin-dashboard-column-form-row-input" value="<?= isset($error['full']) ? $_POST['nom'] : $category->nom ?? '' ?>" placeholder="Entrez un category" name="nom">
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn-category">Modifier</button>
            </div>
        </form>
    </div>
</div>
