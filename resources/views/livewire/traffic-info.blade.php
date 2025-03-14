<?php
    include_once app_path('constants.php');
?>

<div class="container-fluid px-4">
    <h1 class="pt-4">Traffic Info</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Power BI</li>
    </ol>

    <!-- Google Map Container -->
    <div id="map" style="height: 500px; width: 100%;"></div>
</div>

<!-- Google Maps API -->
<script>
    function initMap() {
        var map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: 3.1390, lng: 101.6869 }, // Default: Kuala Lumpur
            zoom: 12
        });

        // Function to add a marker
        function addMarker(lat, lng) {
            new google.maps.Marker({
                position: { lat: lat, lng: lng },
                map: map
            });
        }

        // Example of adding a marker later (replace with actual data)
        setTimeout(() => {
            addMarker(3.1408, 101.6937); // Example: A location in KL
        }, 3000);
    }
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=<?= MAP_API_KEY ?>&callback=initMap" async defer></script>
