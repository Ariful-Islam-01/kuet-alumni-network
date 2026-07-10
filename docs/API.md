# KUET Alumni Network - REST API Documentation

This document describes the REST API endpoints, authentication flow, request formats, and JSON response envelopes for the KUET Alumni Network.

---

## Overview & Base URL

- **Base URL**: `/api` (e.g., `http://localhost/api`)
- **Headers**:
  - `Accept: application/json`
  - `Content-Type: application/json`
  - `Authorization: Bearer <SANCTUM_TOKEN>` (for protected endpoints)

---

## Response Envelope Structure

All API responses return a consistent JSON object structure:

### Success Response Format
```json
{
  "success": true,
  "message": "Human readable response summary.",
  "data": { ... }
}
```

### Error Response Format
```json
{
  "success": false,
  "message": "Error description.",
  "data": null,
  "errors": { ... }
}
```

---

## Authentication & Headers

Protected routes use **Laravel Sanctum** Bearer tokens. Pass the issued token in the `Authorization` request header:

`Authorization: Bearer 1|abcdef123456...`

---

## Endpoints Summary

| Method | Endpoint | Protection | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Public | Authenticates credentials & returns Sanctum token |
| `POST` | `/api/logout` | Sanctum | Revokes the current access token |
| `GET` | `/api/user` | Sanctum | Retrieves authenticated user account |
| `GET` | `/api/profile` | Sanctum | Retrieves user account and extended profile details |
| `GET` | `/api/alumni` | Sanctum | Retrieves listing of verified alumni |
| `GET` | `/api/alumni/{id}` | Sanctum | Retrieves details of a specific alumnus |
| `GET` | `/api/jobs` | Sanctum | Retrieves listing of open job postings |
| `GET` | `/api/jobs/{id}` | Sanctum | Retrieves details of a specific job posting |
| `GET` | `/api/events` | Sanctum | Retrieves listing of upcoming/active events |
| `GET` | `/api/events/{id}` | Sanctum | Retrieves details of a specific event |
| `GET` | `/api/knowledge` | Sanctum | Retrieves listing of published knowledge articles |
| `GET` | `/api/knowledge/{id}` | Sanctum | Retrieves details of a specific published article |
| `GET` | `/api/discussions` | Public | Retrieves listing of community discussions |
| `GET` | `/api/discussions/{id}` | Public | Retrieves discussion thread with replies |
| `GET` | `/api/notifications` | Sanctum | Retrieves list of user notifications |

---

## Endpoint Details & Examples

### 1. Authentication Endpoints

#### `POST /api/login`
- **Request Body**:
  ```json
  {
    "email": "student@kuet.ac.bd",
    "password": "password123"
  }
  ```
- **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Login successful.",
    "data": {
      "token": "1|QWERTYUIOP...",
      "token_type": "Bearer",
      "user": {
        "id": 1,
        "name": "Student User",
        "email": "student@kuet.ac.bd",
        "role": "student",
        "status": "active",
        "is_verified": false
      }
    }
  }
  ```

#### `POST /api/logout`
- **Header**: `Authorization: Bearer <token>`
- **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Logged out successfully.",
    "data": null
  }
  ```

#### `GET /api/user`
- **Header**: `Authorization: Bearer <token>`
- **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Authenticated user profile retrieved successfully.",
    "data": {
      "user": {
        "id": 1,
        "name": "Student User",
        "email": "student@kuet.ac.bd",
        "role": "student",
        "status": "active",
        "is_verified": false
      }
    }
  }
  ```

---

### 2. Profile Endpoint

#### `GET /api/profile`
- **Header**: `Authorization: Bearer <token>`
- **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "User profile retrieved successfully.",
    "data": {
      "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@kuet.ac.bd",
        "role": "alumni",
        "status": "active",
        "is_verified": true,
        "profile": {
          "department": "CSE",
          "batch": "2k18",
          "graduation_year": 2022,
          "current_company": "Tech Corp",
          "designation": "Software Engineer"
        }
      }
    }
  }
  ```

---

### 3. Alumni Directory Endpoints

#### `GET /api/alumni`
- **Header**: `Authorization: Bearer <token>`
- **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Alumni directory retrieved successfully.",
    "data": [
      {
        "id": 2,
        "name": "Jane Alum",
        "email": "jane@kuet.ac.bd",
        "role": "alumni",
        "is_verified": true,
        "department": "ECE",
        "current_company": "Systems Ltd"
      }
    ]
  }
  ```

---

### 4. Job Postings Endpoints

#### `GET /api/jobs`
- **Header**: `Authorization: Bearer <token>`
- **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Job postings retrieved successfully.",
    "data": [
      {
        "id": 1,
        "title": "Backend Developer",
        "company": "Tech Solutions",
        "location": "Dhaka",
        "employment_type": "Full-time",
        "job_type": "Remote",
        "status": "open"
      }
    ]
  }
  ```

---

### 5. Community Discussions Endpoints

#### `GET /api/discussions`
- **Access**: Public
- **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Discussions retrieved successfully.",
    "data": [
      {
        "id": 1,
        "title": "Higher Studies Preparation",
        "category": "Career",
        "replies_count": 3
      }
    ]
  }
  ```

---

## Error Handling

| HTTP Status | Description | Example JSON |
| :--- | :--- | :--- |
| `401 Unauthorized` | Invalid or missing token | `{"message": "Unauthenticated."}` |
| `403 Forbidden` | Inactive account or unauthorized action | `{"success": false, "message": "Account is inactive.", "data": null}` |
| `404 Not Found` | Requested resource missing | `{"success": false, "message": "Resource not found.", "data": null}` |
| `422 Unprocessable` | Validation failed | `{"message": "The email field is required.", "errors": {...}}` |
