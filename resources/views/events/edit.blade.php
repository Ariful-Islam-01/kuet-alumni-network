{{-- Edit Event Form Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Edit Event') }}
        </h1>
    </x-slot>

    <div class="container py-5">
        <div class="card shadow-sm border-0 rounded-4 mx-auto" style="max-width: 800px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="h5 fw-bold text-dark mb-4 border-bottom pb-2">{{ __('Event Details') }}</h2>

                <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    {{-- Title --}}
                    <div class="mb-4">
                        <label for="title" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Event Title') }} <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $event->title) }}" placeholder="{{ __('Enter event title') }}" required style="border-radius: 8px;">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label for="description" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Event Description') }} <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="6" placeholder="{{ __('Provide detailed event overview...') }}" required style="border-radius: 8px;">{{ old('description', $event->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Address Search (OpenStreetMap Nominatim) --}}
                    <div class="mb-4 position-relative">
                        <label for="address_search" class="form-label text-secondary fw-semibold small text-uppercase">
                            {{ __('Address Search (OpenStreetMap)') }}
                        </label>
                        <div class="input-group">
                            <input type="text" id="address_search" class="form-control" placeholder="{{ __('Type address or location to search (e.g. KUET, Khulna)...') }}" autocomplete="off" style="border-radius: 8px 0 0 8px;">
                            <button type="button" id="search-location-btn" class="btn btn-outline-primary px-3" style="border-radius: 0 8px 8px 0;" title="{{ __('Search location') }}">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </div>
                        {{-- Dropdown suggestions container --}}
                        <div id="location-suggestions" class="dropdown-menu w-100 shadow-lg border-0 rounded-3 mt-1 p-2 d-none" style="max-height: 250px; overflow-y: auto; z-index: 1050;"></div>
                        <div class="form-text text-muted small mt-1">{{ __('Search and select a location to auto-fill venue, latitude, and longitude.') }}</div>
                    </div>

                    {{-- Venue & Coordinates --}}
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="venue" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Venue') }} <span class="text-danger">*</span></label>
                            <input type="text" name="venue" id="venue" class="form-control @error('venue') is-invalid @enderror" value="{{ old('venue', $event->venue) }}" placeholder="{{ __('Event venue location') }}" required style="border-radius: 8px;">
                            @error('venue')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-4">
                            <label for="latitude" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Latitude') }}</label>
                            <input type="text" name="latitude" id="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude', $event->latitude) }}" placeholder="{{ __('Latitude') }}" readonly style="border-radius: 8px; background-color: #f8fafc;">
                            @error('latitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-4">
                            <label for="longitude" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Longitude') }}</label>
                            <input type="text" name="longitude" id="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude', $event->longitude) }}" placeholder="{{ __('Longitude') }}" readonly style="border-radius: 8px; background-color: #f8fafc;">
                            @error('longitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-4">
                            <label for="capacity" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Capacity') }} <span class="text-danger">*</span></label>
                            <input type="number" name="capacity" id="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity', $event->capacity) }}" placeholder="{{ __('Max participants') }}" required min="1" style="border-radius: 8px;">
                            @error('capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Map Preview Container --}}
                        <div class="col-12 mb-4">
                            <label class="form-label text-secondary fw-semibold small text-uppercase mb-1">{{ __('Location Map Preview') }}</label>
                            <div id="event-map-preview" class="rounded-3 border shadow-sm" style="height: 220px; z-index: 1;"></div>
                        </div>
                    </div>

                    {{-- Dates --}}
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="event_date" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Event Date & Time') }} <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="event_date" id="event_date" class="form-control @error('event_date') is-invalid @enderror" value="{{ old('event_date', $event->event_date ? $event->event_date->format('Y-m-d\TH:i') : '') }}" required style="border-radius: 8px;">
                            @error('event_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="registration_deadline" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Registration Deadline') }} <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="registration_deadline" id="registration_deadline" class="form-control @error('registration_deadline') is-invalid @enderror" value="{{ old('registration_deadline', $event->registration_deadline ? $event->registration_deadline->format('Y-m-d\TH:i') : '') }}" required style="border-radius: 8px;">
                            @error('registration_deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Status & Banner --}}
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="status" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Event Status') }} <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required style="border-radius: 8px;">
                                <option value="Upcoming" {{ old('status', $event->status) === 'Upcoming' ? 'selected' : '' }}>{{ __('Upcoming') }}</option>
                                <option value="Completed" {{ old('status', $event->status) === 'Completed' ? 'selected' : '' }}>{{ __('Completed') }}</option>
                                <option value="Cancelled" {{ old('status', $event->status) === 'Cancelled' ? 'selected' : '' }}>{{ __('Cancelled') }}</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="banner_image" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Banner Image') }}</label>
                            <input type="file" name="banner_image" id="banner_image" class="form-control @error('banner_image') is-invalid @enderror" accept="image/*" style="border-radius: 8px;">
                            @if($event->banner_image)
                                <div class="mt-2 text-muted small">
                                    {{ __('Current banner: ') }}
                                    <a href="{{ Storage::disk('public')->url($event->banner_image) }}" target="_blank" class="text-primary">{{ __('View Current') }}</a>
                                </div>
                            @endif
                            <div class="form-text text-muted small mt-1">{{ __('Optional. Allowed formats: JPG, JPEG, PNG, WEBP (Max 2MB).') }}</div>
                            @error('banner_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Controls --}}
                    <div class="d-flex gap-2 justify-content-end pt-3 border-top mt-4" style="border-top: 1px solid #e2e8f0 !important;">
                        <a href="{{ route('events.my') }}" class="btn btn-outline-secondary px-4 py-2 fw-semibold" style="border-radius: 8px;">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="border-radius: 8px;">
                            {{ __('Update Event') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Leaflet CSS & JS CDN Links --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    {{-- OpenStreetMap Nominatim Autocomplete & Leaflet Map Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const addressSearchInput = document.getElementById('address_search');
            const searchBtn = document.getElementById('search-location-btn');
            const suggestionsBox = document.getElementById('location-suggestions');
            const venueInput = document.getElementById('venue');
            const latInput = document.getElementById('latitude');
            const lonInput = document.getElementById('longitude');

            if (!addressSearchInput || !suggestionsBox) return;

            /**
             * Leaflet initialization: Create Leaflet preview map with OpenStreetMap tiles
             */
            const defaultLat = latInput && latInput.value ? parseFloat(latInput.value) : 22.8998;
            const defaultLon = lonInput && lonInput.value ? parseFloat(lonInput.value) : 89.5024;
            const initialZoom = (latInput && latInput.value && lonInput && lonInput.value) ? 15 : 12;

            const mapPreview = L.map('event-map-preview').setView([defaultLat, defaultLon], initialZoom);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(mapPreview);

            let previewMarker = null;

            // Show initial saved location marker if coordinates exist
            if (latInput && latInput.value && lonInput && lonInput.value) {
                previewMarker = L.marker([defaultLat, defaultLon]).addTo(mapPreview);
                if (venueInput && venueInput.value) {
                    previewMarker.bindPopup(`<strong>${venueInput.value}</strong>`).openPopup();
                }
            }

            /**
             * Marker updates: Function to set new marker position and center map preview
             */
            function updateMapPreview(lat, lon, title) {
                const latNum = parseFloat(lat);
                const lonNum = parseFloat(lon);
                if (isNaN(latNum) || isNaN(lonNum)) return;

                if (previewMarker) {
                    mapPreview.removeLayer(previewMarker);
                }

                previewMarker = L.marker([latNum, lonNum]).addTo(mapPreview);
                if (title) {
                    previewMarker.bindPopup(`<strong>${title}</strong>`).openPopup();
                }
                mapPreview.setView([latNum, lonNum], 15);
                mapPreview.invalidateSize();
            }

            // Debounce helper: 400ms delay while typing
            function debounce(func, wait = 400) {
                let timeout;
                return function (...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

            /**
             * Fetch logic: Native Fetch API request to OpenStreetMap Nominatim Search API
             * Target: https://nominatim.openstreetmap.org/search?format=jsonv2&limit=5&q=<typed text>
             * Headers: Accept: application/json
             */
            async function searchNominatim(query) {
                const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&limit=5&q=${encodeURIComponent(query)}`;
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!response.ok) {
                    throw new Error(`HTTP Error: ${response.status}`);
                }
                return await response.json();
            }

            /**
             * Nominatim integration: Handles address search and populates suggestions dropdown
             */
            const triggerSearch = debounce(async () => {
                const query = addressSearchInput.value.trim();
                if (query.length < 3) {
                    suggestionsBox.classList.add('d-none');
                    suggestionsBox.classList.remove('show', 'd-block');
                    suggestionsBox.innerHTML = '';
                    return;
                }

                // Show loading state in dropdown menu
                suggestionsBox.innerHTML = '<div class="px-3 py-2 text-muted small"><span class="spinner-border spinner-border-sm me-2" role="status"></span>Searching locations...</div>';
                suggestionsBox.classList.remove('d-none');
                suggestionsBox.classList.add('show', 'd-block');

                try {
                    const results = await searchNominatim(query);

                    if (!Array.isArray(results) || results.length === 0) {
                        suggestionsBox.innerHTML = '<div class="px-3 py-2 text-warning small fw-semibold">No locations found.</div>';
                        return;
                    }

                    // Render dynamic suggestions using display_name
                    let itemsHtml = '';
                    results.slice(0, 5).forEach(item => {
                        itemsHtml += `
                            <button type="button" class="dropdown-item text-wrap py-2 text-start rounded-2 mb-1 suggestion-item" data-lat="${item.lat}" data-lon="${item.lon}" data-name="${item.display_name}">
                                <div class="fw-semibold text-dark small">${item.display_name}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Lat: ${item.lat}, Lon: ${item.lon}</div>
                            </button>
                        `;
                    });
                    suggestionsBox.innerHTML = itemsHtml;

                    /**
                     * Latitude/Longitude handling: When clicking a suggestion:
                     * Automatically fill venue = display_name, latitude = lat, longitude = lon
                     */
                    suggestionsBox.querySelectorAll('.suggestion-item').forEach(btn => {
                        btn.addEventListener('mousedown', function (e) {
                            e.preventDefault(); // Prevent input blur before click handler fires
                        });

                        btn.addEventListener('click', function (e) {
                            e.preventDefault();
                            const name = this.getAttribute('data-name');
                            const lat = this.getAttribute('data-lat');
                            const lon = this.getAttribute('data-lon');

                            // Populate form inputs
                            if (venueInput) venueInput.value = name;
                            if (latInput) latInput.value = lat;
                            if (lonInput) lonInput.value = lon;

                            // Update map preview marker
                            updateMapPreview(lat, lon, name);

                            // Hide dropdown menu
                            suggestionsBox.classList.add('d-none');
                            suggestionsBox.classList.remove('show', 'd-block');
                        });
                    });

                } catch (error) {
                    suggestionsBox.innerHTML = '<div class="px-3 py-2 text-danger small fw-semibold">Unable to search locations.</div>';
                }
            }, 400);

            addressSearchInput.addEventListener('input', triggerSearch);
            if (searchBtn) {
                searchBtn.addEventListener('click', triggerSearch);
            }

            // Hide dropdown when clicking outside
            document.addEventListener('click', function (e) {
                if (!addressSearchInput.contains(e.target) && !suggestionsBox.contains(e.target) && (!searchBtn || !searchBtn.contains(e.target))) {
                    suggestionsBox.classList.add('d-none');
                    suggestionsBox.classList.remove('show', 'd-block');
                }
            });
        });
    </script>
</x-app-layout>
