

<!-- Header -->
<div class="chefs swiper mySwiper">
    <div class="swiper-wrapper">
        <div class="chefs-content swiper-slide">
            <div class="chefs-content-image">
                <img src="/assets/img/voiture/depannage.JPG" alt="Service" class="chefs-content-image-img">
            </div>
            <div class="chefs-content-text">
                <h1 class="chefs-content-text-title scroll-anim">Service <?= $service_one->nom_service ?></h1>
                <p class="chefs-content-text-para stagger stagger-right"><i class="fas fa-wrench"></i>
                    <?= $service_one->description_item ?>
                </p>
            </div>
        </div>
        <div class="chefs-content swiper-slide">
            <div class="chefs-content-image">
                <img src="/assets/img/voiture/lavage.jpg" alt="" class="chefs-content-image-img">
            </div>
            <div class="chefs-content-text">
                <h1 class="chefs-content-text-title scroll-anim">Contact du garage</h1>
                <p class="chefs-content-text-para stagger stagger-right"><i class="fas fa-phone"></i> <?= formatPhone($g->phone) ?></p>
            </div>
        </div>
        <div class="chefs-content swiper-slide ">
            <div class="chefs-content-image">
                <img src="/assets/img/voiture/mecanique.jpg" alt="" class="chefs-content-image-img">
            </div>
            <div class="chefs-content-text">
                <h1 class="chefs-content-text-title scroll-anim">Localisation du garage</h1>
                <p class="chefs-content-text-para stagger stagger-right"><i class="fas fa-map-marker-alt"></i> <?= $g->location ?></p>
            </div>
        </div>
    </div>
    <div class="chefs-next-icon">
        <i class="fas fa-arrow-right"></i>
    </div>
    <div class="chefs-prev-icon">
        <i class="fas fa-arrow-left"></i>
    </div>
</div>
<!-- Chef -->
<section class="chef">
    <h2 class="propos-bloc-equipe scroll-anim">Informations du Chef d'Équipe</h2>
    <br>
    <div class="chef-card">
        <img src="../../uploads/image/chef/<?= $chef_one->photo ?>" class="chef-card-image stagger stagger-left" alt="Chef d'équipe">
        <div class="chef-card-content">
            <h3 class="chef-card-content-name scroll-anim" id="nomChef"><?= $chef_one->firstname . ' ' . $chef_one->lastname ?></h3>
            <p class="chef-card-content-info stagger stagger-right">
                <strong class="propos-bloc-grid-fond-description-titlePro">
                    <i class="fas fa-user"></i> Statut 
                </strong> 
                <span id="ageChef"><?= $chef_one->statut ?></span>
            </p>
            <p class="chef-card-content-info stagger stagger-right">
                <strong class="propos-bloc-grid-fond-description-titlePro">
                    <i class="fas fa-envelope"></i> Mail 
                </strong> 
                <span id="ageChef"><?= $chef_one->email ?></span>
            </p>
            <p class="chef-card-content-info stagger stagger-right">
                <strong class="propos-bloc-grid-fond-description-titlePro">
                    <i class="fas fa-phone"></i> Téléphone 
                </strong> 
                <span id="ageChef"><?= formatPhone($chef_one->phone) ?></span>
            </p>
        </div>
    </div>
    <div class="chef-logo stagger stagger-right">
        <img src="../assets/img/cle-turn.png" class="chef-logo-image" alt="des clés">
    </div>
</section>
<!-- Les employées -->
<div class="propos" id="about">
    <div class="propos-bloc">
        <h2 class="propos-bloc-equipe scroll-anim">Équipe supervisée</h2>
        <div class="propos-bloc-grid <?= count($employee) >= 3 ? 'is-space-between' : '' ?>">
            <?php if (!empty($employee)) : ?>
                <?php foreach ($employee as $employe) : ?>
            <div class="propos-bloc-grid-fond stagger stagger-right">
                <div class="propos-bloc-grid-fond-image">
                    <img src="/uploads/image/employee/<?= $employe->photo ?>" alt="">
                </div>
                <div class="propos-bloc-grid-fond-description">
                    <h2 class="propos-bloc-grid-fond-description-titlePro"><i class="fas fa-truck-monster"></i>
                        <?= htmlspecialchars($employe->employe_firstname) ?></h2>
                    <p class="propos-bloc-grid-fond-description-text">
                        <?= htmlspecialchars($employe->service) ?>
                    </p>
                </div>
            </div>
                <?php endforeach; ?>
            <?php else : ?>
                <h1>Aucun employé disponible</h1>
            <?php endif; ?>
            
        </div>
    </div>
</div>
<!-- Nos astuces -->
<div class="container">
    <div class="why" id="about">
        <div class="why-bloc">
            <h2 class="why-bloc-equipe stagger stagger-left">Nos astuces :</h2>
            <div class="why-bloc-grid">
                <div class="why-bloc-grid-fond scroll-anim">
                    <div class="why-bloc-grid-fond-image">
                        <img src="../assets/img/services/astuces.JPG" alt="<?= $service_one->nom_service ?>">
                    </div>
                    <div class="why-bloc-grid-fond-description">
                        <h2 class="why-bloc-grid-fond-description-titlePro"><i class="fas fa-car"></i>
                            Automobile</h2> <br><br><br>
                        <a class="home-bloc-grid-fond-description-info" href="/?url=voir/astuces"><i class="fas fa-eye"></i> Voir</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- HEURE DE DISPONIBILITE -->
<div class="disponibilite">
    <div class="disponibilite-content scroll-anim">
        <h1 class="disponibilite-content-title"><i class="fas fa-clock"></i> HEURE D'OUVERTURE</h1>
        <?php if (empty($heures)) : ?>  
            <div class="disponibilite-content-column-row">
                <h4 class="disponibilite-content-column-row-left">Ce garage n'est pas encore dispo</h4>
            </div>
        <?php endif; ?>  
        <div class="disponibilite-content-column">
            <?php foreach ($heures as $heure) : ?>         
            <div class="disponibilite-content-column-row">
                <h2 class="disponibilite-content-column-row-left"><?= ucfirst($heure->jour) ?></h2>
                <div class="disponibilite-content-column-row-right">
                    <?php $heure_ouverture = date_create($heure->ouverture) ?>
                    <?php $heure_fermeture = date_create($heure->fermeture) ?>
                    <span class="disponibilite-content-column-row-right-heure">
                        <?= date_format($heure_ouverture, 'H') . 'h' . date_format($heure_ouverture, 'i') ?>
                    </span> 
                    <span class="disponibilite-content-column-row-right-heure">à <?= date_format($heure_fermeture, 'H') . 'h' . date_format($heure_fermeture, 'i') ?></span> 
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div><br>
    <div class="disponibilite-content scroll-anim">
        <h1 class="disponibilite-content-title"><i class="fas fa-car-crash"></i> RENDEZ-VOUS :</h1>
        <div class="disponibilite-content-column">
            <?php foreach ($nbr_reservations as $r) : ?>         
            <div class="disponibilite-content-column-row">
                <h4 class="disponibilite-content-column-row-left"><i class="fas fa-map-marker-alt"></i> <?= $r->location ?></h4>
                <div class="disponibilite-content-column-row-right">
                    <span class="disponibilite-content-column-row-right-heure">
                        <i class="fas fa-clipboard"></i> <?= $r->total_reservations ?>
                    </span>  
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div><br>
    <img src="../assets/img/btn-cle.png" class="chef-logo-turn" alt="cle" width="200">
</div>
<?php if (!empty($heures)) : ?> 
<!-- Page de service pour les mécaniciens -->
<div class="pageServices" id="form_section">
    <div class="pageServices-info stagger stagger-right">
        <!-- TARIFS -->
        <section class="pageServices-info-pricing">
            <h2 class="pageServices-info-pricing-title">Tarifs :</h2>
            <?php foreach ($groupe_services as $gs) { ?>    
            <p class="pageServices-info-pricing-price">
                à partir de 
                    <span class="pageServices-info-pricing-price-span">
                        <?= number_format($gs->prix, 0, ' ', ' ') ?>
                    </span>
                Ar
            </p>
            <?php } ?>
        </section>
    </div>
    <div class="pageServices-top">
        <img src="../assets/img/rdv.png" alt="mecano" class="pageServices-top-mecano">
        <h1 class="pageServices-top-title">Demander un rendez-vous!</h1>
        <h2 class="chefs-content-text-para stagger stagger-right"><i class="fas fa-wrench"></i> Service <?= $service_one->nom_service ?></h2>
        <p class="chefs-content-text-para stagger stagger-right"><i class="fas fa-map-marker-alt"></i> <?= $g->location ?></p>
        <?php if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) { ?>
            <p class="pageServices-top-para">Veuillez vous connectez pour pouvoir demander un rendez-vous</p>
            <div class="btn-fixed">
                <!-- <img class="btn-fixed-img" src="/assets/img/btn-car.png" alt="car"> -->
                <a href="/?url=login" type="submit" class="pageServices-top-form-btn">Se connecter</a>
            </div>
            <!-- <a href="/?url=login" type="submit" class="pageServices-top-form-btn">Se connecter</a> -->
        <?php } else { ?>
            <?php foreach ($formulaires as $service) : ?>
                <?php if ($service->nom == 'Lavage') { ?>
                    <!-- LAVAGE PROFESSIONNEL -->
                    <form method="post" class="pageServices-top-form">
                        <?php if (isset($error['full'])): ?>
                            <span class="equipes-form-error"><?= $error['full']; ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
                        <?php endif; ?>
                        <?php if (isset($error['create'])) { ?>
                            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $error['create'] ?></span>
                        <?php } ?>
                        <div class="pageServices-top-form-flex">
                            <input type="date" name="dates" id="dates" value="<?= isset($_POST['dates']) ? htmlspecialchars($_POST['dates']) : '' ?>" placeholder="Date*" class="page-login-input stagger stagger-left">
                            <input type="time" name="times" id="times" value="<?= isset($_POST['times']) ? htmlspecialchars($_POST['times']) : '' ?>" placeholder="Heure*" class="page-login-input stagger stagger-right">
                        </div>
                        <select name="type_service" id="" class="admin-dashboard-column-form-row-select stagger stagger-left">
                            <option value="" selected disabled>Type de lavage</option>
                            <?php foreach ($services as $service) : ?>
                            <option value="<?= $service->id_item ?>"><?= $service->nom_item ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="pageServices-top-form-flex">
                            <input type="text" name="modeles" value="<?= $_POST['modeles'] ?? '' ?>" placeholder="Marque ou plaque ou Modèle du voiture *" class="page-login-input stagger stagger-right">
                        </div>
                        <div class="btn-fixed">
                            <button type="submit" name="lavage-btn" id="lavage_btn" class="pageServices-top-form-btn stagger stagger-right">Confirmer le rendez-vous</button>
                        </div>
                    </form>
                <?php } elseif ($service->nom == 'Mécanique') { ?>
                    <!-- REPARATION MECANIQUE -->
                    <form method="post" class="pageServices-top-form">
                        <?php if (isset($error['full'])): ?>
                            <span class="equipes-form-error"><?= $error['full']; ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
                        <?php endif; ?>
                        <?php if (isset($error['create'])) { ?>
                            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $error['create'] ?></span>
                        <?php } ?>
                        <div class="pageServices-top-form-flex">
                            <input type="date" name="dates" id="dates" value="<?= isset($_POST['dates']) ? htmlspecialchars($_POST['dates']) : '' ?>" placeholder="Date*" class="page-login-input stagger stagger-left">
                            <input type="time" name="times" id="times" value="<?= isset($_POST['times']) ? htmlspecialchars($_POST['times']) : '' ?>" placeholder="Heure*" class="page-login-input stagger stagger-right">
                        </div>
                        <div class="pageServices-top-form-flex">
                            <input type="text" name="modeles" id="tel" value="<?= $_POST['modeles'] ?? '' ?>" placeholder="Marque ou plaque ou Modèle du voiture *" class="page-login-input stagger stagger-right">
                        </div>
                        <textarea name="messages" id="message" placeholder="Dis moi le problème de votre véhicule"
                            class="page-login-textarea stagger stagger-left"><?= $_POST['messages'] ?? '' ?></textarea>
                        <div class="btn-fixed">
                            <!-- <img class="btn-fixed-img" src="/assets/img/btn-car.png" alt="car" width="50"> -->
                            <button type="submit" name="mecanique-btn" class="pageServices-top-form-btn scroll-anim">Confirmer le rendez-vous</button>
                        </div>
                    </form>
                <?php } elseif ($service->nom == 'Dépannage') { ?>
                    <!-- DEPANNAGE A DOMICILE -->
                    <form method="post" class="pageServices-top-form ">
                        <?php if (isset($error['full'])): ?>
                            <span class="equipes-form-error"><?= $error['full']; ?>&nbsp;&nbsp;<i class="fas fa-exclamation"></i></span>
                        <?php endif; ?>
                        <?php if (isset($error['create'])) { ?>
                            <span class="equipes-form-succes"><i class="fas fa-check-circle"></i>&nbsp;&nbsp;<?= $error['create'] ?></span>
                        <?php } ?>
                        <div class="pageServices-top-form-flex ">
                            <input type="date" name="dates" id="dates" value="<?= isset($_POST['dates']) ? htmlspecialchars($_POST['dates']) : '' ?>" placeholder="Date*" class="page-login-input stagger stagger-left">
                            <input type="time" name="times" id="times" value="<?= isset($_POST['times']) ? htmlspecialchars($_POST['times']) : '' ?>" placeholder="Heure*" class="page-login-input stagger stagger-right">
                        </div>
                        <div class="pageServices-top-form-flex">
                            <input type="number" name="distances" id="distance" min="1" value="<?= $_POST['distances'] ?? '' ?>" placeholder="Distance approximitive (km) *" class="page-login-input stagger stagger-left">
                            <input type="text" name="adresses" id="adresse" placeholder="Commune, Quartier, Adresse*" value="<?= $_POST['adresses'] ?? '' ?>" class="page-login-input stagger stagger-right">
                        </div>
                        <select name="type_service" id="" class="admin-dashboard-column-form-row-select">
                            <option value="" selected disabled>Type de panne</option>
                            <?php foreach ($services as $service) : ?>
                            <option value="<?= $service->id_item ?>"><?= $service->nom_item ?></option>
                            <?php endforeach; ?>

                        </select>
                        <textarea name="messages" id="messages" placeholder="Dis moi le problème de votre véhicule"
                            class="page-login-textarea scroll-anim"><?= $_POST['messages'] ?? '' ?></textarea>
                        <div class="btn-fixed">
                            <!-- <img class="btn-fixed-img" src="/assets/img/btn-car.png" alt="car" width="50"> -->
                            <button type="submit" name="depannage-btn" class="pageServices-top-form-btn stagger stagger-right">Demandez un dépanneur</button>
                        </div>
                    </form>
                <?php } ?>
            <?php endforeach; ?>
        <?php } ?>
    </div>
</div>
<?php endif; ?> 
<div class="leaflet">
    <div class="leaflet-content">
        <!-- CONTACT -->
        <div class="leaflet-content-contact">
            <h1 class="chefs-content-text-title scroll-anim">Localisation</h1>
            <a href="mailto:<?= $sc->email ?>"  class="footer-lists-item-link">
                <i class="fas fa-envelope footer-color-icon"></i>&nbsp;
                <?= $sc->email ?>
            </a>
            <a href="tel:<?= $sc->phone ?>" class="footer-lists-item-link">
                <i class="fas fa-phone footer-color-icon"></i>&nbsp;
                <?= htmlspecialchars(formatPhone($sc->phone)) ?>
            </a>
            <a href="#" class="footer-lists-item-link">
                <i class="fas fa-location-dot footer-color-icon"></i>&nbsp;
                <?= htmlspecialchars($is->location) ?>
            </a>
        </div>
        <!-- MAP -->
        <div id="map" class="leaflet-content-map"></div>
    </div>
</div>
