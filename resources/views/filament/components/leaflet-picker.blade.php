{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div
    x-data="leafletPicker()"
    x-init="init()"
    wire:ignore
>

    <div id="map" style="height:500px;border-radius:10px;"></div>

</div>

<script>
function leafletPicker() {

    return {

        map:null,
        marker:null,

        init() {

            const latInput=document.querySelector('input[name="data.latitude"]');
            const lngInput=document.querySelector('input[name="data.longitude"]');

            let lat=-6.8976;
            let lng=112.0649;

            if(latInput.value && lngInput.value){

                lat=parseFloat(latInput.value);
                lng=parseFloat(lngInput.value);

            }

            this.map=L.map('map').setView([lat,lng],13);

            L.tileLayer(
                'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                {
                    maxZoom:19,
                    attribution:'© OpenStreetMap'
                }
            ).addTo(this.map);

            this.marker=L.marker([lat,lng],{

                draggable:true

            }).addTo(this.map);

            this.map.on('click',(e)=>{

                this.marker.setLatLng(e.latlng);

                latInput.value=e.latlng.lat;
                lngInput.value=e.latlng.lng;

                latInput.dispatchEvent(new Event('input'));
                lngInput.dispatchEvent(new Event('input'));

            });

            this.marker.on('dragend',()=>{

                const pos=this.marker.getLatLng();

                latInput.value=pos.lat;
                lngInput.value=pos.lng;

                latInput.dispatchEvent(new Event('input'));
                lngInput.dispatchEvent(new Event('input'));

            });

        }

    }

}
</script>
</body>
</html> --}}











{{-- <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Leaflet Test</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        #map {
            height: 600px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div wire:ignore>
    <div
        id="leaflet-map"
        style="width: 100%; height: 500px; border-radius: 10px;">
    </div>
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('livewire:navigated', initializeLeaflet);
            document.addEventListener('livewire:initialized', initializeLeaflet);

            function initializeLeaflet() {

                // Jangan buat map dua kali
                if (window.leafletMap) {
                    return;
                }

                const map = L.map('leaflet-map').setView([-6.8976,112.0649],13);

                window.leafletMap = map;

                L.tileLayer(
                    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                    {
                        maxZoom:19,
                        attribution:'© OpenStreetMap'
                    }
                ).addTo(map);

                let marker = L.marker([-6.8976,112.0649],{
                    draggable:true
                }).addTo(map);

                map.on('click',function(e){

                    marker.setLatLng(e.latlng);

                    document.querySelector('input[name="data.latitude"]').value=e.latlng.lat;

                    document.querySelector('input[name="data.longitude"]').value=e.latlng.lng;

                    document.querySelector('input[name="data.latitude"]').dispatchEvent(new Event('input'));

                    document.querySelector('input[name="data.longitude"]').dispatchEvent(new Event('input'));

                });

                marker.on('dragend',function(){

                    const pos=marker.getLatLng();

                    document.querySelector('input[name="data.latitude"]').value=pos.lat;

                    document.querySelector('input[name="data.longitude"]').value=pos.lng;

                    document.querySelector('input[name="data.latitude"]').dispatchEvent(new Event('input'));

                    document.querySelector('input[name="data.longitude"]').dispatchEvent(new Event('input'));

                });

            }
        </script>
    @endpush
@endonce
</body>
</html> --}}


















{{-- <div wire:ignore>

    <div
        id="leaflet-map"
        style="height:500px;border-radius:10px;">
    </div>

</div>

<script>

setTimeout(function(){

    if(window.leafletInitialized){
        return;
    }

    window.leafletInitialized=true;

    const map=L.map('leaflet-map').setView([-6.8976,112.0649],13);

    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom:19,
            attribution:'© OpenStreetMap'
        }
    ).addTo(map);

    L.marker([-6.8976,112.0649]).addTo(map);

},300);

</script> --}}







{{-- <link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<div id="map" style="height:500px"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const map = L.map('map').setView([-6.8976,112.0649],13);

    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution:'© OpenStreetMap'
        }
    ).addTo(map);

    L.marker([-6.8976,112.0649]).addTo(map);

});
</script> --}}








<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
{{-- fitur search di peta --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css"/>
{{-- end fitur search di peta --}}
<style>
    /* Background kotak pencarian */
    .leaflet-control-geocoder-form input {
        color: #000 !important;
        background-color: #fff !important;
    }

    /* Placeholder */
    .leaflet-control-geocoder-form input::placeholder {
        color: #6b7280 !important;
    }

    /* Dropdown hasil pencarian */
    .leaflet-control-geocoder-alternatives {
        background: #fff !important;
        color: #000 !important;
    }

    .leaflet-control-geocoder-alternatives li {
        color: #000 !important;
    }

    .leaflet-control-geocoder-alternatives li:hover {
        background: #f3f4f6 !important;
    }
    /* 1. Paksa container utama peta berada di lapisan bawah (z-index rendah) */
    #map {
        position: relative;
        z-index: 1 !important; /* Menurunkan kasta peta di bawah topbar Filament */
    }

    /* 2. Turunkan juga z-index semua komponen kontrol internal Leaflet */
    .leaflet-pane {
        z-index: 1 !important;
    }
    
    .leaflet-top, 
    .leaflet-bottom {
        z-index: 2 !important; /* Tetap di atas peta, tapi di bawah navbar browser */
    }

    .leaflet-control-geocoder {
        z-index: 2 !important;
    }
</style>

<div id="map" style="height:500px" wire:ignore></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
{{-- fitur search di peta --}}
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
{{-- end fitur search di peta --}}

<script>
    setTimeout(function(){
        const mapContainer = document.getElementById('map');

        // PERUBAHAN 2: Ganti window.mapInitialized dengan pengecekan ID bawaan Leaflet (_leaflet_id)
        // Ini jauh lebih aman untuk single-page-app milik Filament agar peta tidak nge-blank saat pindah halaman
        if (!mapContainer || mapContainer._leaflet_id) return;

        const latInput = document.getElementById('form.latitude');
        const lngInput = document.getElementById('form.longitude');

        let lat = -6.8976; // Koordinat default Tuban
        let lng = 112.0649;

        if(latInput?.value && lngInput?.value){
            lat = parseFloat(latInput.value);
            lng = parseFloat(lngInput.value);
        }

        const map = L.map('map').setView([lat, lng], 13);
        // fitur search di peta
        const geocoder = L.Control.geocoder({
            defaultMarkGeocode: false
        })

        .on('markgeocode', function (e) {
            const center = e.geocode.center;
            map.setView(center, 17);
            marker.setLatLng(center);

            latInput.value = center.lat.toFixed(6);
            lngInput.value = center.lng.toFixed(6);

            latInput.dispatchEvent(new Event('input', { bubbles: true }));
            lngInput.dispatchEvent(new Event('input', { bubbles: true }));
        })
        .addTo(map);
        // end fitur search di peta

        L.tileLayer(
            'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                attribution: '© OpenStreetMap'
            }
        ).addTo(map);

        const marker = L.marker([lat, lng], {
            draggable: true
        }).addTo(map);

        map.on('click', function (e) {
            marker.setLatLng(e.latlng);

            latInput.value = e.latlng.lat.toFixed(6);
            lngInput.value = e.latlng.lng.toFixed(6);

            latInput.dispatchEvent(new Event('input', { bubbles: true }));
            lngInput.dispatchEvent(new Event('input', { bubbles: true }));
        });

        marker.on('dragend', function () {
            const pos = marker.getLatLng();

            latInput.value = pos.lat.toFixed(6);
            lngInput.value = pos.lng.toFixed(6);

            latInput.dispatchEvent(new Event('input', { bubbles: true }));
            lngInput.dispatchEvent(new Event('input', { bubbles: true }));
        });

    }, 300);
</script>