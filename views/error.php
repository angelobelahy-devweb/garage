<?php
require_once ROOT . '/app/models/parameter.php';

$info_site = userSelectInfoServiceClient();

?>
<div class="page_error">
       <a href="/?url=accueil">
              <img class="error_image" src="/uploads/image/parameter/<?= $info_site->logo ?>" alt="Logo">
       </a>
<h1 class="page_error-titles"><span class="page_error-titles-text">Erreur 404 <br></span>page introuvable</h1>
</div>