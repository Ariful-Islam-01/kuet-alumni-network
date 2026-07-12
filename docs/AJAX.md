# KUET Alumni Network - AJAX & Fetch API Documentation

This document describes the Native Fetch API architecture, live search flows, interactive notification/discussion/event workflows, error handling conventions, and DOM update mechanisms used across the KUET Alumni Network.

---

## Overview & Architecture

- **JavaScript Engine**: Vanilla Native JavaScript (ES6+ Fetch API).
- **Third-Party Libraries**: None (No jQuery, No Axios).
- **Credentials & Headers**:
  - `Accept: application/json`
  - `X-Requested-With: XMLHttpRequest`
  - `X-CSRF-TOKEN: <CSRF_TOKEN>` (for POST / PUT / PATCH / DELETE requests)
  - `credentials: 'same-origin'` (for session-authenticated SPA requests)

---

## Feature Implementations & Workflows

### 1. Live Search (Alumni, Jobs, Knowledge Hub)

- **Target Endpoints**:
  - Alumni: `GET /api/alumni`
  - Jobs: `GET /api/jobs`
  - Knowledge Hub: `GET /api/knowledge`
- **Debounce Mechanism**:
  - Input events are delayed by a **400ms debounce** timer to avoid sending unnecessary API requests during typing.
- **UI & DOM Updates**:
  - **Loading State**: Displays a spinning loader with `"Searching..."`.
  - **Empty State**: Displays `"No matching results found."`.
  - **Error State**: Displays `"Unable to load results. Please try again."`.
  - **Results Rendering**: Dynamically constructs and inserts card elements into the results container without triggering a page refresh.

---

### 2. Notification AJAX & Live Badge Updates

- **Target Endpoints**:
  - Mark Single Read: `POST /notifications/{notification}/read`
  - Mark All Read: `POST /notifications/read-all`
- **Navbar Unread Badge**:
  - The badge element (`#unread-notifications-badge`) updates its text content and visibility dynamically whenever a notification is marked as read.
- **UI State Changes**:
  - Active notification item borders are cleared, background changes to read state, status badge updates to `"Read"`, and action buttons are removed cleanly.

---

### 3. Discussion Reply Submission

- **Target Endpoint**: `POST /discussions/{discussion}/replies`
- **UI & DOM Updates**:
  - Submit button disables during request with `"Submitting..."`.
  - On `422 Validation Error`: Highlights textarea with `.is-invalid` and displays field-specific error text.
  - On `201 Success`: Clears textarea, increments total reply count badge (`#replies-count`), removes empty reply placeholder if present, and appends the new reply card dynamically.

---

### 4. Event Registration

- **Target Endpoint**: `POST /events/{event}/register`
- **UI & DOM Updates**:
  - Register button disables during request with `"Registering..."`.
  - On Error (403, 422, 500): Displays alert banner with the server's error message.
  - On Success: Replaces form button container with a disabled green `"Registered"` button badge and displays a success alert banner.

---

## Error Handling Standards

| HTTP Status | Description | User Interface Handling |
| :--- | :--- | :--- |
| `400 Bad Request` | Malformed payload | Displays friendly warning banner |
| `401 Unauthorized` | Session expired / Not logged in | Prompts user to refresh or log in |
| `403 Forbidden` | Action blocked by role permissions | Displays permission error message |
| `404 Not Found` | Target record missing | Displays missing item alert |
| `422 Unprocessable` | Validation failed | Displays inline input field validation errors |
| `500 Server Error` | Unexpected server error | Displays `"Unable to process request. Please try again."` |
