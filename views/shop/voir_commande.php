<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <!-- Retour à la liste des commandes -->
        <a href="/?url=commandes" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Voir les détails de la commande</p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        
        <!-- Affichage des détails de la commande -->
        <div class="admin-dashboard-column-grids">
            <div class="admin-dashboard-column-grids-bloc">
                <div class="admin-dashboard-column-grids-bloc-rows">
                    <div class="admin-dashboard-column-grids-bloc-rows-image">
                        <img src="/uploads/image/shop/<?= $commande->picture ?>" alt="<?= $commande->picture ?>" class="admin-dashboard-column-grids-bloc-rows-image-img" style="object-fit: contain;">
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows-info">
                        <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                            <span class="icon-dark"><i class="fas fa-wrench"></i> Photo du produit</span>
                        </h2>
                    </div>
                </div>
                <div class="admin-dashboard-column-grids-bloc-rows">
                    <div class="admin-dashboard-column-grids-bloc-rows-image">
                        <img src="/uploads/image/capture/<?= $commande->capture_paiement ?>" alt="<?= $commande->capture_paiement ?>" class="admin-dashboard-column-grids-bloc-rows-image-img" style="object-fit: contain;">
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows-info">
                        <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                            <span class="icon-dark"><i class="fas fa-coins"></i> Capture de paiement</span>
                        </h2>
                    </div>
                </div>
                <div class="admin-dashboard-column-grids-bloc-rows">
                    <div class="admin-dashboard-column-grids-bloc-rows-image">
                        <img src="/uploads/image/cin/<?= $commande->capture_cin ?>" alt="<?= $commande->capture_cin ?>" class="admin-dashboard-column-grids-bloc-rows-image-img" style="object-fit: contain;">
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows-info">
                        <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                            <span class="icon-dark"><i class="fas fa-address-card"></i> Capture CIN</span>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="admin-dashboard-column-grids-bloc">
                <!-- <div class="admin-dashboard-column-grid-bloc-garage">
                    <img src="/uploads/image/shop/<?= $commande->picture ?>" alt="" class="admin-dashboard-column-grid-bloc-garage-img">
                </div><br> -->
                <h1 class="admin-dashboard-column-grids-bloc-title">Produit :</h1>
                <span class="admin-dashboard-column-grids-bloc-role"> <?= $commande->produit_nom ?></span>
                <h1 class="admin-dashboard-column-grids-bloc-title">Quantité restant :</h1>
                <span class="admin-dashboard-column-grids-bloc-role"> <?= $commande->quantite_produit ?></span>
                <div class="admin-dashboard-column-form-row">
                    <h1 class="admin-dashboard-column-grids-bloc-title">Montant :</h1>
                    <span class="admin-dashboard-column-grids-bloc-email icon-dark"><i class="fas fa-money-bill-wave"></i> <?= number_format($commande->montant, 0, ' ', ' ') ?> Ar</span>
                    <h1 class="admin-dashboard-column-grids-bloc-title">Quantité :</h1>
                    <span class="admin-dashboard-column-grids-bloc-email"><i class="fas fa-cart-shopping"></i> <b><?= $commande->quantite ?></b></span>
                </div>
                <h1 class="admin-dashboard-column-grids-bloc-title">Nom :</h1>
                <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-user-circle"></i> <b><?= $commande->nom_client ?></b></span>
                <h1 class="admin-dashboard-column-grids-bloc-title">
                    <?php if ($commande->methode_paiement == 'telma') : ?>
                        <img src="/assets/img/paiement/mvola.png" class="checkout-page-form-flex-image" alt="Mvola">
                    <?php elseif ($commande->methode_paiement == 'orange') : ?>
                        <img src="/assets/img/paiement/orange.png" class="checkout-page-form-flex-image" alt="Orange Money">
                    <?php else : ?>
                        <img src="/assets/img/paiement/airtel.png" class="checkout-page-form-flex-image" alt="Airtel Money">
                    <?php endif; ?>

                    Numero :
                </h1>
                <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-phone"></i> <?= formatPhone($commande->numero) ?></span>
                <h1 class="admin-dashboard-column-grids-bloc-title">localisation du garage :</h1>
                <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-map-marker-alt"></i> <?= $commande->location ?></span>
                <h1 class="admin-dashboard-column-grids-bloc-title">Statut :</h1>
                <?php if ($commande->statut == 'confirmer') { ?>
                    <span class="admin-dashboard-column-grid-bloc-statut-actif">
                        <i class="fas fa-check-circle"></i> <?= $commande->statut ?>
                    </span>
                <?php } elseif ($commande->statut == 'en attente') { ?>
                    <span class="admin-dashboard-column-grids-bloc-statut-inactif">
                        <i class="fas fa-clock"></i> <?= $commande->statut ?>
                    </span>
                <?php } else { ?>
                    <span class="admin-dashboard-column-grids-bloc-statut-rupture">
                        <i class="fas fa-times"></i> <?= $commande->statut ?>
                    </span>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
