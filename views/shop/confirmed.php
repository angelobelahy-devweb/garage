<?php if (isset($_SESSION['success'])) { ?>
<div class="pages" style="padding: 40px; text-align:center;">
    <h1 class="home-titles-text">✅ <?= $_SESSION['success'] ?> ✅</h1><br>
    <p>Merci pour votre commande. Nous la traiterons dans les plus brefs délais.</p><br>
    <a href="/?url=shop" class="main-connexion-bloc-form-btn">Retour à la boutique</a>
</div>

<script>
    alert("Votre commande a bien été confirmée !");
</script>
<?php } else { ?>
    <div class="pages" style="padding: 40px; text-align:center;">
        <h1 class="home-titles-text">❌ Y a aucun commande ❌</h1><br>
        <a href="/?url=shop" class="main-connexion-bloc-form-btn">Retour à la boutique</a>
    </div>
<?php } ?>

