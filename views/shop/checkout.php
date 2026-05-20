<?php 
require_once ROOT . '/app/models/parameter.php';
$service_client = userSelectServiceClientInSite();
?>
<div class="checkout-page">
    <h1 class="checkout-page-title scroll-left">Validation de <span class="checkout-page-title-span">commande</span> </h1>
    <div class="checkout-page-items">
        <?php foreach($cart as $id => $item): ?>
            <div class="checkout-page-items-item scroll-anim">
                <img src="../../uploads/image/shop/<?= $item["picture"] ?>" alt="" style="object-fit: contain;" width="50" height="50">

                <strong class="checkout-page-items-item-strong"><?= $item["title"] ?></strong>
                <p class="checkout-page-items-item-para">Localisation : <?= $item["garage"] ?></p>
                <p class="checkout-page-items-item-para">Quantité : <?= $item["qty"] ?></p>
                <p class="checkout-page-items-item-para">Prix unitaire : <?= number_format($item["price"], 0, '', ' ') ?> Ar</p>
                <p class="checkout-page-items-item-para">Total : 
                    <span class="checkout-page-items-item-para-span"><?= number_format($total, 0, '', ' ') ?> Ar</span>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
    <h2 class="scroll-left">Total à payer : <span class="checkout-page-total"><?= number_format($total, 0, '', ' ') ?> Ar</span> </h2>
    <h2 class="scroll-anim">Numéro pour le paiement : <span class="checkout-page-total"><?= formatPhone($service_client->phone) ?></span> </h2>
    <h2 class="checkout-page-titre scroll-right">Formulaire de confirmation</h2>
    <?php if (isset($error['full'])): ?>
        <i class="form-invalid"><?= $error['full']; ?></i>
    <?php endif; ?>

    <form  method="post" enctype="multipart/form-data" class="checkout-page-form" style="box-shadow: 0 0.5rem 5px white">
        
        <div class="checkout-page-form-row">
            <div class="checkout-page-form-row-column scroll-left">
                <label><i class="fas fa-user-circle"></i> Entrez le nom du mobile money </label>
                <input type="text" name="nom" class="checkout-page-form-row-column-input" placeholder="Entrez le nom qui l'a envoyez" value="<?= isset($error['full']) ? $_POST['nom'] : '' ?>">
            </div>
            <div class="checkout-page-form-row-column scroll-right">
                <label><i class="fas fa-phone"></i> Entrez le numéro de téléphone du mobile money</label>
                <input type="text" name="numero" class="checkout-page-form-row-column-input" placeholder="Ex : 032 58 826 55" value="<?= isset($error['full']) ? $_POST['numero'] : '' ?>">
            </div>
        </div>

        <div class="checkout-page-form-row">
            <div class="checkout-page-form-row-column">
                <label class="scroll-left"><i class="fas fa-credit-card"></i> Choisir une méthode de paiement</label>
                <div class="checkout-page-form-flex scroll-left">
                    <input type="radio" name="methode_paiement" value="telma" id="telma"> 
                    <label for="telma" class="checkout-page-form-flex-text">MVola</l>  
                    <img src="/assets/img/paiement/mvola.png" class="checkout-page-form-flex-image" alt="Mvola">
                </div>
                <div class="checkout-page-form-flex scroll-right">
                    <input type="radio" name="methode_paiement" value="orange" id="orange"> 
                    <label for="orange" class="checkout-page-form-flex-text">Orange Money</label>  
                    <img src="/assets/img/paiement/orange.png" class="checkout-page-form-flex-image" alt="Orange Money">
                </div>
                <div class="checkout-page-form-flex scroll-left">
                    <input type="radio" name="methode_paiement" value="airtel" id="airtel"> 
                    <label for="airtel" class="checkout-page-form-flex-text">Airtel Money</label>  
                    <img src="/assets/img/paiement/airtel.png" class="checkout-page-form-flex-image" alt="Airtel Money">
                </div>
            </div>
        </div>
        <div class="checkout-page-form-row">
            <div class="checkout-page-form-row-column">
                <span class="scroll-anim"><i class="far fa-file-image"></i> (jpg/png/jpeg) Selectionnez les captures du : </span>
            </div>
        </div>

        <!-- Nouvelle image (cachée au départ) -->
        <div class="admin-dashboard-column-form-row" style="display: flex; align-items: center; justify-content: start; flex-wrap: wrap;">
            <label for="capture" class="capture-content scroll-anim">
                <input type="file" name="capture" onchange="changeImage(event);" id="capture" class="checkout-page-form-row-column-input" hidden>
                <span class="capture-content-text">
                    <div class="checkout-page-form-row-column">
                        <span class="scroll-anim"><i class="fas fa-money-bill-wave"></i> Paiement </span>
                    </div>
                </span>
                <img 
                    src="" 
                    class="admin-dashboard-column-grids-bloc-rows-image-img"
                    id="image"
                    style="display: none;">
            </label>
            <label for="cin" class="capture-content scroll-right">
                        <input type="file" name="cin" onchange="changeImage1(event);" id="cin" class="checkout-page-form-row-column-input" hidden>
                <span class="capture-content-text">
                    <div class="checkout-page-form-flex scroll-anim">
                    <img src="/assets/img/paiement/cin.jpg" class="checkout-page-form-flex-image" alt="CIN">
                    <span class="checkout-page-form-flex-text">CIN</span>  
                </div> 
                </span>
                <img 
                    src="" 
                    class="admin-dashboard-column-grids-bloc-rows-image-img"
                    id="image1"
                    style="display: none;">
            </label>
        </div>
        <button type="submit" class="checkout-page-form-btn scroll-left">Valider la commande</button>
    </form>

</div>

