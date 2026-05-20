<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Formulaire pour modifier un utilisateur</h2>
            <a href="/?url=admin/utilisateur" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        </div>
        <!-- Modification info -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create'] ?></span>
            <?php } ?>
            <?php if (isset($error['image'])) { ?>
                <span class="equipes-form-succes"><?= $error['image'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($error['email'])) { ?>
                <span class="equipes-form-error"><?= $error['email'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($error['phone'])) { ?>
                <span class="equipes-form-error"><?= $error['phone'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <!-- Utilisateur 1-->
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Nom :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $user_one->firstname ?? '' ?>" placeholder="Entrez un nom" name="nom">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Prénom :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $user_one->lastname ?? '' ?>" placeholder="Entrez un prenom" name="prenom">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <span class="adminContent">
                    <i class="adminContent-label">Email :</i>
                    <input type="email" class="admin-dashboard-column-form-row-input" value="<?= $user_one->email ?? '' ?>" placeholder="Entrez un email" name="email">
                </span>
                <span class="adminContent">
                    <i class="adminContent-label">Phone :</i>
                    <input type="text" class="admin-dashboard-column-form-row-input" value="<?= $user_one->phone ?? '' ?>" placeholder="Entrez un numéro de téléphone" name="phone">
                </span>
            </div>
            <div class="admin-dashboard-column-form-row">
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_info">Modifier l'info</button>
            </div>
        </form>
        <!-- Modification password -->
        <form  method="post" class="admin-dashboard-column-form">
                <?php if (isset($error['full_password'])) { ?>
                <span class="equipes-form-error"><?= $error['full_password'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create_password'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create_password'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <input type="password" class="admin-dashboard-column-form-row-input" value="" placeholder="Entrez l'ancien mot de passe" name="password">
                <input type="password" class="admin-dashboard-column-form-row-input" value="" placeholder="Entrez un nouveau mot de passe" name="password_new">
            </div>
            <div class="admin-dashboard-column-form-row">
                <input type="password" class="admin-dashboard-column-form-row-input" value="" placeholder="Entrez la confirmation du mot de passe" name="password_confirm">
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_password">Modifier password</button>
            </div>
            <div class="admin-dashboard-column-form-row">
                
            </div>
        </form>
        <!-- Modification role -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full_role'])) { ?>
                <span class="equipes-form-error"><?= $error['full_role'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create_role'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create_role'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <select name="role" class="admin-dashboard-column-form-row-select">
                    <option value="" disabled>Selectionnez un rôle</option>
                    <option value="1" <?= $user_one->role_id == '1' ? 'selected' : '' ?>>admin</option>
                    <option value="4" <?= $user_one->role_id == '4' ? 'selected' : '' ?>>service client</option>
                    <option value="5" <?= $user_one->role_id == '5' ? 'selected' : '' ?>>utilisateur</option>
                </select>
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_role">Modifier le rôle</button>
            </div>
        </form>
        <!-- Modification statut -->
        <form  method="post" class="admin-dashboard-column-form">
            <?php if (isset($error['full_statut'])) { ?>
                <span class="equipes-form-error"><?= $error['full_statut'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create_statut'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create_statut'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <select name="statut" class="admin-dashboard-column-form-row-select">
                    <option value="" disabled>Selectionnez un statut</option>
                    <option value="actif" <?= $user_one->statut == 'actif' ? 'selected' : '' ?>>actif</option>
                    <option value="inactif" <?= $user_one->statut == 'inactif' ? 'selected' : '' ?>>inactif</option>
                    <option value="pause" <?= $user_one->statut == 'pause' ? 'selected' : '' ?>>en pause</option>
                </select>
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_statut">Modifier le statut</button>
            </div>
        </form>
        <!-- Modification profil -->
        <form  method="post" class="admin-dashboard-column-form" enctype="multipart/form-data">
            <?php if (isset($error['full_profil'])) { ?>
                <span class="equipes-form-error"><?= $error['full_profil'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($_SESSION['create_profil'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $_SESSION['create_profil'] ?></span>
            <?php } ?>
            <div class="admin-dashboard-column-form-row">
                <label for="photo">Choisir une photo de profil :</label>
            </div>
            <div class="admin-dashboard-column-form-row">
                <label for="photo" class="pageServices-top-form-btn" style="width: max-content; cursor: pointer;">
                    <input type="file" onchange="changeImage(event);" class="admin-dashboard-column-form-row-input" id="photo" name="photo" hidden>
                    <i class="fas fa-camera"></i> Choisir un fichier
                </label>
            </div>
            <div class="admin-dashboard-column-form-row">
                <div class="admin-dashboard-column-grids-bloc-rows-image">
                    <!-- Image actuelle (visible au chargement) -->
                    <img 
                        src="/uploads/image/profil/<?= $user_one->photo ?>" 
                        alt="Photo actuelle"
                        class="admin-dashboard-column-grids-bloc-rows-image-img"
                        id="oldImage"
                    >
                    <!-- Nouvelle image (cachée au départ) -->
                    <img 
                        src="" 
                        class="admin-dashboard-column-grids-bloc-rows-image-img"
                        id="image"
                        style="display: none;">
                </div>
            </div>
            
            <div class="admin-dashboard-column-form-row">
                <button type="submit" class="admin-dashboard-column-form-row-btn" name="btn_profil">Modifier profil</button>
            </div>
        </form>
    </div>
</div>
