# 07. Development Roadmap & Task Backlog

## 1. Phased Development Lifecycle

The project follows a disciplined, incremental delivery lifecycle:

```text
Phase 1: Project Discovery & Architecture (Current)
   ↓
Phase 2: Planning & Documentation Baseline
   ↓
Phase 3: Foundation (Project Setup, Astro, Tailwind, Laravel API, MySQL)
   ↓
Phase 4: Incremental Feature Development (One approved feature at a time)
   ↓
Phase 5: Full Integration & Offline Synchronization
   ↓
Phase 6: Android Packaging (Capacitor Build & Verification)
   ↓
Phase 7: Production Release Preparation
```

---

## 2. Prioritized Task Backlog

| Task ID | Feature / Module | Description | Dependencies | Priority | Acceptance Criteria | Test Requirements | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TASK-001** | Documentation & Git Workflow Baseline | Establish mandatory documentation structure, Git repository, and initial logs (`DEVELOPMENT_LOG.md`, `GIT_HISTORY.md`). | None | P0 (Critical) | All 10 docs present, Git tracked, sequential step assigned. | Doc checks, Git status verification. | **Completed** |
| **TASK-002** | Core Project Foundation | Initialize Astro + TypeScript + Tailwind frontend skeleton and Laravel 11 REST API skeleton with MySQL config. | TASK-001 | P0 | Both frontend and backend boot cleanly; `.env.example` ready. | Smoke tests, dev server launch test. | **Completed** |
| **TASK-003** | Database Migrations & Seeds Baseline | Define normalized migrations for users, kana, vocabulary, kanji, grammar, and sample N5 seeds. | TASK-002 | P0 | Migrations run with foreign keys and indexes; sample seeds populate. | Migration rollback and seeding tests. | **Completed** |
| **TASK-004** | Authentication API & Sanctum | Implement user registration, login, logout, token issuance, and guest exploration mode. | TASK-003 | P0 | Validated registration, login returns token, unauthorized routes blocked. | Sanctum feature tests, validation tests. | **Completed** |
| **TASK-005** | UI Design System & Navigation | Create Astro layout with mobile-first bottom navigation (Home, Learn, Practice, Exams, Profile). | TASK-002 | P1 | Responsive navigation, correct typography (JP/MY/EN), dark/light mode tokens. | Component snapshot & responsiveness tests. | Pending |
| **TASK-006** | Home Dashboard Module | Develop English dashboard with streak counters, study goals, continue learning, and daily review cards. | TASK-004, TASK-005 | P1 | Displays real user stats when logged in, clean demo state for guests. | Dashboard API integration tests. | Pending |
| **TASK-007** | Kana (Hiragana & Katakana) Lessons | Build character charts, stroke visuals, audio pronunciation player, and recognition matching quizzes. | TASK-005 | P1 | Full 46 kana + variations, audio plays cleanly, no mic permissions. | Kana quiz logic unit tests. | Pending |
| **TASK-008** | N5–N3 Vocabulary Learning & Flashcards | Implement vocabulary lists with filters, interactive flashcards, multi-mode quizzes, and SRS progress. | TASK-003, TASK-005 | P1 | Filter by level/category, JP->EN/MY quizzes, progress status saved. | Vocabulary API and React component tests. | Pending |
| **TASK-009** | N5–N3 Kanji Learning Module | Build kanji lists with radicals, stroke counts, onyomi/kunyomi readings, and meaning quizzes. | TASK-003, TASK-005 | P1 | Kanji cards display clearly, readings categorized, quizzes function. | Kanji unit tests and API tests. | Pending |
| **TASK-010** | N5–N3 Grammar Guide & Exercises | Implement grammar lesson view with conjugation rules, positive/negative/past examples, and fill-in quizzes. | TASK-003, TASK-005 | P1 | Clear structure breakdowns, natural dialogues, answer explanations. | Grammar API tests and quiz logic tests. | Pending |
| **TASK-011** | Daily Conversation & Listening Practice | Build situational dialogues with audio playback controls (speed toggle, replay) and comprehension questions. | TASK-003, TASK-005 | P1 | Audio playback works, transcripts toggle, questions scored, zero mic access. | Audio player lifecycle and score tests. | Pending |
| **TASK-012** | JLPT Mock Examination Engine | Implement timed/untimed mock exams for N5, N4, and N3 with configurable templates and wrong-answer reviews. | TASK-003, TASK-008, TASK-010 | P1 | Strict timer countdown, section navigation, score calculation, licensing noted. | Exam submission and scoring tests. | Pending |
| **TASK-013** | Offline Storage & Sync Engine | Implement local caching via IndexedDB/SQLite and batch synchronization via `/api/v1/sync`. | TASK-004, TASK-008, TASK-012 | P0 | Progress saved offline, syncs automatically on reconnect, idempotency verified. | Offline simulation tests, sync unit tests. | Pending |
| **TASK-014** | Capacitor Android Packaging | Configure Capacitor 6, build Android WebView container, verify native back button and offline storage. | TASK-005, TASK-013 | P1 | Android build succeeds, runs smoothly on emulator/device without audio permissions. | Android lifecycle and permission audit. | Pending |
| **TASK-015** | E2E Testing & Release Verification | Execute the 13 required End-to-End test scenarios across web and Android builds. | All previous | P0 | All 13 test scenarios pass without manual bypass. | Playwright E2E and Pest backend suites. | Pending |

---

## 3. Approval Gate Protocol

In accordance with Section 25 of the Master Specification:
- **No task starts automatically.**
- Each task requires explicit user review and approval before code execution.
- Work is completed, verified, documented in `docs/DEVELOPMENT_LOG.md` and `docs/GIT_HISTORY.md`, and committed sequentially.
