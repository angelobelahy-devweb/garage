
<section class="avi-container">
    <div class="avi-container-bloc">
        <form method="post" class="avi-container-bloc-card stagger stagger-right">
            <?php if (isset($error['full'])) { ?>
                <span class="equipes-form-error"><?= $error['full'] ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
            <?php } ?>
            <?php if (isset($error['succes'])) { ?>
                <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $error['succes'] ?></span>
            <?php } ?>
            <h1 class="propos-bloc-equipe">Appreciation</h1>
            <textarea name="message" id="message" placeholder="Message" class="page-login-textarea" value="<?= $_POST['message'] ?? '' ?>"></textarea>
            <select class="shoptop-search-top-select" name="star" id="">
                <option value="" selected disabled>
                    Choisir un nombre d'étoile
                </option>
                <option value="1">
                    ⭐                    
                </option>
                <option value="2">
                    ⭐⭐
                </option>
                <option value="3">
                    ⭐⭐⭐
                </option>
                <option value="4">
                    ⭐⭐⭐⭐
                </option>
                <option value="5">
                    ⭐⭐⭐⭐⭐
                </option>
            </select>

            <button id="send" class="avi-container-bloc-btn" type="submit">Envoyez</button>
        </form>
    </div>
</section>
