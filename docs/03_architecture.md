# 03. System Architecture & Technical Design

## 1. High-Level Architecture Overview

The system employs a decoupled, client-server architecture designed for high scalability, rapid client performance, and native Android support via Capacitor:

```mermaid
graph TD
    subgraph Client Tier
        Web["Astro Web App (Static / Hybrid)"]
        Mobile["Android App (Capacitor Container)"]
        Store["Local SQLite / IndexedDB (Offline Storage)"]
    end

    subgraph API Gateway & Network
        HTTPS["HTTPS / TLS 1.3"]
        CORS["CORS & Rate Limiting Middleware"]
    end

    subgraph Backend Tier (Laravel 11)
        Sanctum["Laravel Sanctum (Auth & Tokens)"]
        Controllers["API Controllers (/api/v1/)"]
        Requests["Form Requests (Validation)"]
        Resources["API Resources (JSON Formatting)"]
        Queues["Laravel Queues (Background Sync)"]
    end

    subgraph Persistence Tier
        MySQL["MySQL Database (Normalized Master)"]
        Storage["Audio & Asset Storage (S3 / Local Disk)"]
    end

    Web --> HTTPS
    Mobile --> Store
    Mobile --> HTTPS
    HTTPS --> CORS
    CORS --> Sanctum
    Sanctum --> Controllers
    Controllers --> Requests
    Controllers --> Resources
    Controllers --> MySQL
    Controllers --> Queues
    Controllers --> Storage
```

---

## 2. Frontend Architecture (Astro + TypeScript + Tailwind + React)

- **Static Content Pages (Astro):** Content-heavy and informational pages (landing pages, grammar reference articles, syllabi) utilize Astro components for minimal JavaScript overhead and optimal initial load speed.
- **Interactive Islands (React):** Interactive UI components requiring reactive state management (Flashcard engines, Quiz runners, Mock Exam timers, Audio player controllers, Offline sync indicators) are mounted as React islands with `client:load` or `client:visible`.
- **Styling:** Tailwind CSS provides utility-first design tokens matching the design system (neutral slate backgrounds, indigo primary accents, emerald success indicators, rose warning states).
- **TypeScript:** Strict type checking across API responses, local database schemas, quiz state models, and user entities.
- **Client-Side State & Offline Storage:**
  - Dexie.js (IndexedDB) on Web.
  - Capacitor SQLite / Preferences on Android for robust offline data persistence and binary caching.

---

## 3. Android Mobile Architecture (Capacitor)

- **Container:** Capacitor 6+ wraps the production build of the Astro frontend into an Android WebView application.
- **Native Bridges:**
  - `@capacitor/network`: Detects network state transitions (Online/Offline) to trigger automatic synchronization.
  - `@capacitor/preferences` / `@capacitor-community/sqlite`: Secure offline caching of lessons, progress, and authentication tokens.
  - `@capacitor/app`: Native lifecycle events (background/foreground handling, back-button navigation).
- **Strict Permission Policy:**
  - `AndroidManifest.xml` requires only `INTERNET` and `ACCESS_NETWORK_STATE`.
  - **Zero audio recording permissions** (`android.permission.RECORD_AUDIO` is strictly excluded).

---

## 4. Backend Architecture (Laravel 11 REST API)

- **PHP 8.3 & Laravel 11:** Modern typed PHP with constructor property promotion, strict typing, and readonly classes.
- **Authentication:** Laravel Sanctum issues revocable Bearer tokens for mobile clients and HTTP-only session cookies for web clients.
- **Standardized API Envelope:**
  Every JSON response adheres to a predictable structure:
  ```json
  {
    "success": true,
    "data": {},
    "meta": {
      "timestamp": "2026-10-25T14:30:00Z",
      "version": "v1"
    },
    "error": null
  }
  ```
- **Form Requests:** Every endpoint validates incoming parameters with strict validation rules before hitting controller logic.
- **Database Abstraction:** Eloquent ORM with eager loading (`with(...)`) to eliminate N+1 queries across complex relationships (e.g., questions with choices, kanji with readings).

---

## 5. Offline & Synchronization Architecture

```mermaid
sequenceDiagram
    autonumber
    actor Learner as User (Mobile App)
    participant LocalDB as Local SQLite / IndexedDB
    participant SyncManager as Client Sync Engine
    participant API as Laravel /api/v1/sync
    participant DB as Backend MySQL

    Learner->>LocalDB: Complete Quiz (Store attempt locally)
    LocalDB-->>Learner: Update UI instantly (Optimistic UI)
    Note over SyncManager: Network transitions to ONLINE
    SyncManager->>LocalDB: Fetch pending progress logs
    SyncManager->>API: POST /api/v1/sync (Batch payload)
    API->>DB: Process inside DB Transaction
    DB-->>API: Confirm writes
    API-->>SyncManager: Sync Receipt & Server State Updates
    SyncManager->>LocalDB: Mark logs as synced
```

- **Conflict Resolution:** Last-Write-Wins (LWW) utilizing monotonic timestamps, with server-side reconciliation ensuring no progress regression.
- **Idempotency:** Every sync payload includes a unique client-generated UUID `sync_batch_id` preventing duplicate progress increments.
