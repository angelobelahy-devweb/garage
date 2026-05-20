<?php
require_once ROOT . '/include/number.php';
require_once ROOT . '/app/models/user.php';
require_once ROOT . '/app/models/parameter.php';
require_once ROOT . '/app/models/admin/garage.php';
$nos_services = userListServiceType();
$info_site = userSelectInfoServiceClient();
$service_client = userSelectServiceClientInSite();
$garages = findGaragesAll();
$heures = footerTimeGarageAll();
?>
<footer class="footer">
    <ul class="footer-lists scroll-left">
        <li class="footer-lists-title">
            <h2 class="footer-lists-item-link">Nos Services</h2>
        </li>
        <?php foreach ($nos_services as $service) { ?>
        <li class="footer-lists-item">
            <a href="<?= $service->nom == 'Lavage' ? '/?url=garage/service&garage=1&service=1&chef=6' : '/?url=about' ?>" class="footer-lists-item-link"><?= $service->nom ?></a>
        </li>
        <?php } ?>
        <li class="footer-lists-item">
            <a href="/?url=shop" class="footer-lists-item-link">Vente de pièce</a>
        </li>
    </ul>
    <ul class="footer-lists scroll-left">
        <li class="footer-lists-title">
            <h2 class="footer-lists-item-link">Heure d'ouverture</h2>
        </li>
        <?php foreach ($heures as $heure) : ?> 
            <?php $heure_ouverture = date_create($heure->ouverture) ?>
            <?php $heure_fermeture = date_create($heure->fermeture) ?>         
        <li class="footer-lists-item">
            <span class="footer-lists-item-link">
                <b><?= ucfirst($heure->jour) ?> :</b> 
                <?= date_format($heure_ouverture, 'H') . 'h' . date_format($heure_ouverture, 'i') ?> - <?= date_format($heure_fermeture, 'H') . 'h' . date_format($heure_fermeture, 'i') ?>
            </span>
        </li>
        <?php endforeach; ?> 
    </ul>
    <ul class="footer-lists scroll-left">
        <li class="footer-lists-title">
            <h2 class="footer-lists-item-link">Navigation</h2>
        </li>
        <li class="footer-lists-item"><a href="/?url=accueil" class="footer-lists-item-link">Accueil</a></li>
        <li class="footer-lists-item"><a href="/?url=about" class="footer-lists-item-link">Garages</a></li>
        <li class="footer-lists-item"><a href="/?url=garage&garage=1" class="footer-lists-item-link">Services</a></li>
        <li class="footer-lists-item"><a href="/?url=avis-client" class="footer-lists-item-link">Avis clients</a></li>
        <li class="footer-lists-item"><a href="/?url=voir/astuces" class="footer-lists-item-link">Astuces</a></li>
    </ul>
    <ul class="footer-lists scroll-left">
        <li class="footer-lists-title">
            <h2 class="footer-lists-item-link">Contact</h2>
        </li>
        <?php if ($service_client != false) : ?>
        <li class="footer-lists-item">
            <a href="mailto:<?= $service_client->email ?>"  class="footer-lists-item-link">
                <i class="fas fa-envelope footer-color-icon"></i>&nbsp;
                <?= $service_client->email ?>
            </a></li>
        <li class="footer-lists-item">
            <a href="tel:<?= $service_client->phone ?>" class="footer-lists-item-link">
                <i class="fas fa-phone footer-color-icon"></i>&nbsp;
                <?= htmlspecialchars(formatPhone($service_client->phone)) ?>
            </a></li>
        <li class="footer-lists-item"><span class="footer-lists-item-link">
                <i class="fas fa-location-dot footer-color-icon"></i>&nbsp;
                <?= htmlspecialchars($info_site->location) ?></span></li>
        <?php endif; ?>
        
        <div class="footer-right">
            <a href="<?= htmlspecialchars($info_site->facebook) ?>" target="_blank" class="footer-right-icon">
                <i class="fa-brands fa-facebook-f"></i>
            </a>
            <a href="<?= htmlspecialchars($info_site->instagram) ?>" target="_blank" class="footer-right-icon">
                <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="<?= htmlspecialchars($info_site->whatsapp) ?>" target="_blank" class="footer-right-icon">
                <i class="fa-brands fa-whatsapp"></i>
            </a>
        </div>
    </ul>
    <ul class="footer-lists" id="footer-fixed">
        <li class="footer-lists-item">
            <a href="/" class="footer-lists-item-logo">
                <img src="/uploads/image/parameter/<?= $info_site->logo ?>" class="footer-lists-item-logo-image" alt="LOGO">
            </a>
        </li>
    </ul>
    <ul>
        <li class="mentions-legal">
            <span class="mentions-legal-item">
                &copy; <?= date('Y') ?>&nbsp;
                <span>An-Gnen Angelo</span> &nbsp; - &nbsp;
                <a href="/?url=mentions-legales" target="_blank" class="mentions-legal-item-link">
                    Mentions légales
                </a>
            </span>
        </li>
    </ul>
</footer>
    <!--Chef informations -->
     <?php if ($title == 'Garage') { ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                new Swiper('.mySwiper', {
                    loop: true,
                    autoplay: {
                        delay: 3000,
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.chefs-next-icon',
                        prevEl: '.chefs-prev-icon',
                    },
                });
            });
        </script>
        <!-- Pour scroller automatique vers le bas -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                if (<?php echo isset($error['full']) || isset($error['create']) ? 'true' : 'false'; ?>) {
                    document.getElementById("form_section").scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                }
            });
        </script>
        <!-- MAP -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const garages = <?= json_encode($garages); ?>;

            const map = L.map('map');

            // Fond de carte
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            
            const bounds = [];

            garages.forEach(garage => {
                const latLng = [garage.latitude, garage.longitude];

                bounds.push(latLng);

                L.marker(latLng)
                    .addTo(map)
                    .bindPopup(`
                        <strong>${garage.garage}</strong><br>
                        <i class="fas fa-map-marker-alt"></i> ${garage.location}<br>
                        <i class="fas fa-phone"></i> ${garage.phone}
                    `);
            });

            // Ajuste le zoom pour voir tous les garages
            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [50, 50] });
            }
        </script>
     <?php } ?>
    <!-- Pour scroller automatique vers le bas -->
    <?= $title == 'send message' 
        ? '
            <script src="/assets/js/upload_file.js" ></script>
            <script>
                const messages = document.getElementById("controller_messages");
                if (messages) {
                    messages.scrollTop = messages.scrollHeight;
                }
            </script>' 
        : '' 
    ?>

    <script src="/assets/js/swipper.js"></script>
    <script src="/assets/js/nav_actives.js"></script>
    <?php if ($title === 'shop') { ?>
        <script src="/assets/js/shop.js"></script>
    <?php } ?>

    <!-- scroll -->
    <?= $title !== 'connexion' && 
        $title !== 'inscription' && 
        $title !== 'create chef' && 
        $title !== 'create employe'&& 
        $title !== 'admin'&& 
        $title !== 'profil' &&
        $title !== 'Rendez-vous' &&
        $title !== 'Voir commande' &&
        $title !== 'Commande' &&
        $title !== 'voir piece' &&
        $title !== 'send message'
        ? '<script src="/assets/js/scroll_nav.js"></script>' : '' 
     ?>

    <?= $title == 'connexion' ? '<script src="/assets/js/password.js"></script>' : '' ?>
    <!-- Pour les images -->
    <?= $title == 'inscription' || 
        $title == 'profil' ||
        $title == 'checkout' ? 
        '<script src="/assets/js/file.js" defer></script>' : '' 
    ?>
    <script src="../assets/js/login.js" defer></script>

    <!-- Avis clients -->
     <?php if ($title == 'avis client') { ?>
        <!-- Carrousel -->
        <script>
            var swiper = new Swiper(".mySwiper", {
                slidesPerView: 3,
                spaceBetween: 30,
                loop: true,
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".next-icon",
                    prevEl: ".prev-icon",
                },
                breakpoints: {
                    0: {           // de 0px jusqu’à 499px
                        slidesPerView: 1
                    },
                    768: {        // à partir de 500px
                        slidesPerView: 2
                    },
                    998: {        // à partir de 500px
                        slidesPerView: 3
                    }
                }
            });
        </script>
     <?php } ?>
     <!-- Page d'accueil -->
     <?php if ($title == 'index') { ?>
        <!-- Carrousel -->
        <script>
            var swiper = new Swiper(".mySwiper", {
                slidesPerView: 3,
                spaceBetween: 30,
                loop: true,
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".next-icon",
                    prevEl: ".prev-icon",
                },
                breakpoints: {
                    0: {           // de 0px jusqu’à 499px
                        slidesPerView: 1
                    },
                    768: {        // à partir de 500px
                        slidesPerView: 2
                    },
                    998: {        // à partir de 500px
                        slidesPerView: 3
                    }
                }
            });
        </script>
        <!-- Song des moteur dans la page d'accueil -->
        <script>
            const moteur = document.getElementById("moteur");
            const play_moteur = document.getElementById("play_moteur");

            // Précharge le son
            const sonMoteur = new Audio("../assets/audio/moteur.mp3");
            sonMoteur.preload = "auto";
            // Se lance au chargement
            sonMoteur.currentTime = 0; // recommence le son à chaque clic
            sonMoteur.play();
            // Se lance au clique
            const play_btn = document.getElementById("play_btn");
            const pause_btn = document.getElementById("pause_btn");
            play_btn.style.display = "none";
            pause_btn.style.display = "initial";
            // if (sonMoteur.play() == play()) {
                
            // }
            // alert(test);
            setTimeout(() => {
                play_btn.style.display = "initial";
                pause_btn.style.display = "none";
            }, 10000);

            moteur.addEventListener("click", () => {
                sonMoteur.currentTime = 0; // recommence le son à chaque clic
                sonMoteur.play();
                play_btn.style.display = "none";
                pause_btn.style.display = "initial";
                setTimeout(() => {
                    play_btn.style.display = "initial";
                    pause_btn.style.display = "none";
                }, 10000);
            });

            play_moteur.addEventListener("click", () => {
                sonMoteur.currentTime = 0; // recommence le son à chaque clic
                sonMoteur.play();
                play_btn.style.display = "none";
                pause_btn.style.display = "initial";
                setTimeout(() => {
                    play_btn.style.display = "initial";
                    pause_btn.style.display = "none";
                }, 10000);
            });
        </script>
     <?php } ?>
    
     <!-- Message d'erreur -->
     <?php if (
            $title == 'contact' && !empty($errorMessage) ||
            $title == 'connexion' && isset($error['full']) ||
            $title == 'inscription' && isset($error['full']) ||
            $title == 'Garage' && isset($error['full']) ||
            // PROFIL
            $title == 'profil' && (isset($error['full_password']) || isset($error['full-profil'])|| isset($error['full'])) ||
            $title == 'checkout' && isset($error['full'])
        ) { ?>
        <script>
            // Précharge le son
            const sonError = new Audio("../assets/audio/_error.mp3");
            sonError.preload = "auto";
            // Se lance au chargement
            sonError.currentTime = 0; // recommence le son à chaque clic
            sonError.play();
        </script>
     <?php } ?>
     <!-- Message de succes -->
     <?php if (
            $title == 'contact' && !empty($successMessage) ||
            $title == 'Garage' && isset($error['create'])
        ) { ?>
        <script>
            // Précharge le son
            const sonSucces = new Audio("../assets/audio/_succes.mp3");
            sonSucces.preload = "auto";
            // Se lance au chargement
            sonSucces.currentTime = 0; // recommence le son à chaque clic
            sonSucces.play();
        </script>
     <?php } ?>

    <!-- AOS -->
    <script src="/assets/js/aos.js"></script>
    <script>
        AOS.init();
    </script>
        <!-- // Animation au scroll avec IntersectionObserver -->
    <script>
        const staggers = document.querySelectorAll(".stagger, .scroll-left, .scroll-right, .scroll-anim");

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // On calcule la position de l’élément
                    const index = [...staggers].indexOf(entry.target);
                    // Application du délai (stagger)
                    entry.target.style.transitionDelay = 0.15 + "s";
                    // Afficher l’élément
                    entry.target.classList.add("show");
                } else {
                    // Reset pour rejouer l’animation quand on revient
                    entry.target.classList.remove("show");
                    entry.target.style.transitionDelay = "0s";
                }
            });
        }, { threshold: 0.2 });
        staggers.forEach(el => observer.observe(el));
    </script>



</body>

</html>