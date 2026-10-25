# 04. Database Design & Entity-Relationship Specifications

## 1. Overview & Principles

The database design strictly decouples **Learning Content** from **User Progress and Activity**. This guarantees that content updates (adding new vocabulary, grammar points, or correcting typos) do not invalidate or corrupt existing learner records.

Key architectural rules:
- **Foreign Keys & Referential Integrity:** All relational linkages utilize indexed foreign keys with appropriate `CASCADE` or `RESTRICT` rules.
- **Indexes:** High-frequency query columns (`jlpt_level`, `category_id`, `user_id`, `status`) are explicitly indexed.
- **Transactions:** Multi-table writes (such as mock exam submissions and sync batches) are executed inside atomic database transactions.
- **Exclusion Compliance:** Zero tables for voice recordings, audio uploads, or pronunciation scoring.

---

## 2. Entity-Relationship Diagram

```mermaid
erDiagram
    USERS ||--o| USER_PROFILES : has
    USERS ||--o{ USER_VOCABULARY_PROGRESS : tracks
    USERS ||--o{ USER_KANJI_PROGRESS : tracks
    USERS ||--o{ USER_GRAMMAR_PROGRESS : tracks
    USERS ||--o{ BOOKMARKS : creates
    USERS ||--o{ LEARNING_SESSIONS : records
    USERS ||--o{ EXAM_ATTEMPTS : takes

    VOCABULARY ||--o{ VOCABULARY_EXAMPLES : contains
    VOCABULARY ||--o{ USER_VOCABULARY_PROGRESS : referenced_by
    KANJI ||--o{ KANJI_READINGS : contains
    KANJI ||--o{ KANJI_EXAMPLES : contains
    KANJI ||--o{ USER_KANJI_PROGRESS : referenced_by

    GRAMMAR_LESSONS ||--o{ GRAMMAR_EXAMPLES : contains
    GRAMMAR_LESSONS ||--o{ USER_GRAMMAR_PROGRESS : referenced_by

    CONVERSATION_LESSONS ||--o{ CONVERSATION_DIALOGUES : contains
    QUESTION_BANKS ||--o{ QUESTIONS : organizes
    QUESTIONS ||--o{ QUESTION_CHOICES : has
    EXAM_TEMPLATES ||--o{ EXAM_ATTEMPTS : instantiated_by
    EXAM_ATTEMPTS ||--o{ EXAM_ANSWERS : records
```

---

## 3. Detailed Table Schemas

### 3.1 Users & Profiles
- `users`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `name`: VARCHAR(255) NOT NULL
  - `email`: VARCHAR(255) NOT NULL UNIQUE
  - `password`: VARCHAR(255) NOT NULL
  - `remember_token`: VARCHAR(100) NULL
  - `created_at`, `updated_at`: TIMESTAMP
- `user_profiles`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `user_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `users(id)` ON DELETE CASCADE
  - `jlpt_target_level`: ENUM('N5', 'N4', 'N3') NOT NULL DEFAULT 'N5'
  - `daily_goal_minutes`: INT UNSIGNED NOT NULL DEFAULT 15
  - `learning_streak_days`: INT UNSIGNED NOT NULL DEFAULT 0
  - `last_study_date`: DATE NULL
  - `created_at`, `updated_at`: TIMESTAMP

### 3.2 Kana Characters
- `kana_characters`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `character_type`: ENUM('hiragana', 'katakana') NOT NULL
  - `romaji`: VARCHAR(10) NOT NULL
  - `character`: VARCHAR(10) NOT NULL
  - `stroke_count`: TINYINT UNSIGNED NOT NULL DEFAULT 1
  - `audio_url`: VARCHAR(255) NULL
  - `sort_order`: SMALLINT UNSIGNED NOT NULL DEFAULT 0

### 3.3 Vocabulary & Examples
- `vocabulary`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `word`: VARCHAR(100) NOT NULL
  - `reading`: VARCHAR(100) NOT NULL
  - `romaji`: VARCHAR(100) NULL
  - `meaning_en`: TEXT NOT NULL
  - `meaning_my`: TEXT NOT NULL
  - `part_of_speech`: VARCHAR(50) NOT NULL
  - `jlpt_level`: ENUM('N5', 'N4', 'N3') NOT NULL
  - `category`: VARCHAR(50) NOT NULL
  - `difficulty`: TINYINT UNSIGNED NOT NULL DEFAULT 1
  - `audio_url`: VARCHAR(255) NULL
  - `created_at`, `updated_at`: TIMESTAMP
- `vocabulary_examples`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `vocabulary_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `vocabulary(id)` ON DELETE CASCADE
  - `sentence_jp`: TEXT NOT NULL
  - `sentence_reading`: TEXT NULL
  - `sentence_en`: TEXT NOT NULL
  - `sentence_my`: TEXT NOT NULL

### 3.4 Kanji, Readings & Examples
- `kanji`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `character`: VARCHAR(10) NOT NULL UNIQUE
  - `meaning_en`: VARCHAR(255) NOT NULL
  - `meaning_my`: VARCHAR(255) NOT NULL
  - `stroke_count`: TINYINT UNSIGNED NOT NULL
  - `radical`: VARCHAR(10) NULL
  - `jlpt_level`: ENUM('N5', 'N4', 'N3') NOT NULL
  - `mnemonic_tip`: TEXT NULL
  - `stroke_order_svg_url`: VARCHAR(255) NULL
  - `created_at`, `updated_at`: TIMESTAMP
- `kanji_readings`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `kanji_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `kanji(id)` ON DELETE CASCADE
  - `reading_type`: ENUM('onyomi', 'kunyomi') NOT NULL
  - `reading`: VARCHAR(50) NOT NULL
  - `romaji`: VARCHAR(50) NOT NULL
- `kanji_examples`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `kanji_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `kanji(id)` ON DELETE CASCADE
  - `word`: VARCHAR(100) NOT NULL
  - `reading`: VARCHAR(100) NOT NULL
  - `meaning_en`: VARCHAR(255) NOT NULL
  - `meaning_my`: VARCHAR(255) NOT NULL

### 3.5 Grammar Lessons & Examples
- `grammar_lessons`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `pattern`: VARCHAR(150) NOT NULL
  - `jlpt_level`: ENUM('N5', 'N4', 'N3') NOT NULL
  - `meaning_en`: TEXT NOT NULL
  - `meaning_my`: TEXT NOT NULL
  - `structure`: TEXT NOT NULL
  - `conjugation_notes`: TEXT NULL
  - `common_mistakes`: TEXT NULL
  - `sort_order`: SMALLINT UNSIGNED NOT NULL DEFAULT 0
  - `created_at`, `updated_at`: TIMESTAMP
- `grammar_examples`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `grammar_lesson_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `grammar_lessons(id)` ON DELETE CASCADE
  - `sentence_jp`: TEXT NOT NULL
  - `sentence_reading`: TEXT NULL
  - `sentence_en`: TEXT NOT NULL
  - `sentence_my`: TEXT NOT NULL
  - `variation_type`: ENUM('positive', 'negative', 'past', 'dialogue') NOT NULL DEFAULT 'positive'

### 3.6 Conversations & Dialogues
- `conversation_lessons`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `title`: VARCHAR(255) NOT NULL
  - `situation`: VARCHAR(255) NOT NULL
  - `jlpt_level`: ENUM('N5', 'N4', 'N3') NOT NULL
  - `cultural_note`: TEXT NULL
  - `audio_url`: VARCHAR(255) NULL
  - `created_at`, `updated_at`: TIMESTAMP
- `conversation_dialogues`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `conversation_lesson_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `conversation_lessons(id)` ON DELETE CASCADE
  - `speaker_name`: VARCHAR(50) NOT NULL
  - `japanese_text`: TEXT NOT NULL
  - `reading_text`: TEXT NULL
  - `english_text`: TEXT NOT NULL
  - `burmese_text`: TEXT NOT NULL
  - `sort_order`: SMALLINT UNSIGNED NOT NULL DEFAULT 0

### 3.7 Question Bank, Mock Exams & Progress
- `question_banks`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `title`: VARCHAR(255) NOT NULL
  - `source_type`: ENUM('official_sample', 'reusable_historical', 'original_practice') NOT NULL
  - `license_info`: VARCHAR(255) NOT NULL
- `questions`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `question_bank_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `question_banks(id)`
  - `jlpt_level`: ENUM('N5', 'N4', 'N3') NOT NULL
  - `category`: ENUM('vocabulary', 'kanji', 'grammar', 'reading', 'listening') NOT NULL
  - `prompt_jp`: TEXT NOT NULL
  - `reading_passage`: TEXT NULL
  - `audio_url`: VARCHAR(255) NULL
  - `explanation_en`: TEXT NOT NULL
  - `explanation_my`: TEXT NOT NULL
- `question_choices`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `question_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `questions(id)` ON DELETE CASCADE
  - `choice_text`: TEXT NOT NULL
  - `is_correct`: BOOLEAN NOT NULL DEFAULT FALSE
  - `sort_order`: TINYINT UNSIGNED NOT NULL DEFAULT 0

### 3.8 User Progress Tracking & Synchronization
- `user_vocabulary_progress`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `user_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `users(id)` ON DELETE CASCADE
  - `vocabulary_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `vocabulary(id)` ON DELETE CASCADE
  - `status`: ENUM('new', 'learning', 'difficult', 'mastered') NOT NULL DEFAULT 'new'
  - `review_count`: INT UNSIGNED NOT NULL DEFAULT 0
  - `next_review_at`: TIMESTAMP NULL
  - `last_reviewed_at`: TIMESTAMP NULL
  - UNIQUE(`user_id`, `vocabulary_id`)
- `bookmarks`:
  - `id`: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `user_id`: BIGINT UNSIGNED NOT NULL FOREIGN KEY -> `users(id)` ON DELETE CASCADE
  - `bookmarkable_type`: VARCHAR(100) NOT NULL
  - `bookmarkable_id`: BIGINT UNSIGNED NOT NULL
  - `created_at`: TIMESTAMP
  - UNIQUE(`user_id`, `bookmarkable_type`, `bookmarkable_id`)
