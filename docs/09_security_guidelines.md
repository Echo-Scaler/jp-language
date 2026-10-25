# 09. Security & Privacy Guidelines

## 1. Authentication & Session Security

- **Laravel Sanctum:** Stateful cookie authentication for web sessions with CSRF protection; cryptographic Bearer tokens for mobile API requests.
- **Token Storage on Android:** Tokens stored using Capacitor Secure Storage or Android Keystore-backed encrypted preferences. Tokens are never stored in unencrypted SharedPreferences or plaintext local storage.
- **Password Policies:** Enforce minimum 8 characters, hashed using `bcrypt` or `Argon2id` with proper salt rounds.
- **Brute Force Protection:** Laravel rate limiting (`throttle:6,1` on login/register endpoints) to mitigate credential stuffing and brute-force attempts.

---

## 2. API & Data Protection

- **Input Sanitization:** All incoming requests must be parsed through typed Laravel Form Requests. Raw SQL queries are prohibited; all database interactions must utilize Eloquent or PDO parameterized bindings.
- **Cross-Site Scripting (XSS):** All dynamic strings in React/Astro are properly escaped. Japanese and Burmese unicode text is rendered safely via standard DOM elements.
- **Cross-Origin Resource Sharing (CORS):** Strict domain origin white-listing; `Access-Control-Allow-Origin: *` is prohibited in production environments.
- **Sensitive Data Logging:** Passwords, API tokens, authorization headers, and personal identifying details are explicitly excluded from application logs via Laravel's `$hidden` model attributes and log masking.

---

## 3. Native Android Permissions & Privacy

- **Strict Permission Boundary:** The application requires only:
  - `android.permission.INTERNET`
  - `android.permission.ACCESS_NETWORK_STATE`
- **Explicit Prohibition:**
  - `android.permission.RECORD_AUDIO` is **strictly forbidden**.
  - No camera, contact, location, or telephony permissions are requested.
- **Privacy & Account Rights:**
  - Users have full access to an "Account Deletion" mechanism in their profile settings.
  - Triggering account deletion completely purges user credentials, progress history, and bookmarks from the database.
- **Offline Data Security:** Local SQLite / IndexedDB databases store only learning progress and cached educational content, with zero user secrets or unhashed credentials.
