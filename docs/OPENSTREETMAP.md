# KUET Alumni Network - OpenStreetMap Integration Documentation

This document describes the OpenStreetMap Nominatim search API integration, Leaflet.js interactive map rendering, database coordinate storage, workflow, and error handling implementation across the KUET Alumni Network.

---

## Technology Stack & Overview

- **Search API**: OpenStreetMap Nominatim Search API (`https://nominatim.openstreetmap.org/search`)
- **Map Library**: Leaflet.js (v1.9.4 CDN)
- **Tiles Provider**: OpenStreetMap Tile Server (`https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png`)
- **JavaScript Engine**: Vanilla ES6+ Native Fetch API (Zero external JS libraries)
- **Database Storage**:
  - `venue` (`VARCHAR(255)`)
  - `latitude` (`DECIMAL(10,8) NULLABLE`)
  - `longitude` (`DECIMAL(11,8) NULLABLE`)

---

## Nominatim Search Integration

### Search Endpoint & Query Parameters
- **URL**: `https://nominatim.openstreetmap.org/search`
- **Query String**: `?format=jsonv2&limit=5&q=<QUERY>`
- **HTTP Method**: `GET`
- **Request Headers**: `Accept: application/json`

### Workflow & Interaction
1. **Debounced User Input**:
   Typing into the `#address_search` input field triggers a 400ms debounced Fetch request after 3+ characters are entered.
2. **Dynamic Dropdown Suggestions**:
   Up to 5 location matches returned by Nominatim are rendered inside a Bootstrap 5 dropdown (`#location-suggestions`). Each suggestion displays the `display_name`, `lat`, and `lon`.
3. **Selection Handler**:
   Clicking a suggestion populates:
   - `#venue` input with `item.display_name`
   - `#latitude` input with `item.lat`
   - `#longitude` input with `item.lon`
   - Updates the Leaflet preview map marker (`updateMapPreview`) and centers the map view at zoom level 15.

---

## Leaflet.js Map Integration

### 1. Create & Edit Event Map Preview (`#event-map-preview`)
- **Initialization**: Centered on KUET Campus default (`22.8998, 89.5024`) or saved event coordinates.
- **Dynamic Marker Updates**: Removes old marker layer and places a new `L.marker([lat, lon])` with a popup when a location is selected from address search.

### 2. Event Details Map (`#event-details-map`)
- **Interactive Details Map**: Displays full Leaflet map with a marker and popup displaying the event venue name.
- **Open in OpenStreetMap Button**: Renders a direct external link opening `https://www.openstreetmap.org/?mlat=LAT&mlon=LON#map=16/LAT/LON` in a new browser tab (`target="_blank"`).

---

## Graceful Failure & Error Handling

| Scenario | Handling Strategy |
| :--- | :--- |
| **Empty Search Results** | Displays `"No locations found."` inside dropdown container. |
| **Network Error / No Internet** | Displays `"Unable to search locations."` inside dropdown container. |
| **Missing Coordinates on Details Page** | Displays `"Location map unavailable."` alert card instead of breaking layout or throwing JavaScript exceptions. |
| **Invalid Lat/Lon Values** | Safely ignored by Leaflet map rendering routines (`isNaN()` check). |
