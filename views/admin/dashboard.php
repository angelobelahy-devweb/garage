

<div class="admin-dashboard">
    <!-- Statistique -->
    <div class="admin-dashboard-flex">
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-users"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $user_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total utilisateurs</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $admin_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total admin</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $chef_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total chefs</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-people-carry"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $employee_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total employée</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-warehouse"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $garage_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total garages</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-car-crash"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $service_count ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Total services</p>
            </div>
        </div>
        <div class="admin-dashboard-flex-between">
            <div class="admin-dashboard-flex-between-icon1">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="admin-dashboard-flex-between-column">
                <h1 class="admin-dashboard-flex-between-column-title"><?= $user_actif ?></h1>
                <p class="admin-dashboard-flex-between-column-info">Utilisateurs actif</p>
            </div>
        </div>
    </div>
    <div class="admin-dashboard-column">
        <!---- 
            GESTIONS DES UTILISATEURS 
        ---->
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des utilisateurs</h2>
            <a href="/?url=admin/creer-utilisateur" class="admin-dashboard-column-between-btn">
                <span class="admin-dashboard-column-between-btn-icon">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="admin-dashboard-column-between-btn-text">Ajouter un utilisateur</span>
            </a>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">3 derniers utilisateurs inscrit </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <!-- Utilisateurs -->
        <div class="admin-dashboard-column-grid">
            <!-- Utilisateur 1-->
                <?php foreach ($user_all_limit as $user) { ?>
            <div class="admin-dashboard-column-grid-bloc">
                <div class="admin-dashboard-column-grid-bloc-row">
                    <div class="admin-dashboard-column-grid-bloc-row-image">
                        <img src="/uploads/image/profil/<?= $user->photo ?>" alt="Profil" class="admin-dashboard-column-grid-bloc-row-image-img">
                    </div>
                    <div class="admin-dashboard-column-grid-bloc-row-info">
                        <h2 class="admin-dashboard-column-grid-bloc-row-info-name"><?= $user->firstname . ' ' . $user->lastname ?></h2>
                        <p class="admin-dashboard-column-grid-bloc-row-info-email"><?= $user->email ?></p>
                    </div>
                </div>
                <h1 class="admin-dashboard-column-grid-bloc-title">Rôle :</h1>
                <span class="admin-dashboard-column-grid-bloc-role"><?= $user->role_name ?></span>
                <h1 class="admin-dashboard-column-grid-bloc-title">Date d'ajout :</h1>
                <?php 
                    $mois = formatMois();
                    $date = date('d F Y', strtotime($user->createdAt));
                ?>
                <p class="admin-dashboard-column-grid-bloc-row-info-email">
                    <?= str_replace(
                        array_keys($mois),
                        array_values($mois), $date
                        ) ?>
                </p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <form method="POST" action="/?url=admin/delete-user" class="admin-dashboard-column-grid-bloc-row">
                    <a href="/?url=admin/voir-utilisateur&id=<?= $user->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-eye"></i> voir
                    </a>
                    <a href="/?url=admin/modifier-utilisateur&id=<?= $user->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-edit"></i> modifier
                    </a>
                    <input type="hidden" name="id" value="<?= (int)$user->id ?>">
                    <button type="submit" name="supprime_user" onclick="return confirm('Vous voulez supprimer cet utilisateur ?')" class="admin-dashboard-column-grid-bloc-row-trash">
                        <i class="fas fa-trash-alt"></i> supprimer
                    </button>
                </form>
            </div>
                <?php } ?>
        </div>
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
            <p class="admin-dashboard-column-row-text">Nos garage à Antananarivo </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <div class="admin-dashboard-column-grid">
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

        <!----
                GESTIONS DES VENTES 
            ---->
        <div class="admin-dashboard-column-between">
            <h2 class="admin-dashboard-column-between-text">Gestion des ventes des pieces</h2>
            <a href="/?url=admin/create/info_category" class="admin-dashboard-column-between-btn">
                <span class="admin-dashboard-column-between-btn-icon">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="admin-dashboard-column-between-btn-text">Ajouter un produit</span>
            </a>
        </div>
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Vente de piece à Antananarivo </p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <!-- Vente -->
        <div class="admin-dashboard-column-grid">
                <?php foreach ($produit_all_limit as $produit) { ?>
            <div class="admin-dashboard-column-grid-bloc" >
                <h1 class="admin-dashboard-column-grid-bloc-titles"><?= $produit->location ?></h1>
                
                <div class="admin-dashboard-column-grid-bloc-row">
                    <div class="admin-dashboard-column-grid-bloc-row-images">
                        <img src="/uploads/image/shop/<?= $produit->picture ?>" alt="" class="admin-dashboard-column-grid-bloc-row-images-img">
                    </div>
                    <div class="admin-dashboard-column-grid-bloc-row-info">
                        <h2 class="admin-dashboard-column-grid-bloc-row-info-name"><?= $produit->produit_nom ?></h2>
                    </div>
                </div>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <h1 class="admin-dashboard-column-grid-bloc-title">Statut :</h1>
                    <?php if ($produit->quantite == 0) { ?>
                        <span class="admin-dashboard-column-grid-bloc-statut-rupture">
                        <i class="fas fa-times-circle"></i> En <?= $produit->statut ?>
                        </span>
                    <?php } else { ?>
                        <span class="admin-dashboard-column-grids-bloc-statut-actif">
                            <i class="fas fa-check-circle"></i> En <?= $produit->statut ?>
                        </span>
                    <?php } ?>
                </div>
                <h1 class="admin-dashboard-column-grids-bloc-title">Catégorie :</h1>
                <p class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-wrench"></i> <?= $produit->category_nom ?></p>
                <h1 class="admin-dashboard-column-grid-bloc-title">Action :</h1>
                <div class="admin-dashboard-column-grid-bloc-row">
                    <a href="/?url=admin/voir-produit&id=<?= $produit->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-eye"></i>
                        voir
                    </a>
                    <a href="/?url=admin/modify-produit&id=<?= $produit->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-edit"></i>
                        modifier
                    </a>
                    <form method="POST" action="/?url=admin/delete-produit" class="admin-dashboard-column-grid-bloc-row">
                        <input type="hidden" name="id" value="<?= (int)$produit->id ?>">
                        <button type="submit" onclick="return confirm('Vous voulez supprimer ce produit ?')" class="admin-dashboard-column-grid-bloc-row-trash">
                            <i class="fas fa-trash-alt"></i>
                            supprimer
                        </button>
                    </form>
                </div>
                <br>
            </div>
                <?php } ?>
        </div>
    </div>
</div>