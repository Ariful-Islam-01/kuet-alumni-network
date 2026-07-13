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

                    {{-- Venue & Capacity --}}
                    <div class="row">
                        <div class="col-md-6 mb-4 position-relative">
                            <label for="venue" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Venue') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" name="venue" id="venue" class="form-control @error('venue') is-invalid @enderror" value="{{ old('venue', $event->venue) }}" placeholder="{{ __('Type venue name or search address...') }}" required style="border-radius: 8px 0 0 8px;">
                                <button type="button" id="search-location-btn" class="btn btn-outline-secondary px-3" style="border-radius: 0 8px 8px 0;" title="{{ __('Search location on OpenStreetMap') }}">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </button>
                            </div>
                            <div id="location-suggestions" class="dropdown-menu w-100 shadow-lg border-0 rounded-3 mt-1 p-2 d-none" style="max-height: 250px; overflow-y: auto; z-index: 1050;"></div>
                            
                            {{-- Latitude/Longitude handling --}}
                            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $event->latitude) }}">
                            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $event->longitude) }}">

                            @error('venue')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="capacity" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Capacity') }} <span class="text-danger">*</span></label>
                            <input type="number" name="capacity" id="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity', $event->capacity) }}" placeholder="{{ __('Max participants') }}" required min="1" style="border-radius: 8px;">
                            @error('capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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

    {{-- OpenStreetMap Nominatim Autocomplete Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const venueInput = document.getElementById('venue');
            const searchBtn = document.getElementById('search-location-btn');
            const suggestionsBox = document.getElementById('location-suggestions');
            const latInput = document.getElementById('latitude');
            const lonInput = document.getElementById('longitude');

            if (!venueInput || !suggestionsBox) return;

            // Debounce helper: delays API execution by 400ms during typing
            function debounce(func, wait = 400) {
                let timeout;
                return function (...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

            /**
             * Fetch logic: Calls OpenStreetMap Nominatim Search API
             * Direct integration with https://nominatim.openstreetmap.org/search
             */
            async function searchNominatim(query) {
                const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`;
                const response = await fetch(url, {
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
             * Nominatim integration: Handles address search and displays dynamic suggestion list
             */
            const triggerSearch = debounce(async () => {
                const query = venueInput.value.trim();
                if (query.length < 3) {
                    suggestionsBox.classList.add('d-none');
                    suggestionsBox.innerHTML = '';
                    return;
                }

                // Display loading state
                suggestionsBox.innerHTML = '<div class="px-3 py-2 text-muted small"><span class="spinner-border spinner-border-sm me-2" role="status"></span>Searching locations...</div>';
                suggestionsBox.classList.remove('d-none');

                try {
                    // Fetch locations from Nominatim Search API
                    const results = await searchNominatim(query);

                    if (!Array.isArray(results) || results.length === 0) {
                        // Error handling: "No locations found."
                        suggestionsBox.innerHTML = '<div class="px-3 py-2 text-warning small fw-semibold">No locations found.</div>';
                        return;
                    }

                    // Render dynamic suggestion items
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
                     * Latitude/Longitude handling: Populate form inputs when a location is selected
                     */
                    suggestionsBox.querySelectorAll('.suggestion-item').forEach(btn => {
                        btn.addEventListener('click', function () {
                            const name = this.getAttribute('data-name');
                            const lat = this.getAttribute('data-lat');
                            const lon = this.getAttribute('data-lon');

                            // Populate Venue, Latitude, and Longitude values
                            venueInput.value = name;
                            if (latInput) latInput.value = lat;
                            if (lonInput) lonInput.value = lon;

                            // Hide suggestions box after selection
                            suggestionsBox.classList.add('d-none');
                        });
                    });

                } catch (error) {
                    // Error handling: "Unable to search locations."
                    suggestionsBox.innerHTML = '<div class="px-3 py-2 text-danger small fw-semibold">Unable to search locations.</div>';
                }
            }, 400);

            venueInput.addEventListener('input', triggerSearch);
            if (searchBtn) {
                searchBtn.addEventListener('click', triggerSearch);
            }

            // Close suggestions dropdown when clicking outside
            document.addEventListener('click', function (e) {
                if (!venueInput.contains(e.target) && !suggestionsBox.contains(e.target) && (!searchBtn || !searchBtn.contains(e.target))) {
                    suggestionsBox.classList.add('d-none');
                }
            });
        });
    </script>
</x-app-layout>
