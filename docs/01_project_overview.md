# 01. Project Overview: Japanese Learning App (JLPT N5–N3)

## 1. Executive Summary

**Japanese Learning App** is an educational platform designed specifically for Burmese-speaking Japanese language learners. It covers the core levels of the Japanese Language Proficiency Test (JLPT): **N5 (Beginner)**, **N4 (Upper Beginner)**, and **N3 (Intermediate)**.

The system is architected as a cross-platform solution:
1. **Responsive Web Application** built with **Astro**, **TypeScript**, **Tailwind CSS**, and **React** (for interactive components).
2. **Android Mobile Application** packaged using **Capacitor** for native deployment.
3. **Backend REST API** built with **Laravel 11 (PHP 8.3+)**, **MySQL**, and **Laravel Sanctum**.

---

## 2. Target Users

- **Burmese-Speaking Learners:** Native or fluent Burmese speakers seeking clear explanations of Japanese grammar nuances, kanji meanings, and vocabulary in both English and Burmese.
- **JLPT N5 Aspirants:** Beginners mastering Hiragana, Katakana, basic kanji (~100), core vocabulary (~800 words), and elementary sentence structures.
- **JLPT N4 Aspirants:** Learners expanding grammar competence (passives, causatives, conditionals, honorifics), ~300 kanji, and ~1,500 vocabulary words.
- **JLPT N3 Aspirants:** Intermediate learners bridging everyday Japanese and formal discourse, covering complex grammar patterns, ~650 kanji, and ~3,750 vocabulary words.
- **Everyday & Professional Japanese Learners:** Individuals aiming to acquire practical daily conversation skills, Keigo, and cultural context.

---

## 3. Core Principles & Philosophy

1. **English-First Interface, Multilingual Learning Content:**
   - The user interface (menus, buttons, notifications, settings, labels) is strictly in **English**.
   - Educational content seamlessly supports **Japanese** (kanji + kana readings), **English explanations/meanings**, and **Burmese explanations/meanings**.
2. **Strict Exclusion of Speaking Practice:**
   - The application **does not** include speaking recording, microphone permissions, voice assessments, or speech-based scoring.
   - Privacy and simplicity are paramount; learners focus on reading, vocabulary, kanji, grammar, and listening comprehension.
3. **First-Class Listening Practice:**
   - Native audio playback with adjustable playback speeds, transcript toggles, and comprehension questions without any microphone usage.
4. **Offline-First Capability:**
   - Core educational modules (vocabulary, kanji, grammar lessons, reading passages, downloaded quizzes) are fully accessible offline on Android devices.
   - Progress is cached locally and reliably synchronized with the Laravel backend upon network restoration.
5. **Legally Verified Content:**
   - All questions, passages, and examples track explicit licensing, separating officially published samples, legally reusable past questions, and original JLPT-style practice items.

---

## 4. Key Highlights & Supported Modules

- **Home Dashboard:** Personalized progress metrics, streak counts, daily goals, continue learning shortcuts, and review queues.
- **Hiragana & Katakana:** Stroke order visuals, phonetic matching quizzes, and character charts.
- **Vocabulary Mastery:** N5–N3 vocabulary lists with rich flashcards, multi-mode quizzes (JP->EN, JP->MY, EN->JP, Listening), and spaced repetition (SRS).
- **Kanji Mastery:** Radicals, stroke counts, onyomi/kunyomi readings, compound words, and mnemonic tips.
- **Grammar Guide:** Deep grammar patterns with sentence structures, conjugation tables, positive/negative/past variations, and natural dialogues.
- **Daily Conversation:** Situational dialogues covering 20+ real-life categories (hospitals, shopping, interviews, keigo) with listening audio.
- **JLPT Mock Examinations:** Full-length and topic-based timed examinations with realistic section breakdowns and wrong-answer review.
- **User Authentication & Profiles:** Laravel Sanctum-powered registration, guest exploration mode, cloud synchronization, and learning preferences.
