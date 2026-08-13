// perlu dihapus agar marker peta tampil
// import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// perlu dihapus agar marker peta tampil
// window.L = L; 

// Leaflet tidak otomatis menemukan ikon marker ketika dipakai melalui Vite. Tambahkan pada file yang sama
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;

L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});
// end Leaflet tidak otomatis menemukan ikon marker ketika dipakai melalui Vite. Tambahkan pada file yang sama