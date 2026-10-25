# 10. Educational Content Management & Licensing Protocol

## 1. Educational Content Taxonomy

Educational assets in the Japanese Learning App are categorized into five fundamental modules:
1. **Kana (Hiragana & Katakana):** 46 basic characters + 25 (dakuten/handakuten) + 33 (contracted youon) characters.
2. **Vocabulary:** ~800 words (N5), ~1,500 words (N4), ~3,750 words (N3).
3. **Kanji:** ~100 characters (N5), ~300 characters (N4), ~650 characters (N3).
4. **Grammar Lessons:** ~60 patterns (N5), ~120 patterns (N4), ~180 patterns (N3).
5. **Daily Conversations & Reading Passages:** 20+ situational dialogues and 30+ reading comprehension passages.

---

## 2. Content Lifecycle & Workflow

Educational content progresses through five explicit lifecycle states:

```mermaid
stateDiagram-v2
    [*] --> Draft : Content Authoring
    Draft --> UnderReview : Submission
    UnderReview --> Approved : Linguistic & Quality Review
    UnderReview --> Draft : Revisions Requested
    Approved --> Published : Released to Learners
    Published --> Archived : Deprecated or Replaced
```

- **Draft:** Newly created or imported content; visible only to authors and administrators.
- **Under Review:** Content submitted for dual linguistic verification (Japanese accuracy, English clarity, and Burmese translation faithfulness).
- **Approved:** Quality-checked and verified against JLPT standards.
- **Published:** Live and accessible to web and mobile learners, including offline download packages.
- **Archived:** Superseded or retired learning items retained for historical data integrity.

---

## 3. Question Bank Provenance & Licensing Rules

To guarantee strict compliance with copyright law and educational ethics, every examination question and reading passage must be attributed to one of three legal classifications:

| Source Type | Identifier | Permitted Usage & Rules | Attribution Requirement |
| :--- | :--- | :--- | :--- |
| **Official Published Sample** | `official_sample` | Officially released JLPT sample questions explicitly authorized for public educational review. | Must credit the Japan Foundation / JEES official sample source. |
| **Legally Reusable Historical** | `reusable_historical` | Historical examination items that are legally accessible under fair educational reuse or explicit permission. | Must record original exam year, session, and source citation. |
| **Original Practice Item** | `original_practice` | Custom JLPT-style practice questions authored specifically for this application. | Labeled as "Original Practice Question"; never misrepresented as official past exam questions. |

### Prohibited Practices:
- **No Scraping:** Unauthorized scraping of copyrighted commercial Japanese textbook questions (e.g., Minna no Nihongo question banks, Shin Kanzen Master workbooks) is strictly forbidden.
- **No Mislabeling:** An original practice question must never be labeled or marketed as an actual past JLPT exam question.
