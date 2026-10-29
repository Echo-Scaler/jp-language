# Git History & Workflow Ledger

This file records verified Git commits, branch records, push operations, and repository configuration notes for the **Japanese Learning App** project.

---

| Step ID | Commit Hash | Branch | Commit Type | Subject | Files Changed | Remote Push Status |
| `STEP-001` | `809645c` | `main` | `docs` | docs: establish project discovery, architecture baseline, and mandatory git workflow | 13 files (`.gitignore`, `docs/*`) | Pushed to origin/main |
| `STEP-002` | `45f4a53` | `feature/project-foundation` | `feat` | feat: initialize Astro frontend and Laravel 11 API foundation | `frontend/`, `backend/`, `docs/` | Pushed to origin/feature/project-foundation |
| `STEP-003` | `bfafd6f` | `feature/database-migrations-seeds` | `feat` | feat: implement normalized database migrations and JLPT N5 seeders | `backend/`, `docs/` | Pushed to origin/feature/database-migrations-seeds |
| `STEP-004` | `0723162` | `feature/backend-auth-api` | `feat` | feat: implement Laravel Sanctum authentication and profile management API | `backend/`, `docs/` | Pushed to origin/feature/backend-auth-api |

---

## 2. Remote Configuration & Branch Protection Notes

- **Default Main Branch:** `main`
- **Target Remote Repository:** Not yet configured on origin. (Awaiting user to provide remote repository URL or GitHub repository creation).
- **Branch Protection Policy:**
  - Direct force-pushes (`git push --force`) are strictly prohibited.
  - No secret keys, credentials, or `.env` files may be committed.
  - Commits must strictly adhere to conventional commit formatting (`feat:`, `fix:`, `docs:`, `test:`, `refactor:`, `chore:`).
  - Every development task must record an entry in `docs/DEVELOPMENT_LOG.md` and `docs/GIT_HISTORY.md`.

---

## 3. Mandatory Workflow Procedure

For every subsequent development step:
1. **Analyze:** Inspect repository status, existing code, and branch health.
2. **Plan:** Define the single task scope, files to change, and verification criteria.
3. **Implement:** Write code only within the approved scope.
4. **Test:** Execute automated and manual tests. Verify zero errors.
5. **Review:** Ensure security, code quality, and absence of prohibited features (e.g. no speaking practice).
6. **Document:** Update `docs/DEVELOPMENT_LOG.md` and `docs/GIT_HISTORY.md`.
7. **Commit & Push:** Commit with clear conventional message and push to target branch.
8. **Wait for Approval:** Present findings and wait for user authorization before starting the next feature.
