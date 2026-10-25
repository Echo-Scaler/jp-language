# 06. UI/UX Design System & Mobile-First Guidelines

## 1. Design Vision & Philosophy

The Japanese Learning App is engineered with a **mobile-first**, clean, modern aesthetic. It caters to learners who frequently study in bite-sized sessions (commuting, short breaks, evening reviews) on mobile screens, while retaining responsive elegance on desktop and tablet displays.

Key visual attributes:
- **English Default Interface:** All system controls, menus, headings, button labels, and dialog prompts are strictly in English.
- **Multilingual Content Presentation:** Crystal-clear Japanese typography alongside bilingual English and Burmese translations.
- **High Contrast & Readability:** Strict adherence to WCAG 2.1 AA accessibility standards.
- **Distraction-Free:** Clean whitespace, refined card elevations, and purposeful micro-interactions without excessive or dizzying animations.

---

## 2. Typography & Font Stack

- **Primary Interface (Latin):** `Inter`, `Outfit`, or system-ui fallback (`-apple-system`, `BlinkMacSystemFont`, `Segoe UI`).
- **Japanese Content (Kanji & Kana):** `Noto Sans JP`, `Hiragino Sans`, `Meiryo`, sans-serif. Ensures correct stroke rendering and clear furigana alignments.
- **Burmese Content:** `Noto Sans Myanmar`, `Pyidaungsu`, `Padauk`. Must render standard Unicode without glyph clipping or overlap.

---

## 3. Color Palette & Design Tokens

### Primary & Accent Colors
- **Primary Indigo:** `hsl(226, 70%, 55%)` (Buttons, active tabs, progress bars)
- **Primary Hover/Active:** `hsl(226, 70%, 45%)`
- **Secondary Slate:** `hsl(215, 20%, 65%)` (Subtitles, borders, subtle text)

### Functional & Semantic Colors
- **Success Emerald:** `hsl(152, 69%, 40%)` (Correct quiz answers, mastered items)
- **Warning Amber:** `hsl(38, 92%, 50%)` (Review due, medium difficulty)
- **Error Rose:** `hsl(350, 89%, 60%)` (Incorrect answers, validation alerts)
- **Info Sky:** `hsl(199, 89%, 48%)` (Cultural tips, grammar notes)

### Neutral Surface Tokens (Light & Dark Modes)
- **Light Surface:** Background `#F8FAFC`, Cards `#FFFFFF`, Text `#0F172A`, Borders `#E2E8F0`
- **Dark Surface:** Background `#0B0F19`, Cards `#151E2E`, Text `#F8FAFC`, Borders `#1E293B`

---

## 4. Mobile Navigation & Information Hierarchy

### Primary Navigation (Bottom Navigation Bar on Mobile / Top Header on Desktop)
1. **Home:** Personalized dashboard, daily streaks, quick study targets, daily review cards.
2. **Learn:** Core study tracks (Kana, Vocabulary, Kanji, Grammar, Daily Conversation, Listening Practice).
3. **Practice:** Topic-based practice, flashcards, timed drills, spaced repetition review.
4. **JLPT Exams:** N5, N4, and N3 mock examination center, past question bank, score breakdown.
5. **Profile:** Learning preferences, JLPT target level, daily study goals, sync status, account settings.

> **CRITICAL REMINDER:** Speaking practice is strictly excluded from all navigation items and nested views.

---

## 5. Component Guidelines

- **Interactive Touch Targets:** Every interactive element (buttons, cards, audio play toggles) has a minimum touch bounding box of `44x44px`.
- **Audio Playback Controls:** Clean floating or inline audio bars showing Play/Pause, 5-second replay, speed toggle (0.75x / 1.0x / 1.25x), and audio duration.
- **Empty States:** Informative and encouraging illustrations when no reviews are due or when bookmarks are empty.
- **Offline Badge:** Visual persistent pill badge (`Offline Mode` / `Synced`) indicating connectivity status in the app header.
