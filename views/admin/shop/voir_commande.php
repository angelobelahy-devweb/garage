<div class="admin-dashboard">
    <div class="admin-dashboard-column">
        <!-- Retour à la liste des commandes -->
        <a href="/?url=admin/shop" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Voir les détails de la commande</p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        
        <!-- Affichage des détails de la commande -->
        <div class="admin-dashboard-column-grids">
            <div class="admin-dashboard-column-grids-bloc">
                <div class="admin-dashboard-column-grids-bloc-rows">
                    <div class="admin-dashboard-column-grids-bloc-rows-image">
                        <img src="/uploads/image/capture/<?= $commande->capture_paiement ?>" alt="" class="admin-dashboard-column-grids-bloc-rows-image-img">
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows-info">
                        <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                            <span class="icon-dark"><i class="fas fa-coins"></i> Capture de paiement</span>
                        </h2>
                    </div>
                </div>
                <div class="admin-dashboard-column-grids-bloc-rows">
                    <div class="admin-dashboard-column-grids-bloc-rows-image">
                        <img src="/uploads/image/cin/<?= $commande->capture_cin ?>" alt="" class="admin-dashboard-column-grids-bloc-rows-image-img">
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-rows-info">
                        <h2 class="admin-dashboard-column-grids-bloc-rows-info-email">
                            <span class="icon-dark"><i class="fas fa-address-card"></i> Capture CIN</span>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="admin-dashboard-column-grids-bloc">
                <div class="admin-dashboard-column-grid-bloc-garage">
                    <img src="/uploads/image/shop/<?= $commande->picture ?>" alt="" class="admin-dashboard-column-grid-bloc-garage-img">
                </div><br>
                <h1 class="admin-dashboard-column-grids-bloc-title">Produit :</h1>
                <span class="admin-dashboard-column-grids-bloc-role"> <?= $commande->produit_nom ?></span>
                <h1 class="admin-dashboard-column-grids-bloc-title">Date de commande :</h1>
                <?php 
                    $mois = formatMois();
                    $date = date('d F Y', strtotime($commande->date_commande));
                ?>
                <span class="admin-dashboard-column-grids-bloc-role">
                            <i class="fas fa-calendar"></i> <?= str_replace(
                        array_keys($mois),
                        array_values($mois), $date
                        ) ?>
                </span>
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
                <h1 class="admin-dashboard-column-grids-bloc-title">Numero :</h1>
                <a href="tel:<?= $commande->numero ?>">
                    <span class="admin-dashboard-column-grids-bloc-role"><i class="fas fa-phone"></i> <?= formatPhone($commande->numero) ?></span>
                </a>
                <h1 class="admin-dashboard-column-grids-bloc-title">Localisation du garage :</h1>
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
                <form method="POST" class="admin-dashboard-column-grid-bloc-row">
                    <?php if (($commande->statut == 'en attente' || $commande->statut == 'annuler') && $commande->quantite_produit >= $commande->quantite) { ?>
                    <button type="submit" onclick="return confirm('Vous voulez confirmer ce commande ?')"  name="confirme_commande" class="admin-dashboard-column-grid-bloc-row-eye">
                        <i class="fas fa-check"></i>
                        Confirmer
                    </button>
                    <?php } ?>
                    <?php if ($commande->statut != 'annuler') { ?>
                    <button type="submit" name="annule_commande" onclick="return confirm('Vous voulez annuler ce commande ?')" class="admin-dashboard-column-grid-bloc-row-trash">
                        <i class="fas fa-trash-alt"></i>
                        Annuler
                    </button>
                    <?php } ?>
                </form>
            </div>
        </div>
    </div>
</div>
