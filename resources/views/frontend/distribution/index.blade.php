@extends('frontend.homepage.layout')

@section('content')

    <div class="store-finder-page">
        {{-- Main Banner/Header --}}
        @if (!empty($slides['banner-he-thong-cua-hang']['item']))
            <div class="swiper-container store-banner-swiper">
                <div class="swiper-wrapper">
                    @foreach ($slides['banner-he-thong-cua-hang']['item'] as $val)
                        <div class="swiper-slide">
                            <a href="{{ $val['canonical'] ?? '#' }}">
                                <img src="{{ asset($val['image']) }}" alt="{{ $val['alt'] ?? ($val['name'] ?? '') }}">
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        @else
            <div class="brand-header">
                <div class="container">
                    <h1 class="brand-header-title">Hệ thống cửa hàng</h1>
                    <p class="brand-header-subtitle">
                        SIXDO hiện đã có mặt tại nhiều tỉnh thành trên cả nước. Tìm kiếm cửa hàng gần bạn nhất.
                    </p>
                </div>
            </div>
        @endif

        <div class="container store-container-padding">
            <div class="row store-row-flex">
                <div class="col-md-8 store-map-container store-map-col">
                    <div class="store-map-wrapper">
                        <div id="store-map" class="store-map-inner"></div>
                    </div>
                </div>
                <div class="col-md-4 store-sidebar store-sidebar-col">
                    <div class="sidebar-card">
                        <div class="sidebar-header">
                            <h3 class="sidebar-title">
                                <i class="bi bi-geo-alt-fill sidebar-icon"></i> Tìm cửa hàng
                            </h3>
                            <div class="filter-group">
                                <select id="province-select" class="province-select">
                                    <option value="">Tất cả tỉnh / thành phố</option>
                                    @foreach ($provinces as $province)
                                        <option value="{{ $province->code }}">{{ $province->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div id="store-list-container" class="store-list-container">
                            @foreach ($stores as $store)
                                <div class="store-item" data-province="{{ $store->province_id }}"
                                    data-id="{{ $store->id }}" data-lat="{{ $store->lat }}"
                                    data-lng="{{ $store->lng }}">
                                    <h4 class="store-name">{{ $store->name }}</h4>
                                    <p class="store-address">
                                        <i class="bi bi-geo-alt address-icon"></i>
                                        <span>{{ $store->address }}</span>
                                    </p>
                                    <p class="store-phone">
                                        <i class="bi bi-telephone"></i>
                                        <span>{{ $store->phone }}</span>
                                    </p>
                                    <div class="store-actions">
                                        <button class="btn-locate-store">
                                            <i class="bi bi-compass"></i> Bản đồ
                                        </button>
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($store->address) }}"
                                            target="_blank" class="btn-directions-store">
                                            <i class="bi bi-signpost-2"></i> Chỉ đường
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Initialize Map
            // Default center at Hanoi
            const defaultCenter = [21.028511, 105.804817];
            const map = L.map('store-map', {
                center: defaultCenter,
                zoom: 6,
                scrollWheelZoom: true
            });

            // Add Tile Layer (CartoDB Positron for clean minimal style, fits luxury fashion website)
            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 20
            }).addTo(map);

            // 2. Gather Store Data from DOM
            const storeItems = document.querySelectorAll('.store-item');
            const markers = {};
            const markerGroup = L.featureGroup().addTo(map);

            storeItems.forEach(item => {
                const id = item.getAttribute('data-id');
                const name = item.querySelector('.store-name').innerText;
                const address = item.querySelector('span').innerText;
                const phone = item.querySelector('p:last-of-type span').innerText;
                const lat = parseFloat(item.getAttribute('data-lat'));
                const lng = parseFloat(item.getAttribute('data-lng'));

                if (!isNaN(lat) && !isNaN(lng)) {
                    // Create custom icon
                    const customIcon = L.divIcon({
                        html: '<div class="pin-circle"></div>',
                        className: 'custom-map-pin',
                        iconSize: [20, 20],
                        iconAnchor: [10, 10]
                    });

                    // Create Marker
                    const marker = L.marker([lat, lng], {
                        icon: customIcon
                    });

                    // Popup HTML
                    const popupHtml = `
                <div style="font-family: 'Roboto', sans-serif;">
                    <h5 style="margin: 0 0 6px 0; font-weight: 700; font-size: 14px; color: #111;">${name}</h5>
                    <p style="margin: 0 0 6px 0; font-size: 12px; color: #555; line-height: 1.4;">${address}</p>
                    <p style="margin: 0; font-size: 12px; color: #222; font-weight: 500;">
                        <i class="bi bi-telephone-fill" style="margin-right: 4px;"></i>${phone}
                    </p>
                </div>
            `;
                    marker.bindPopup(popupHtml);

                    // Click Handler on Marker
                    marker.on('click', function() {
                        highlightStoreItem(id, false);
                    });

                    marker.on('popupclose', function() {
                        item.classList.remove('active-store');
                    });

                    markers[id] = marker;
                    markerGroup.addLayer(marker);
                }
            });

            // Fit map bounds to show all markers initially
            if (Object.keys(markers).length > 0) {
                map.fitBounds(markerGroup.getBounds(), {
                    padding: [40, 40]
                });
            }

            function highlightStoreItem(storeId, panTo = true) {
                storeItems.forEach(el => el.classList.remove('active-store'));
                document.querySelectorAll('.custom-map-pin').forEach(pin => pin.classList.remove('active-pin'));

                const targetItem = document.querySelector(`.store-item[data-id="${storeId}"]`);
                if (targetItem) {
                    targetItem.classList.add('active-store');

                    targetItem.scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest'
                    });

                    const marker = markers[storeId];
                    if (marker) {
                        // Highlight Pin
                        const iconElement = marker.getElement();
                        if (iconElement) {
                            iconElement.classList.add('active-pin');
                        }

                        // Open popup
                        marker.openPopup();

                        // Pan Map to Marker
                        if (panTo) {
                            map.setView(marker.getLatLng(), 15, {
                                animate: true
                            });
                        }
                    }
                }
            }

            // 4. Click Handlers on Store Items
            storeItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    // If the user clicks "Chỉ đường" link, don't trigger select
                    if (e.target.closest('a')) return;

                    const id = this.getAttribute('data-id');
                    highlightStoreItem(id, true);
                });

                const locateBtn = item.querySelector('.btn-locate-store');
                if (locateBtn) {
                    locateBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const id = item.getAttribute('data-id');
                        highlightStoreItem(id, true);
                    });
                }
            });

            // 5. Province Filtering
            const provinceSelect = document.getElementById('province-select');
            provinceSelect.addEventListener('change', function() {
                const provinceCode = this.value;
                const visibleMarkers = [];

                storeItems.forEach(item => {
                    const itemProvince = item.getAttribute('data-province');
                    const storeId = item.getAttribute('data-id');
                    const marker = markers[storeId];

                    if (!provinceCode || itemProvince === provinceCode) {
                        // Show store list item
                        item.style.display = 'block';
                        // Show marker on map
                        if (marker) {
                            markerGroup.addLayer(marker);
                            visibleMarkers.push(marker);
                        }
                    } else {
                        // Hide store list item
                        item.style.display = 'none';
                        item.classList.remove('active-store');
                        // Hide marker on map
                        if (marker) {
                            markerGroup.removeLayer(marker);
                        }
                    }
                });

                // Fit map bounds to visible markers
                if (visibleMarkers.length > 0) {
                    const tempGroup = L.featureGroup(visibleMarkers);
                    map.fitBounds(tempGroup.getBounds(), {
                        padding: [50, 50]
                    });

                    // Auto-select the first store in the filtered list
                    const firstVisibleStore = document.querySelector(
                        `.store-item[data-province="${provinceCode}"]`);
                    if (firstVisibleStore) {
                        highlightStoreItem(firstVisibleStore.getAttribute('data-id'), false);
                    }
                } else {
                    // No stores or cleared filter, reset center
                    map.setView(defaultCenter, 6);
                }
            });
        });
    </script>
@endsection
