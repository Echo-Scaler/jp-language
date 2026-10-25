# 02. Product Requirements & Specifications

## 1. Functional Requirements

### 1.1 Authentication & User Management
- **User Registration & Login:** Email/password authentication secured via Laravel Sanctum.
- **Guest Learning Mode:** Unregistered users can freely browse selected N5/N4 lessons and take demo quizzes.
- **Persistent Sessions & Tokens:** Token-based authentication for Android (Capacitor Secure Storage) and secure cookies/tokens for Web.
- **User Profile & Learning Preferences:**
  - Target JLPT level selection (N5, N4, N3).
  - Daily study goal (e.g., 10 mins, 20 mins, 30 mins).
  - Account deletion conforming to privacy regulations.

### 1.2 Home Dashboard
- Real-time study metrics: Daily Streak, Weekly Study Time, Items Due for Review.
- Shortcuts: Continue Learning, Daily Vocabulary, Daily Kanji, Daily Grammar, Quick Practice Quiz, JLPT Mock Exam.
- Sample vs. Live Data: Early UI states must distinguish placeholder demo metrics from authenticated user data.

### 1.3 Kana (Hiragana & Katakana)
- Interactive 46-character grids with dakuten, handakuten, and youon variations.
- Audio playback for character pronunciation.
- Character-to-reading matching quizzes and stroke order visual guides.
- Strict constraint: No handwriting capture or microphone recording.

### 1.4 Vocabulary Module (N5, N4, N3)
- Structured data model:
  - Japanese word (kanji form where applicable)
  - Hiragana / Katakana readings
  - Romaji (optional learning aid)
  - English & Burmese definitions
  - Part of speech & JLPT level tag
  - Japanese example sentence with English & Burmese translations
  - Audio pronunciation asset reference
- Study modes: Interactive flashcards, JP->EN, JP->MY, EN->JP, audio quizzes, fill-in-the-blank.
- Spaced Repetition System (SRS) statuses: `New`, `Learning`, `Difficult`, `Mastered`.

### 1.5 Kanji Module (N5, N4, N3)
- Character details: Onyomi, Kunyomi, Stroke count, Radicals, Meaning (EN & MY), Memory mnemonics.
- Compound vocabulary words showcasing the kanji in context.
- Meaning quizzes, reading quizzes, and radical identification.

### 1.6 Grammar Module (N5, N4, N3)
- Comprehensive lesson structure:
  1. Pattern title & JLPT level
  2. English & Burmese structural explanations
  3. Formation / Conjugation rules
  4. Positive, Negative, and Past tense examples
  5. Real-life Japanese dialogues with bilingual translations
  6. Common pitfall warnings and comparisons with similar grammar points
  7. Practice exercises with detailed answer rationale

### 1.7 Daily Conversation & Listening Practice
- Situational themes: Greetings, Shopping, Dining, Train Stations, Hospitals, Job Interviews, Keigo.
- Audio player with play, pause, seek, replay, and playback speed controls (0.75x, 1.0x, 1.25x).
- Toggleable Japanese transcript, English translation, and Burmese translation.
- Listening comprehension questions based on audio dialogues.

### 1.8 JLPT Mock Examinations & Question Bank
- Configurable exam templates conforming to official JLPT section structure and time limits.
- Supports Vocabulary, Kanji, Grammar, Reading Comprehension, and Listening Comprehension.
- Question bank tracks source provenance:
  1. Official published samples
  2. Legally reusable historical questions
  3. Original JLPT-style practice items
- Wrong-answer review with in-depth bilingual explanations and historical scoring analytics.

### 1.9 Offline Learning & Synchronization
- Local storage of downloaded vocabulary sets, kanji packs, grammar units, and reading passages.
- Offline quiz completion and progress caching.
- Conflict-safe synchronization with backend `/api/v1/sync` upon online reconnection.

---

## 2. Mandatory Feature Exclusions

To ensure strict compliance with project architectural boundaries, the following features are **explicitly excluded**:
- **NO Speaking Practice Screens**
- **NO Voice Recording or Audio Input**
- **NO Microphone Permissions** requested on Android or Web
- **NO Pronunciation Assessment or Speech-to-Text Scoring**
- **NO Backend Tables or APIs for User Audio Uploads**

---

## 3. Non-Functional Requirements

- **Localization:** UI default is strictly English; Educational content supports Japanese, English, and Burmese (Unicode standard).
- **Mobile-First Responsive Design:** Optimized for touch targets (minimum 44x44px), high contrast (WCAG AA), and fast loading.
- **Performance:** Sub-second client page loads, fast asset caching, and lazy loading for audio files.
- **Security:** Passwords hashed with Bcrypt/Argon2; Sanctum API tokens; strict input validation via Laravel Form Requests; zero sensitive data in logs.
