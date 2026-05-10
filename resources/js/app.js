
import Alpine from 'alpinejs';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

/**
 * Assign Leaflet to the global window object.
 * This allows Alpine.js and inline scripts to access 'L'.
 * * @var {Object} L
 */
window.L = L;

