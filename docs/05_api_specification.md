# 05. Laravel REST API Specifications (v1)

## 1. Overview & General Conventions

- **Base URL:** `/api/v1`
- **Content-Type:** `application/json`
- **Accept:** `application/json`
- **Authentication:** `Bearer <token>` issued via Laravel Sanctum.
- **HTTP Methods:** `GET` (read), `POST` (create / action), `PUT`/`PATCH` (update), `DELETE` (remove).

### Standard JSON Response Envelope
```json
{
  "success": true,
  "data": {},
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 20,
    "total": 100
  },
  "error": null
}
```

In the event of an error:
```json
{
  "success": false,
  "data": null,
  "meta": {
    "timestamp": "2026-10-25T14:35:00Z"
  },
  "error": {
    "code": "VALIDATION_FAILED",
    "message": "The given data was invalid.",
    "details": {
      "email": ["The email has already been taken."]
    }
  }
}
```

---

## 2. Authentication Endpoints

### 2.1 Register
- **Endpoint:** `POST /api/v1/auth/register`
- **Auth:** Public
- **Request Body:**
  ```json
  {
    "name": "Aung Aung",
    "email": "aung@example.com",
    "password": "Password123!",
    "password_confirmation": "Password123!",
    "jlpt_target_level": "N5"
  }
  ```
- **Response (201 Created):**
  ```json
  {
    "success": true,
    "data": {
      "user": {
        "id": 1,
        "name": "Aung Aung",
        "email": "aung@example.com"
      },
      "token": "1|sanctum_token_string..."
    }
  }
  ```

### 2.2 Login
- **Endpoint:** `POST /api/v1/auth/login`
- **Auth:** Public
- **Request Body:**
  ```json
  {
    "email": "aung@example.com",
    "password": "Password123!",
    "device_name": "Android-Pixel-7"
  }
  ```
- **Response (200 OK):**
  ```json
  {
    "success": true,
    "data": {
      "user": { "id": 1, "name": "Aung Aung", "email": "aung@example.com" },
      "token": "2|sanctum_token_string..."
    }
  }
  ```

### 2.3 Logout
- **Endpoint:** `POST /api/v1/auth/logout`
- **Auth:** Bearer Token
- **Response (200 OK):** `{"success": true, "data": {"message": "Logged out successfully"}}`

---

## 3. Learning Content Endpoints

### 3.1 Vocabulary List
- **Endpoint:** `GET /api/v1/vocabulary`
- **Auth:** Optional (Public for guest exploration)
- **Query Parameters:**
  - `level`: `N5` | `N4` | `N3`
  - `category`: string (e.g., `food`, `daily`, `travel`)
  - `page`: integer (default: 1)
- **Response (200 OK):** Array of vocabulary objects with examples and audio URLs.

### 3.2 Kanji List
- **Endpoint:** `GET /api/v1/kanji`
- **Auth:** Optional
- **Query Parameters:** `level=N5`, `page=1`
- **Response (200 OK):** List of Kanji records including readings (onyomi/kunyomi), stroke counts, and example compounds.

### 3.3 Grammar Lessons
- **Endpoint:** `GET /api/v1/grammar`
- **Auth:** Optional
- **Query Parameters:** `level=N4`
- **Response (200 OK):** Grammar lesson objects with full structures, positive/negative/past variations, and bilingual explanations.

### 3.4 Conversation Dialogues
- **Endpoint:** `GET /api/v1/conversations`
- **Auth:** Optional
- **Query Parameters:** `level=N5`
- **Response (200 OK):** Situational dialogue units with sequential speaker turns, bilingual translations, and audio assets.

---

## 4. User Progress & Offline Sync Endpoints

### 4.1 Update Vocabulary Progress
- **Endpoint:** `POST /api/v1/progress/vocabulary`
- **Auth:** Bearer Token
- **Request Body:**
  ```json
  {
    "vocabulary_id": 15,
    "status": "mastered",
    "reviewed_at": "2026-10-25T14:40:00Z"
  }
  ```

### 4.2 Offline Batch Synchronization
- **Endpoint:** `POST /api/v1/sync`
- **Auth:** Bearer Token
- **Request Body:**
  ```json
  {
    "sync_batch_id": "9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d",
    "timestamp": "2026-10-25T14:42:00Z",
    "items": [
      {
        "type": "vocabulary_progress",
        "vocabulary_id": 12,
        "status": "learning",
        "client_timestamp": "2026-10-25T14:30:00Z"
      },
      {
        "type": "exam_submission",
        "template_id": 3,
        "score": 85,
        "client_timestamp": "2026-10-25T14:35:00Z"
      }
    ]
  }
  ```
- **Response (200 OK):**
  ```json
  {
    "success": true,
    "data": {
      "sync_batch_id": "9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d",
      "processed_count": 2,
      "failed_count": 0,
      "server_timestamp": "2026-10-25T14:42:02Z"
    }
  }
  ```

### 4.3 Bookmarks Toggle
- **Endpoint:** `POST /api/v1/bookmarks/toggle`
- **Auth:** Bearer Token
- **Request Body:**
  ```json
  {
    "bookmarkable_type": "vocabulary",
    "bookmarkable_id": 42
  }
  ```
- **Response (200 OK):** `{"success": true, "data": {"bookmarked": true}}`
