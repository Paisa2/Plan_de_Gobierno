document.addEventListener('DOMContentLoaded', function () {
    // Inicializar Leaflet en Colcapirhua
   const map = L.map('map').setView([-17.3908473, -66.2385763], 15);


    // Capa estilo clara con calles visibles (Carto Light)
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; UNIDOS',
        subdomains: 'abcd',
        maxZoom: 19
    }).addTo(map);

    const redIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
        shadowSize: [41, 41]
    });


const marker = L.marker([-17.3908473, -66.2385763], {icon: redIcon, draggable:true}).addTo(map);

    function updateLatLng(latlng) {
        document.getElementById('latitud').value = latlng.lat.toFixed(7);
        document.getElementById('longitud').value = latlng.lng.toFixed(7);
    }

    marker.on('dragend', function(e) {
        updateLatLng(e.target.getLatLng());
    });

    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateLatLng(e.latlng);
    });

    updateLatLng(marker.getLatLng());

    const geocoderControl = L.Control.geocoder({
        defaultMarkGeocode: false,
        placeholder: 'Buscar dirección...',
        geocoder: L.Control.Geocoder.nominatim()
    })
    .on('markgeocode', function(e) {
        const latlng = e.geocode.center;
        map.setView(latlng, 18);
        marker.setLatLng(latlng);
        updateLatLng(latlng);
    })
    .addTo(map);

    // Estilo buscador para letras negras
    const geocoderInput = document.querySelector('.leaflet-control-geocoder-form input');
    if (geocoderInput) geocoderInput.style.color = '#000';
});