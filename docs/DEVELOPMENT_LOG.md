# Development Log: Japanese Learning App (JLPT N5–N3)

This document tracks all sequential development steps, architectural decisions, and verification milestones in chronological order.

---

## Step Index

| Step ID | Date | Phase | Task Summary | Author / Role | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| [STEP-001](#step-001-project-discovery-git-baseline-and-planning-documentation) | 2026-10-25 | Phase 1 & 2 | Project discovery, Git initialization, planning documentation baseline, and workflow setup | Senior Architect / AI | **COMPLETED** |
| [STEP-002](#step-002-core-project-foundation-astro--tailwind--laravel-11) | 2026-10-25 | Phase 3 | Core project foundation: Astro + Tailwind + React frontend and Laravel 11 REST API backend with Sanctum | Senior Architect / AI | **COMPLETED** |
| [STEP-003](#step-003-database-migrations--seeds-baseline) | 2026-10-25 | Phase 3 | Database migrations and seeds: users, kana, vocabulary, kanji, grammar, progress, bookmarks | Senior Architect / AI | **COMPLETED** |
| [STEP-004](#step-004-authentication-api--sanctum-token-management) | 2026-10-29 | Phase 3 | Authentication API & Sanctum: register, login, logout, profile preferences, account deletion | Senior Architect / AI | **COMPLETED** |

---

## Detailed Step Records

### STEP-001: Project Discovery, Git Baseline, and Planning Documentation

- **Step ID:** `STEP-001`
- **Date:** 2026-10-25
- **Phase:** Phase 1 (Project Discovery) & Phase 2 (Planning)
- **Status:** **COMPLETED**

#### 1. Objective
Establish the project's engineering and architectural foundation without altering existing user specifications. Initialize the local Git repository on branch `main`, inspect the workspace, create standard project `.gitignore`, and generate comprehensive architectural and planning documentation (documents 01 through 10) alongside operational logs (`DEVELOPMENT_LOG.md`, `GIT_HISTORY.md`).

#### 2. Project State & Inspection
- **Directory:** `/Users/kyawwaiyan/Documents/my-Home-tech/jp-language`
- **Existing Files:** `main_doc.txt` (Master prompt and product specification preserved unmodified).
- **Git Status:** Initialized empty Git repository on branch `main`.
- **Remote Status:** No remote repository URL configured initially. Blockers documented and reported.
- **Uncommitted User Changes:** `main_doc.txt` safely identified and retained without modification.

#### 3. Core Architecture Decisions
- **Frontend:** Astro + TypeScript + Tailwind CSS with React interactive islands (flashcards, quiz engines, exam countdowns).
- **Mobile Container:** Capacitor for Android WebView packaging with zero microphone permissions.
- **Backend:** Laravel 11 REST API with PHP 8.3, MySQL, and Laravel Sanctum token/session authentication.
- **Languages:** Primary interface strictly English; learning content fully supports Japanese, English, and Burmese.
- **Mandatory Feature Exclusions:** Speaking practice, voice recording, microphone permissions, and pronunciation assessment are strictly excluded.
- **Mandatory Feature Inclusions:** Listening practice with audio playback and comprehension questions; user authentication with guest exploration mode.

#### 4. Artifacts Created
- `.gitignore`: Standard exclusion rules for Astro, Laravel, Android, and macOS artifacts.
- `docs/01_project_overview.md`: Executive summary, target learners, and core design principles.
- `docs/02_requirements.md`: Functional and non-functional requirements, explicit exclusions.
- `docs/03_architecture.md`: High-level system architecture, client/server diagrams, and offline sync model.
- `docs/04_database_design.md`: Normalized schema definitions, ER diagram, and transaction boundaries.
- `docs/05_api_specification.md`: Laravel REST API endpoints under `/api/v1/`, envelope standards, and payloads.
- `docs/06_ui_ux_design.md`: Mobile-first UX guidelines, typography stacks, and design tokens.
- `docs/07_development_roadmap.md`: Phased roadmap and prioritized task backlog (TASK-001 to TASK-015).
- `docs/08_testing_strategy.md`: Testing pyramid, Vitest, Pest, and the 13 mandatory E2E test scenarios.
- `docs/09_security_guidelines.md`: Sanctum token handling, Android permission bounds, and data privacy.
- `docs/10_content_management.md`: Educational content lifecycle and question bank licensing protocol.
- `docs/DEVELOPMENT_LOG.md`: Chronological milestone tracker.
- `docs/GIT_HISTORY.md`: Commit ledger and Git operational guidelines.

#### 5. Verification & Testing
- Git repository status verified via `git status`.
- Preservation of original `main_doc.txt` confirmed.
- Documentation integrity checked with markdown link and format validation.
- Initial root commit hash: `809645c` (Branch: `main`).

---

### STEP-002: Core Project Foundation (Astro + Tailwind + Laravel 11)

- **Step ID:** `STEP-002`
- **Date:** 2026-10-25
- **Phase:** Phase 3 (Foundation)
- **Status:** **COMPLETED**

#### 1. Objective
Scaffold and verify the core dual-tier application foundation:
1. `frontend/`: Astro 5 with TypeScript strict mode, React 19 integration (`@astrojs/react`), Tailwind CSS v4 (`@tailwindcss/vite`), and Vitest test runner.
2. `backend/`: Laravel 11 REST API framework with PHP 8.3+, Laravel Sanctum token auth, API routing under `/api/v1/`, and PHPUnit/Pest testing suite.

#### 2. Architecture & Implementation Highlights
- **Frontend Directory Structure:**
  - `frontend/src/layouts/Layout.astro`: Base layout importing Tailwind global stylesheet and Google Fonts (Inter, Noto Sans JP, Noto Sans Myanmar).
  - `frontend/src/pages/index.astro`: Mobile-first responsive foundation dashboard.
  - `frontend/src/styles/global.css`: Tailwind CSS entrypoint.
  - `frontend/src/tests/smoke.test.ts`: Vitest test verifying JLPT level configurations and language policies.
  - `frontend/.env.example`: Public app environment configuration.
- **Backend Directory Structure:**
  - `backend/routes/api.php`: Configured `/api/v1/health` and Sanctum `/api/v1/user` routes.
  - `backend/app/Models/User.php`: Integrated `HasApiTokens` trait for multi-device authentication.
  - `backend/tests/Feature/HealthCheckTest.php`: Feature test asserting standard JSON envelope on health endpoint.
  - `backend/.env.example`: Standardized environment configuration template with `APP_NAME="Japanese Learning App"`.

#### 3. Verification & Testing
- `frontend`: Executed `npm test` -> 3 tests passed (0 failures).
- `frontend`: Executed `npm run build` -> static build succeeded in 538ms (`dist/index.html`).
- `backend`: Executed `php artisan test` -> 3 tests passed, 4 assertions (HealthCheckTest, ExampleTest).
- `.gitignore`: Verified clean separation with zero leakage of `node_modules`, `vendor`, or `.env`.

#### 4. Next Steps
- Await user review and approval for STEP-002.
- Proceed to **TASK-003 (STEP-003)**: Database Migrations & Seeds Baseline (normalized tables for users, kana, vocabulary, kanji, grammar).

---

### STEP-003: Database Migrations & Seeds Baseline

- **Step ID:** `STEP-003`
- **Date:** 2026-10-25
- **Phase:** Phase 3 (Foundation / Persistence Tier)
- **Status:** **COMPLETED**

#### 1. Objective
Design, implement, and verify the normalized database schema and seeders for core educational content:
1. Migrations for `user_profiles`, `kana_characters`, `vocabulary`, `vocabulary_examples`, `kanji`, `kanji_readings`, `kanji_examples`, `grammar_lessons`, `grammar_examples`, `user_vocabulary_progress`, `user_kanji_progress`, `user_grammar_progress`, and `bookmarks`.
2. Eloquent models with typed casts and relational linkages.
3. Seeders for Hiragana/Katakana (92 characters), verified JLPT N5 vocabulary, JLPT N5 kanji, and JLPT N5 grammar lessons with Japanese, English, and Burmese content.
4. Zero tables or schema for voice recordings, speech assessment, or microphone capture (strict exclusion compliance).

#### 2. Architecture & Implementation Highlights
- **Migrations:**
  - `2026_10_25_140000_create_user_profiles_table.php`: Profile extension for learning preferences, streak tracking, and daily study goals.
  - `2026_10_25_140001_create_kana_characters_table.php`: Hiragana & Katakana character tables with romaji, stroke counts, and audio references.
  - `2026_10_25_140002_create_vocabulary_tables.php`: Normalized vocabulary with composite indexes and 1:N example sentences with bilingual translations.
  - `2026_10_25_140003_create_kanji_tables.php`: Normalized kanji table with separate readings (`onyomi`, `kunyomi`) and compound examples.
  - `2026_10_25_140004_create_grammar_tables.php`: Structured grammar lessons with variation examples (`positive`, `negative`, `past`, `dialogue`).
  - `2026_10_25_140005_create_user_progress_and_bookmark_tables.php`: Progress trackers and polymorphic bookmarks with cascading deletes.
- **Eloquent Models:** `UserProfile`, `KanaCharacter`, `Vocabulary`, `VocabularyExample`, `Kanji`, `KanjiReading`, `KanjiExample`, `GrammarLesson`, `GrammarExample`, `UserVocabularyProgress`, `UserKanjiProgress`, `UserGrammarProgress`, `Bookmark`.
- **Seeders:** `KanaSeeder` (92 kana), `VocabularySeeder` (N5 core words with Burmese translations), `KanjiSeeder` (N5 kanji with readings and compounds), `GrammarSeeder` (N5 core grammar with explanations and variations).

#### 3. Verification & Testing
- `backend`: Executed `php artisan migrate` -> 6 migrations executed successfully.
- `backend`: Executed `php artisan db:seed` -> 4 seeders executed cleanly.
- `backend`: Executed `php artisan migrate:rollback && php artisan migrate && php artisan db:seed` -> Verified clean teardown and reconstruction.
- `backend`: Executed `php artisan test` -> 9 tests passed, 40 assertions (0 failures), covering models, seeders, relationships, and cascading deletes.
- `frontend`: Executed `npm test` -> 3 tests passed (0 failures).

#### 4. Next Steps
- Await user review and approval for STEP-003.
- Proceed to **TASK-004 (STEP-004)**: Authentication API & Sanctum (Registration, Login, Profile preferences, Token issuance, and Guest exploration mode).

---

### STEP-004: Authentication API & Sanctum Token Management

- **Step ID:** `STEP-004`
- **Date:** 2026-10-29
- **Phase:** Phase 3 (Foundation / API Layer)
- **Status:** **COMPLETED**

#### 1. Objective
Implement and verify complete authentication and user profile management via Laravel Sanctum:
1. User registration with server-side validation, password hashing, automated profile creation (`N5`/`N4`/`N3`), and Sanctum token issuance.
2. User login with credential verification and device token issuance.
3. User logout with active personal access token revocation.
4. Profile management (`GET` / `PUT /api/v1/profile`) allowing users to read and update learning preferences and daily study goals.
5. Complete account deletion (`DELETE /api/v1/profile` or `/api/v1/auth/delete-account`) cascading user profile, progress records, and bookmarks.
6. Guest exploration mode support with unauthenticated access for public content while securing private profile and progress endpoints with HTTP 401 unauthorized envelopes.

#### 2. Architecture & Implementation Highlights
- **Form Requests with Consistent JSON Envelopes:**
  - `RegisterRequest.php`: Validates `name`, `email` (unique), `password` (min 8 chars, confirmed), `jlpt_target_level` (in N5, N4, N3), and `daily_goal_minutes`.
  - `LoginRequest.php`: Validates credentials and optional `device_name`.
  - `UpdateProfileRequest.php`: Validates selective updates for user name and profile targets.
- **Resource Transformer:**
  - `UserResource.php`: Returns standardized user object with nested profile attributes, ISO-8601 timestamps, and zero password/token leakage.
- **Controllers & Routing:**
  - `AuthController.php`: Atomic database transaction handling registration, authentication verification, token generation, token revocation on logout, and cascading account deletion.
  - `ProfileController.php`: Manages profile retrieval and updates inside transactional boundaries.
  - `routes/api.php`: Configured public `/api/v1/auth/*` routes and protected `/api/v1/profile` routes.
- **Global Error Envelope:**
  - `bootstrap/app.php`: Custom `AuthenticationException` renderer returning standardized `{success: false, error: {code: "UNAUTHORIZED", message: "..."}}` 401 responses for API requests.

#### 3. Verification & Testing
- `backend`: Executed `php artisan test` -> 18 tests passed, 73 assertions (0 failures), verifying registration, login, logout token revocation, validation errors, profile retrieval/update, cascading account deletion, and 401 protection.
- `frontend`: Executed `npm test` -> 3 tests passed (0 failures).

#### 4. Next Steps
- Await user review and approval for STEP-004.
- Proceed to **TASK-005 (STEP-005)**: UI Design System & Navigation (Astro mobile-first layout with bottom navigation bar: Home, Learn, Practice, Exams, Profile, and multilingual typography).
