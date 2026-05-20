<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <!-- GESTIONS DES UTILISATEURS -->
        <a href="/?url=admin/info_category" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Voir les détails d'un produits</p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <!-- Affichage des produits -->

            <div class="admin-dashboard-column-grids">
                <div class="admin-dashboard-column-grids-bloc">
                    <div class="admin-dashboard-column-grids-bloc-rows">
                        <div class="admin-dashboard-column-grids-bloc-rows-image">
                            <img src="/uploads/image/shop/<?= $produit->picture ?>" alt="" class="admin-dashboard-column-grids-bloc-rows-image-img" 
                            style="max-width: 100%;
                                max-height: 100%;
                                object-fit: contain;">
                        </div>
                        <div class="admin-dashboard-column-grids-bloc-rows-info">
                            <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                                <span class="icon-dark"><i class="fas fa-money-all-wave"></i></span>&nbsp;&nbsp;<?= $produit->nom ?>
                            </h2>
                        </div>
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows">
                        <div class="admin-dashboard-column-grids-bloc-rows-info">
                            <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                                <span class="icon-dark"><i class="fas fa-align-left"></i> Description :</span>
                            </h2>
                        </div>
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows">
                        <div class="admin-dashboard-column-grids-bloc-rows-info">
                            <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                                <?= $produit->description ?>
                            </h2>
                        </div>
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows">
                        <div class="admin-dashboard-column-grids-bloc-rows-info">
                            <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                                <span class="icon-dark"><i class="fas fa-tools"></i> Caractéristique :</span>
                            </h2>
                        </div>
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows">
                        <div class="admin-dashboard-column-grids-bloc-rows-info">
                            <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                                <?= $produit->caracteristique ?>
                            </h2>
                        </div>
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows">
                        <div class="admin-dashboard-column-grids-bloc-rows-info">
                            <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                                <span class="icon-dark"><i class="fas fa-check-circle"></i> Compatibilité :</span>
                            </h2>
                        </div>
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows">
                        <div class="admin-dashboard-column-grids-bloc-rows-info">
                            <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                                <?= nl2br($produit->compatibilite) ?>
                            </h2>
                        </div>
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows">
                        <div class="admin-dashboard-column-grids-bloc-rows-info">
                            <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                                <span class="icon-dark"><i class="fas fa-wrench"></i> Utilisation :</span>
                            </h2>
                        </div>
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows">
                        <div class="admin-dashboard-column-grids-bloc-rows-info">
                            <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                                <?= nl2br($produit->utilisation) ?>
                            </h2>
                        </div>
                    </div>
                    
                </div>
                <div class="admin-dashboard-column-grids-bloc">
                    <div class="admin-dashboard-column-grid-bloc-garage">
                        <img src="/uploads/image/garage/<?= $produit->image ?>" alt="<?= $produit->garage_nom ?>" class="admin-dashboard-column-grid-bloc-garage-img">
                    </div><br><br>
                    <h1 class="admin-dashboard-column-grids-bloc-title">
                        <span class="icon-dark">Nom du garage :</span>
                    </h1>
                    <p class="admin-dashboard-column-grids-bloc-role">
                        <i class="fas fa-car"></i>  <?= $produit->garage_nom ?>
                    </p>
                    <h1 class="admin-dashboard-column-grids-bloc-title">
                        <span class="icon-dark">Localisation :</span>
                    </h1>
                    <p class="admin-dashboard-column-grids-bloc-role">
                        <i class="fab fa-periscope"></i>  <?= $produit->location ?>
                    </p>
                    <h1 class="admin-dashboard-column-grids-bloc-title">
                        <span class="icon-dark">Nombre dispo :</span>
                    </h1>
                    <p class="admin-dashboard-column-grids-bloc-role">
                        <i class="fas fa-cart-shopping"></i>  <?= $produit->quantite ?>
                    </p>
                    <div class="admin-dashboard-column-form-row">
                        <h1 class="admin-dashboard-column-grids-bloc-title">
                            <span class="icon-dark">Prix :</span>
                        </h1>
                        <span class="admin-dashboard-column-grids-bloc-email">
                            <span class="icon-green"><i class="fas fa-money-bill-wave"></i></span>
                            <b><?= number_format($produit->price, 0, ' ', ' ') ?> Ar</b>
                        </span>
                        <h1 class="admin-dashboard-column-grids-bloc-title">
                            <span class="icon-dark">Etat :</span>
                        </h1>
                        <span class="admin-dashboard-column-grids-bloc-email">
                            <span class="icon-dark">
                                <?php if ($produit->etat == 'occasion') : ?>
                                <i class="fas fa-star-half-alt"></i>
                                <?php else : ?>
                                <i class="fas fa-star"></i>
                                <?php endif; ?>
                            </span>
                            <b><?= $produit->etat ?></b>
                        </span>
                    </div>
                    <h1 class="admin-dashboard-column-grids-bloc-title">
                        <span class="icon-dark">Catégorie :</span>
                    </h1>
                    <p class="admin-dashboard-column-grids-bloc-email">
                        <?= $produit->category_nom ?>
                    </p>
                    
                    <h1 class="admin-dashboard-column-grids-bloc-title">Action :</h1>
                    <form method="POST" action="/?url=admin/delete-produit" class="admin-dashboard-column-grid-bloc-row">
                        <a href="/?url=admin/modify-produit&id=<?= $produit->id ?>" class="admin-dashboard-column-grid-bloc-row-eye">
                            <i class="fas fa-edit"></i>
                        </a>
                        <input type="hidden" name="id" value="<?= (int)$produit->id ?>">
                        <button type="submit" onclick="return confirm('Vous voulez supprimer ce produit ?')" class="admin-dashboard-column-grid-bloc-row-trash">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
    </div>
</div>
