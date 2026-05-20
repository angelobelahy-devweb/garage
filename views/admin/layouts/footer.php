    </main>

    <!-- SWIPPER -->
    <script src="/assets/js/swipper.js"></script>

    <!-- MESSAGE -->
    <?= $title == 'Admin Message' ? '
        <script src="/assets/js/upload_file.js" ></script>
        <script>
        // Pour scroller automatique vers le bas
            const messages = document.getElementById("controller_admin_mss");
            if (messages) {
                messages.scrollTop = messages.scrollHeight;
            }
        </script>
    ' : '' ?>

    <!-- AOS -->
    <script src="/assets/js/aos.js"></script>


    <?= $title == 'Admin Modifie User' || 
        $title == 'Admin Create User' || 
        $title == 'Admin add parameter' ||
        $title == 'Admin Modifier Garage' ||
        $title == 'Admin Add Garage' ||
        $title == 'Admin Modifier Chef' ||
        $title == 'Admin Create Chef' ||
        $title == 'Admin Ajouter Employee' ||
        $title == 'Admin Add Produit' ||
        $title == 'Admin Modifier Produit' ||
        $title == 'Admin Add Category' ||
        $title == 'Admin Modifier Employee'
        ? '<script src="/assets/js/file.js" defer></script> ' : '' ?>
        <!-- MAP -->
    <?php if ($title == 'Admin Add Garage') : ?>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const map = L.map('map').setView([-18.8792, 47.5079], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);

            let marker;

            map.on('click', e => {
                const { lat, lng } = e.latlng;

                // remplir lat / lng
                document.querySelector('[name="latitude"]').value = lat;
                document.querySelector('[name="longitude"]').value = lng;

                // marker
                if (marker) map.removeLayer(marker);
                marker = L.marker([lat, lng]).addTo(map);

                // reverse geocoding
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                    .then(r => r.json())
                    .then(d => {
                        const a = d.address || {};
                        document.querySelector('[name="location"]').value =
                            a.suburb || a.neighbourhood || a.quarter || 'Antananarivo';
                    });
            });
        </script>
    <?php endif; ?>

    <!-- REMPLACER LES TEXT TROP LONG -->
    <?= $title == 'Admin Avis' ? '<script src="/assets/js/longText.js" defer></script>' : '' ?>
    <!-- AOS -->
    <script>
        AOS.init();
    </script>
</body>
</html>