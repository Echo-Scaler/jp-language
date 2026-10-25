# 08. Testing Strategy & Quality Assurance Plan

## 1. Testing Pyramid & Tooling

To ensure architectural integrity, reliability, and security across both Web and Android platforms, the project adopts a multi-tier testing strategy:

```mermaid
graph TD
    subgraph E2E Tier
        PW["Playwright (Web E2E Scenarios 1–13)"]
        CapTest["Android Device & Emulator Verification"]
    end

    subgraph Integration Tier
        PestAPI["Pest / PHPUnit (Laravel API & Auth Integration)"]
        SyncTest["Offline Sync & Conflict Tests"]
    end

    subgraph Unit & Component Tier
        Vitest["Vitest + Testing Library (React & Astro Island Logic)"]
        PestUnit["Pest Unit Tests (Models, Services, Scorer)"]
    end

    PW --> PestAPI
    CapTest --> SyncTest
    PestAPI --> PestUnit
    SyncTest --> Vitest
```

- **Frontend Unit & Component Testing:** **Vitest** + **@testing-library/react** for testing state hooks, SRS interval calculations, quiz score reducers, and audio player state transitions.
- **Backend Testing:** **Pest PHP** (or PHPUnit) for endpoint status codes, Form Request validation rules, Sanctum authentication gates, exam scoring algorithms, and database transactions.
- **End-to-End Testing:** **Playwright** for complete user journeys, offline toggle emulation, and cross-browser rendering.
- **Mobile Native Audit:** Android Studio linting and Capacitor permission audits to strictly guarantee zero microphone permission declarations.

---

## 2. Mandatory End-to-End Test Scenarios

The following 13 test scenarios must pass completely before production release:

1. **Guest Lesson Access:** A guest user can open and read an allowed N5 vocabulary or grammar lesson without prompting for login.
2. **Registration & Login:** A new user can register with valid credentials, receive an auth token, and log in securely.
3. **Vocabulary Quiz Flow:** A learner can take a 10-question vocabulary quiz, receive instant feedback with bilingual explanations, and view final score summary.
4. **Bookmark Management:** A user can bookmark and unbookmark vocabulary words and kanji, verifying persistence across sessions.
5. **Grammar Lesson Completion:** A user can read a grammar lesson, inspect positive/negative/past conjugations, and mark the lesson completed.
6. **Listening Audio Playback:** A user can play dialogue audio, toggle playback speed, and answer listening comprehension questions.
7. **Timed JLPT Mock Exam:** A user can start an N5/N4 mock exam, navigate sections with an active countdown timer, and submit before expiration.
8. **Wrong-Answer Review:** After exam submission, the user can inspect each missed question with detailed English and Burmese explanations.
9. **Offline Progress Persistence:** When network connectivity is disabled, quiz progress and bookmarks save locally without data loss.
10. **Reconnection & Synchronization:** When connectivity is restored, pending progress syncs with `/api/v1/sync` without duplication.
11. **Authorization Gate:** An unauthorized user attempting to access private progress endpoints receives a `401 Unauthorized` or `403 Forbidden` response.
12. **Content Admin Publishing:** An administrator can transition draft educational content through review and publication.
13. **Zero Microphone Android Audit:** The Android APK runs all features smoothly with zero audio recording or microphone permission requests.

---

## 3. Execution Rules

- **No False Positives:** Never claim a test has passed unless the test runner was executed and output verified.
- **Regression Prevention:** All regression fixes must be accompanied by an automated unit or integration test reproducing and resolving the defect.
- **CI Pipeline:** GitHub Actions workflow executing Vitest, Pest, and Playwright tests on every pull request targeting `main`.
