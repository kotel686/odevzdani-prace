@props([
    'stores' => [],
    'title' => '',
    'description' => 'no description',
])

<?php
/**
 * Generates a unique ID for the map instance.
 * @var string $mapId
 */
$mapId = 'store-map-' . uniqid();
?>

<section 
    class="py-16 bg-gray-100" 
    x-data="storeMapComponent({ stores: @js($stores), mapId: '{{ $mapId }}' })"
    x-init="initializeMapComponent"
>
    <div class="container mx-auto px-4 max-w-7xl">
        <div class="text-center md:text-left mb-8 md:mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-3">{{ $title }}</h2>
            @if($description !== 'no description')
                <p class="text-lg text-gray-500 max-w-2xl">{{ $description }}</p>
            @endif
        </div>

        <div class="flex flex-col-reverse md:flex-row gap-6 md:h-[600px]">
            
            <div class="w-full md:w-1/3 flex flex-col bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-5 border-b border-gray-100 bg-white z-10">
                    <h4 class="font-bold text-gray-900 text-lg mb-4">{{ __('blocks.map.our_stores') }}</h4>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <x-heroicon-o-magnifying-glass class="h-5 w-5 text-gray-400" />
                        </div>
                        <input 
                            type="text"
                            x-model="searchQuery"
                            placeholder="{{ __('blocks.map.search_store') }}"
                            class="pl-10 pr-4 py-3 border border-gray-300 rounded-xl w-full text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors bg-gray-50 focus:bg-white"
                        />
                        <button 
                            x-show="searchQuery.length > 0"
                            @click="searchQuery = ''"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                            x-cloak
                        >
                            <x-heroicon-o-x-mark class="h-5 w-5" />
                        </button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-2 bg-gray-50/50">
                    <div x-show="filteredStores.length === 0" class="text-center py-8 text-gray-500 text-sm" x-cloak>
                        {{ __('blocks.map.no_stores_found') ?? 'No stores found.' }}
                    </div>

                    <template x-for="store in filteredStores" :key="store.id">
                        <div 
                            class="p-4 rounded-xl cursor-pointer transition-all duration-200 border-2 group"
                            :class="selectedStore?.id === store.id ? 'border-primary-500 bg-primary-50/25 shadow-md' : 'border-transparent hover:border-gray-200 hover:bg-white bg-white shadow-sm'"
                            @click="selectStore(store)"
                        >
                            <div class="flex items-start gap-3">
                                <div 
                                    class="mt-0.5 p-2 rounded-lg transition-colors"
                                    :class="selectedStore?.id === store.id ? 'bg-primary-100 text-primary-600' : 'bg-gray-100 text-gray-500 group-hover:bg-primary-50 group-hover:text-primary-500'"
                                >
                                    <x-heroicon-o-map-pin class="h-5 w-5 flex-shrink-0" />
                                </div>
                                <div class="flex-1">
                                    <p class="text-base font-semibold text-gray-900" x-text="store.name"></p>
                                    <p class="text-sm text-gray-500 mt-1 leading-relaxed" x-text="store.address"></p>
                                    
                                    <div 
                                        x-show="selectedStore?.id === store.id" 
                                        x-collapse 
                                        class="mt-3 pt-3 border-t border-primary-100/50 text-xs text-gray-600 space-y-1"
                                        x-cloak
                                    >
                                        <p><strong class="font-medium text-gray-900">{{ __('blocks.map.opening_hours_label') }}:</strong> <span x-text="store.opening_hours"></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="w-full md:w-2/3 h-[400px] md:h-full rounded-2xl overflow-hidden shadow-sm border border-gray-200 relative z-0 bg-gray-200">
                <div x-show="!mapLoaded" class="absolute inset-0 flex items-center justify-center bg-gray-100 z-10">
                    <div class="animate-pulse flex flex-col items-center">
                        <x-heroicon-o-map class="h-10 w-10 text-gray-300 mb-2" />
                        <span class="text-gray-400 text-sm font-medium">Loading map...</span>
                    </div>
                </div>
                <div id="{{ $mapId }}" x-ignore class="h-full w-full"></div>
            </div>
            
        </div>
    </div>
</section>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    /* Clean up Leaflet defaults */
    .leaflet-popup-content-wrapper {
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        padding: 0;
    }
    .leaflet-popup-content {
        margin: 0;
        line-height: 1.5;
    }
    .leaflet-popup-tip-container {
        margin-top: -1px;
    }
    .leaflet-container a.leaflet-popup-close-button {
        padding: 8px 8px 0 0;
        color: #9ca3af;
    }
    .leaflet-container a.leaflet-popup-close-button:hover {
        color: #374151;
    }
    [x-cloak] { display: none !important; }
</style>
@endpush

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
<script>
window.storeMapComponent = function({ stores, mapId }) {
    return {
            stores,
            selectedStore: null,
            map: null,
            markers: [],
            searchQuery: '',
            mapLoaded: false,

            get filteredStores() {
                if (!this.searchQuery.trim()) return this.stores;
                const query = this.searchQuery.toLowerCase();
                return this.stores.filter(store =>
                    store.name.toLowerCase().includes(query) ||
                    store.address.toLowerCase().includes(query)
                );
            },

            initializeMapComponent() {
                // Defer map init to ensure container is fully rendered in DOM
                setTimeout(() => {
                    this.initMap();
                    this.addMarkers();
                    if (this.stores.length > 0) {
                        this.selectStore(this.stores[0]);
                    }
                }, 100);
            },

            initMap() {
                if (this.map) this.map.remove();

                const container = document.getElementById(mapId);
                if (!container) return;

                // Fix Leaflet's default icon paths for modern bundlers
                delete L.Icon.Default.prototype._getIconUrl;
                L.Icon.Default.mergeOptions({
                    iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                    iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                });

                // Default fallback to Prague coordinates if stores array is empty
                const centerLat = this.stores[0]?.lat ?? 50.0755;
                const centerLng = this.stores[0]?.lng ?? 14.4378;

                this.map = L.map(mapId, { 
                    scrollWheelZoom: false // Prevent accidental zooming when scrolling page
                }).setView([centerLat, centerLng], 7);

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    // OpenStreetMap's tile usage policy requires a valid Referer header.
                    // Leaflet forwards this to the underlying <img> referrerpolicy attribute.
                    referrerPolicy: 'strict-origin-when-cross-origin',
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(this.map);

                this.map.on('load', () => { this.mapLoaded = true; });
                
                // Hack to ensure tiles load if map was hidden
                setTimeout(() => {
                    this.map.invalidateSize();
                    this.mapLoaded = true;
                }, 250);
            },

            addMarkers() {
                this.markers.forEach(marker => marker.remove());
                this.markers = [];

                this.stores.forEach(store => {
                    const marker = L.marker([store.lat, store.lng]).addTo(this.map);
                    
                    // Upgraded, modern popup HTML
                    marker.bindPopup(`
                        <div class="p-4 min-w-[200px]">
                            <h3 class="font-bold text-gray-900 text-base mb-1">${store.name}</h3>
                            <p class="text-sm text-gray-600 mb-3">${store.address}</p>
                            <a 
                                href="https://www.google.com/maps/dir/?api=1&destination=${store.lat},${store.lng}" 
                                target="_blank" 
                                style="color: white;"
                                class="flex text-white items-center justify-center w-full bg-primary-600 hover:bg-primary-700 text-sm font-medium py-2 px-4 rounded-lg transition-colors"
                            >
                                {{ __('blocks.map.get_directions') }}
                            </a>
                        </div>
                    `);

                    marker.on('click', () => {
                        this.selectedStore = store;
                        // Center map smoothly on click
                        this.map.flyTo([store.lat, store.lng], 14, { duration: 0.8 });
                        
                        // Scroll list to selected item (optional but nice UX)
                        const list = this.$el.querySelector('.overflow-y-auto');
                        if(list) list.scrollTop = 0; 
                    });
                    
                    this.markers.push(marker);
                });

                // Fit bounds only if we have multiple stores and no search query
                if (this.markers.length > 1 && !this.searchQuery) {
                    const group = new L.featureGroup(this.markers);
                    this.map.fitBounds(group.getBounds(), { padding: [50, 50] });
                }
            },

            selectStore(store) {
                this.selectedStore = store;
                
                // Use flyTo instead of setView for smooth cinematic animation
                this.map.flyTo([store.lat, store.lng], 14, {
                    duration: 1.2,
                    easeLinearity: 0.25
                });

                const marker = this.markers.find(m =>
                    m.getLatLng().lat === store.lat && m.getLatLng().lng === store.lng
                );
                if (marker) {
                    // Slight delay allows the flyTo animation to start before opening popup
                    setTimeout(() => marker.openPopup(), 300);
                }
            }
    };
};
</script>
@endpush