<div class="shoptop">
  <div class="shoptop-search">
    <h1 class="shoptop-search-title ">Vente <span class="shoptop-search-title-text">des pièces</span></h1>

    <form class="shoptop-search-top" method="GET">
        <input type="hidden" name="url" value="shop">
        <!-- Filtrer par categorie -->
        <select name="category" class="shoptop-search-top-select">
            <!-- <option value="" selected disabled>Selectionnez un catégorie</option> -->
            <option value="all" <?= isset($_GET['category']) && $_GET['category'] == 'all' ? 'selected' : '' ?>>Toutes les catégories</option>
            <?php foreach ($categories as $category) { ?>
            <option value="<?= $category->id ?>" <?= isset($_GET['category']) && $_GET['category'] == $category->id ? 'selected' : '' ?>><?= $category->nom ?></option>
            <?php } ?>
        </select>
        <!-- Filtrer un garage -->
        <select class="shoptop-search-top-select" name="garage">
                <option value="all" <?= isset($_GET['garage']) && $_GET['garage'] == 'all' ? 'selected' : '' ?>>Toutes les produits</option>
                <?php foreach ($user_garages as $garage) { ?>
                    <option value="<?= $garage->id ?>" <?= isset($_GET['garage']) && $_GET['garage'] == $garage->id ? 'selected' : '' ?>>Produit à : <?= $garage->location ?></option>
                <?php } ?>
        </select>
        <!-- Filtrer par prix -->
        <select class="shoptop-search-top-select" name="filtre">
            <option value="" disabled <?= empty($_GET['filtre']) ? 'selected' : '' ?>>Trier par</option>
            <option value="prix_croissant"  <?= ($_GET['filtre'] ?? '') === 'prix_croissant' ? 'selected' : '' ?>>Prix : croissant</option>
            <option value="prix_decroissant" <?= ($_GET['filtre'] ?? '') === 'prix_decroissant' ? 'selected' : '' ?>>Prix : décroissant</option>
            <option value="nom_alpha"   <?= ($_GET['filtre'] ?? '') === 'nom_alpha' ? 'selected' : '' ?>>Nom A → Z</option>
        </select>
        <button class="admin-dashboard-column-form-row-btn" name="search" value="1">Rechercher</button>
        <div class="shoptop-search-top-shop" id="cartShop" aria-label="Voir le panier">
            <i class="fas fa-shopping-cart"></i>
            <span class="shoptop-search-top-shop-nbr" id="cartCount"><?= $cartCount ?></span>
        </div>
    </form>
</div>

  <!-- Panier -->
  <aside id="cartSidebar" class="cart-sidebar" aria-hidden="true">
    <header class="cart-sidebar-header">
      <h3 class="cart-sidebar-header-title">Panier</h3>
      <button class="cart-sidebar-header-close" id="closeCart" aria-label="Fermer le panier">✕</button>
    </header>
    <!-- Affichage du panier -->
     <div id="cartItems" class="cart-items">

            <?php if (!empty($_SESSION["cart"])): ?>
                <?php foreach($_SESSION["cart"] as $item): ?>
                    <div class="cart-item">
                        <img src="../../uploads/image/shop/<?= $item["picture"] ?>" style="object-fit: contain;" width="100" height="100">
                        <div style="color: black;">
                            <?= $item["garage"] ?><br>
                            <strong><?= $item["title"] ?></strong><br>
                            Prix : <?= $item["price"] ?> Ar<br>
                            <!-- Affichage de la quantité disponible en stock -->
                            <p class="shoptop-shop-bloc-grid-fond-description-stock">
                                Stock disponible : <?= $item["quantite"] ?> unités
                            </p>
                            Quantité : 
                            <div class="chevron">
                                <!-- button left pour diminuer la quatiter -->
                                <a href="/?url=cart_dec&id=<?= $item['id'] ?>" class="chevron-left" ><</a>
                                    <?= $item["qty"] ?>
                                <!-- button right pour augmenter la quantiter -->
                                <a href="/?url=cart_inc&id=<?= $item['id'] ?>" class="chevron-right">></a>
                            </div>
                        </div>
                        <!-- button pour supprimer la produit -->
                        <a href="/?url=cart_remove&id=<?= $item['id'] ?>" class="checkout-page-form-btn" style="color: white;"><i class="fas fa-trash-alt"></i></a>
    
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="cart-sidebar-header-title">Votre panier est vide.</p>
            <?php endif; ?>
        </div>

       

    <div class="cart-footer">
      <div class="cart-footer-totals">
        <div>Sous-total :
                <strong>
                    <?php
                    $total = 0;
                    if (!empty($_SESSION["cart"])) {
                        foreach ($_SESSION["cart"] as $item) {
                            $total += $item["price"] * $item["qty"];
                        }
                    }
                    echo $total . " Ar";
                    ?>
                </strong>
            </div>
      </div>
      <!-- <div class="cart-actions">
        <a href="#checkout" class="cart-actions-commander">Commander</a>
        <button id="clearCart" class="cart-actions-vider">Vider</button>
      </div> -->
      <form action="/?url=clear_cart" method="post" class="cart-actions">
        <a href="/?url=checkout" class="cart-actions-commander">Passez à la confirmation</a>

        <button class="cart-actions-vider">Vider</button>
    </form>
    </div>
  </aside>
  
    <!-- Chaque catégorie affiche uniquement ses propres produits -->
    <div class="shoptop-shop">
        <div class="shoptop-shop-bloc">
                <div class="shoptop-shop-bloc-grid <?= count($produits) > 3 ? 'is-space-between' : '' ?>">

                        <?php if (!empty($produits)) :
                        foreach($produits as $p) : ?>
                            <div class="shoptop-shop-bloc-grid-fond scroll-anim">
                                <div class="shoptop-shop-bloc-grid-fond-image">
                                    <img src="/uploads/image/shop/<?= $p->picture ?>" alt="">
                                </div>

                                <div class="shoptop-shop-bloc-grid-fond-description">
                                    <?php if (isset($_GET['category'])) : ?>
                                    <p class="shoptop-shop-bloc-grid-fond-description-fixed admin-dashboard-column-grids-bloc-role"><?= isset($_GET['category']) ? '<i class="fas fa-map-marker-alt"></i> ' . $p->location : '' ?></p>
                                    <?php endif; ?>

                                    <?php if ($p->quantite == 0) : ?>
                                    <h2 class="shoptop-shop-bloc-grid-fond-description-titlePro" style='background: #98141fec;'><?= $p->nom ?></h2>
                                    <?php else : ?>
                                    <h2 class="shoptop-shop-bloc-grid-fond-description-titlePro"><?= $p->nom ?></h2>
                                    <?php endif; ?>
                                    
                                    
                                    <p class="shoptop-shop-bloc-grid-fond-description-text">
                                        <?= number_format($p->price, 0, ' ', ' ') ?> Ar
                                    </p><br><br>
                                    
                                    
                                    <!-- Le bouton devient gris, désactivé, et affiche “Déjà ajouté au panier” si le produit est déjà dans $_SESSION['cart'] -->
                                    <?php 
                                        $isInCart = isset($_SESSION["cart"][$p->id]);
                                    ?>
                                        <a  class="shoptop-shop-bloc-grid-fond-description-dark"
                                            href="/?url=voir_piece&id=<?= $p->id ?>">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    <?php if ($isInCart || $p->quantite == 0): ?>
                                        <!-- Déjà ajouté au panier -->
                                        <a class="shoptop-shop-bloc-grid-fond-description-info" 
                                        style="background: gray; pointer-events: none; cursor: not-allowed;">
                                            <i class="fas fa-shopping-cart"></i>
                                        </a>
                                    <?php else: ?>
                                        <!-- Ajouté au panier -->
                                        <a class="shoptop-shop-bloc-grid-fond-description-info" 
                                        href="/?url=add_to_cart&id=<?= $p->id ?>">
                                            <i class="fas fa-shopping-cart"></i>
                                        </a>
                                    <?php endif; ?>  
                                </div>
                            </div>
                        <?php endforeach; 
                        else : 
                        ?>
                        <br><br><br><br><br>
                        <br><br><br><br><br>
                            <h1 class="shoptop-search-title ">Y a aucun <span class="shoptop-search-title-text">pièces</span> dans ce garage</h1>
                        <br><br><br><br><br>
                        <br><br><br><br><br>
                        <?php endif; ?>

                        <?php if (!empty($noResultMessage)) : ?>
                            <br><br><br><br><br>
                            <br><br><br><br><br>
                            <br><br><br><br><br>
                        <h1 class="shoptop-search-title-text">
                            <?= htmlspecialchars($noResultMessage) ?>
                        </h1>
                            <br><br><br><br><br>
                            <br><br><br><br><br>
                            <br><br><br><br><br>
                            <br><br><br>
                    <?php endif; ?>
                </div>
        </div>
    </div>
</div>




















