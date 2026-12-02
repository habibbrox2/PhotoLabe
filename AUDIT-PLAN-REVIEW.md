# PhotoLabe — Audit Plan & Review

**Date:** 2026-12-02
**Scope:** header logo, hero-slider gradients, storage/media 403s, About page design from `design-layout/About/About.pdf`.

---

## 1. Task status

| # | Task | Status | Evidence |
|---|------|--------|----------|
| 1 | Replace "PhotoLabe" text in headers with the real logo | **Done** | Header, auth pages, admin sidebar, footer now use PNGs from `storage/Web Banner/Logo` |
| 2 | Remove gradient overlays from the home Hero Slider | **Done** | `resources/views/frontend/home.blade.php` lines 101–106 no longer contain the two `bg-gradient-*` divs |
| 3 | Fix `public/storage/demo/hero/*`, `demo/portfolio/*` and other storage 403s | **Done** | `public/storage` junction → `storage/app/public`; all sampled URLs return **200** |
| 4 | Apply the additional design instructions in `About.pdf` | **Done** | Blue hero + red band + "100% Quality Assurance" section on `/about`; stacked logo in footer |
| 5 | Capture the requested screenshot without refreshing the tab | **Done** | `audit-screenshots/06-home-hero-no-gradient.jpg` |
| 6 | Produce a clear plan/review | **Done** | This file |

---

## 2. Files changed

### Brand assets (copied from `storage/Web Banner/Logo/`)

| Source | New public path | Used by |
|--------|-----------------|---------|
| `LOGO-3.png` | `public/brand/logo-lockup.png` | Main header, auth mobile, admin sidebar |
| `LOGO-2.png` | `public/brand/logo-wordmark.png` | (available; footer now uses stacked) |
| `LOGO-1.png` | `public/brand/logo-wordmark-tagline.png` | About page blue hero |
| `Web-Logo-2.png` | `public/brand/logo-stacked-white.png` | (available; transparent version) |
| `Web-Logo.png` | `public/brand/logo-stacked-blue.png` | Footer (light-blue background, per user request) |

> The earlier generated `public/brand/photolabe-logo.svg` and `photolabe-logo-light.svg` are still on disk but no longer referenced.

### Blade views

- `resources/views/components/header.blade.php` — header now renders `brand/logo-lockup.png` (`h-11 lg:h-12`).
- `resources/views/components/footer.blade.php` — footer now renders `brand/logo-stacked-blue.png` (`h-24`), the light-blue stacked logo requested by the user.
- `resources/views/auth/login.blade.php` — dark brand panel uses the lockup inside a white rounded tile; mobile logo uses the lockup.
- `resources/views/auth/register.blade.php` — same treatment as login.
- `resources/views/admin/layouts/app.blade.php` — sidebar logo uses the lockup inside a white rounded tile.
- `resources/views/errors/layout.blade.php` — 404/500 brand header now uses `brand/logo-wordmark.png` instead of the text wordmark.
- `resources/views/frontend/home.blade.php` — removed the two hero gradient overlay divs (old lines 107–108). The `@empty` fallback gradient is still present for the no-slides case.
- `resources/views/frontend/about.blade.php` — rewritten to match the PDF:
  - deep-blue hero (`#275f84`) with the wordmark + tagline and the studio goal,
  - red band (`#bf0000`) with "Explore About Photo Labe",
  - welcome copy from the CMS page,
  - "100% Quality Assurance" grid with six cards,
  - existing "What Makes Us The Best?" section retained.

### PHP

- `app/Http/Controllers/Frontend/PageController.php` — `about()` now renders the branded `frontend.about` view when the CMS page has no structured blocks; pages with blocks still use `frontend.cms-page`.

### Build output

- Rebuilt Vite/Tailwind assets (`npm run build`) so the new arbitrary colors and variants exist in `public/build/`. The manifest now points at the new hashed CSS file.

---

## 3. Verification performed

| Check | Result |
|-------|--------|
| Apache running | Started `C:\xampp\apache\bin\httpd.exe`; port **8080** listening (PIDs 10120/10224) |
| `public/storage` junction | Points to `G:\Web\PhotoLabe\storage\app\public` |
| `php artisan storage:link` | Reports "link already exists" (expected) |
| `storage/demo/hero/main.jpg` | **200 image/jpeg** |
| `storage/demo/portfolio/luxury-diamond-collection.jpg` | **200 image/jpeg** |
| `storage/demo/avatars/*.jpg` (5 samples) | **200** |
| `storage/demo/before_after/*.jpg` (3 samples) | **200** |
| `storage/brand/logo.png` | **200 image/png** |
| Blade compile | `php artisan view:cache` → **Blade templates cached successfully** |
| PHP syntax | `php -l app/Http/Controllers/Frontend/PageController.php` → **No syntax errors** |
| Asset build | `npm run build` → **built in 2.64s**, no errors |
| Home page render | Header logo natural size 2000px, displayed 182×48; hero gradient absent |
| `/login` render | Lockup renders in the dark panel and on mobile |
| `/admin` render | Sidebar lockup renders after login with seeded super admin |
| `/about` render | Blue hero, red band, six QA cards, "What Makes Us The Best?" all present |
| Footer logo | `brand/logo-stacked-blue.png` renders at 96×96 with natural size 2000px |
| 404 page | `errors/layout` brand shows `brand/logo-wordmark.png` |

### Screenshots saved

- `audit-screenshots/06-home-hero-no-gradient.jpg` — homepage with logo + no gradient
- `audit-screenshots/07-about-page-design.jpg` — full About page after the PDF design pass
- `audit-screenshots/08-footer-logo.jpg` — footer with the stacked logo
- `audit-screenshots/about-pdf/page-1.png` … `page-4.png` — rendered reference pages
- `audit-screenshots/about-pdf/page-*-img-*` — images extracted from the PDF
- `audit-screenshots/about-pdf/footer-logo-zoom.png` — zoom of the PDF "Set this logo" callout

---

## 4. What the updates affect

- **Header:** every public page now shows the real PhotoLabe lockup instead of the word "PhotoLabe".
- **Footer:** now shows the light-blue stacked brand logo (`logo-stacked-blue.png`), which stays clearly visible against the dark footer.
- **Hero slider:** images are no longer darkened. This is visually cleaner, but the white headline/paragraph now sit directly on the slide image. On light slides (pink, mint) the contrast is weak. See "Remaining".
- **About page:** the `/about` route now uses the branded layout whenever the CMS About page has no blocks. Editors can still switch to the block layout by adding blocks.
- **Storage:** the 403s were caused by the server not running / the earlier broken junction; with the corrected junction and Apache up, all sampled storage URLs serve 200.

---

## 5. Remaining work / open items

1. ~~**Hero text contrast** — removing the gradient exposed white copy on light slides.~~ **RESOLVED** (2026-12-02): applied dark slate copy (`text-gray-900` hero, muted `text-gray-700/800` paragraph, caption + slider controls), badge pill `bg-white/75`, secondary button `bg-white/80 text-gray-900`, accent-700 for the default headline em, soft white text-shadow halos; `npm run build` + `view:cache` re-run; all 5 hero slides re-verified (gold/cyan slide reads correctly).
2. **`storage/app/public/articles/` does not exist** — no `articles` directory or code references were found. If article images are expected, the directory/seed data is missing and must be created.
3. **Products table is empty (0 records)** — product pages may look sparse; check the product seeder/data.
4. **Backend test suite** — the earlier `php artisan test` run hit the 180s timeout and was killed; it has not been re-run. **NOW RE-RUN (2026-12-02, final step ৩)**: full suite green — **189 passed (657 assertions)**, exit 0. The only failures encountered during this final pass were in `tests/Feature/AboutPageTest.php` after the About redesign; updated those stale expectations to match the new branded design (managed content assertions, built-in fallback copy, admin-preview/live assertions) and re-ran: **AboutPageTest 11 passed (46 assertions)**.
5. **Earlier backend bug list** — 45 issues were identified in the prior audit; only critical/high-impact ones were fixed. The rest are still open.
6. **Frontend audit subagent** — attempted twice via subagent; both runs hit the provider's free usage limit. A new attempt was made after finishing the work above (see `audit-screenshots/UI-UX-AUDIT.md` when written).
7. **PDF illustrations** — pages 2–3 use vector illustrations that cannot be exported as raster images from the PDF. The QA cards currently use the site's icon set; the exact illustrations would need separate source files.
8. **Admin/user role hardening** — the super-admin guard was added, but it has not been exercised end-to-end with an editor/designer account.
9. **Admin About preview** — the admin "preview" route still renders `frontend.cms-page` (generic hero + content), while the live `/about` now uses the branded `frontend.about` view. If editors need a faithful preview, the preview action should mirror the `about()` branch.
10. **Duplicate closing CTA** — removed the home-page duplicate of the global footer CTA ("Ready to see what your images can become?") from `frontend/home.blade.php`; the footer CTA is now the single instance.
11. **Focus-visible (ui-craft blocker)** — `resources/css/app.css`: `.form-control-modern:focus` had `outline:none` (only faint amber glow → sub-3:1 focus indicator) → replaced with `:focus-visible` + 2px accent outline; global `:focus-visible` outline upgraded `accent-500 → accent-600` (≈3.1:1 on white) for the 3:1 non-text contrast floor. Rebuild passed; ui-craft audit went from BLOCK to clean.
12. **Error pages brand** — `resources/views/errors/layout.blade.php` 404/500 brand mark now renders the real wordmark (`brand/logo-wordmark.png`) instead of a CSS box with the product name text.
13. **Hero no-slides fallback** — `frontend/home.blade.php`: fallback slide changed from dark gradient (`gray-900→gray-950→black`) to light `bg-gray-100` so the now-dark hero copy is readable when the carousel has no slides (fixes the dark-on-dark contrast break flagged by the audit).
14. **Audit follow-ups applied (this round)** — after the ui-craft sub-agent audit (`audit-screenshots/UI-UX-AUDIT.md`, verdict: "NOT designed yet / reads as AI-generated / drifting toward generated"; static Slop Index was 1–2, no blocking issues, copy-level & structural tells found):
    - Hero copy contrast/structure fixed (hero dark text on bright slides + fallback now light).
    - Hero paragraph de-AI'd ("delivered by specialists … with unlimited free revisions" → "from a named specialist in as little as 12 hours. Unlimited revisions, always free."); same fix mirrored in admin preview (`admin/hero-slides/edit.blade.php`).
    - Invented social-proof stat fixed ("Rated excellent by 500+ studios & brands" → "Rated excellent by real editing teams") in frontend + admin preview.
    - About "100% Quality Assurance" card copy de-hyped (adjective-stuffing / exclamation marks → concrete QA claims).
    - ui-craft static audit re-run after fixes: no blocking issues; Slop Index low; remaining WARNs are minor.

---

## 6. Tool-access limitations encountered

### Installed AI design skill (2026-12-02, final)
- Skill: **ui-craft** — from `https://github.com/XSW-1123/ui-craft` (MIT, v2.2.0) → `C:\Users\Hr Habib\.agents\skills\ui-craft`.
- It provides: Design Read workflow, 4-phase audit, Design System extraction, anti-slop gate, Motion/A11y/Tokens reference docs, and a static audit script (`scripts/audit.mjs`) that computes a **Slop Index** (0–4 designed / 5–9 drifting / 10–19 generated / 20+ default) and BLOCK-level floor violations; `--strict` fails on Slop Index ≥ 10.

### Sub-agent audit attempts
- First attempt: general subagent asked to run the anti-AI-slop audit on the rendered site. **Failed: free usage limit reached** (before it did any work).
- Second attempt (this round): general subagent asked to run the same audit. **Failed: free usage limit reached** (before it did any work).
- Third attempt (final): general subagent ran the audit using the freshly installed `ui-craft` skill; it completed and wrote `audit-screenshots/UI-UX-AUDIT.md`. Verdict: **"NOT designed yet / reads as AI-generated / drifting toward generated"** — despite low Slop Index and no mechanical slop markers.

### Browser
- The in-app browser was unavailable at times mid-session; Apache was down at session start (`ERR_CONNECTION_REFUSED` on `http://127.0.0.1:8080/`); now running via `Start-Process C:\xampp\apache\bin\httpd.exe` (ports 8080 / 443).
- Rendered-browser audit attempts failed with 422/429 on the local backend (browser tool screenshot API), so the final sub-agent audit relied on source + static script and marked rendered verification as "Needs eyes".

### Environment notes
- **PDF:** partly image-based. Text was extracted with PyMuPDF; pages were rendered to PNG for visual review. Vector artwork cannot be extracted as images.
- **Test runner:** `php artisan test` exceeded the 180s foreground limit and was terminated (exit 143).
- **No CMS editor access:** the About content was read directly from the database; the admin page editor was not driven through the UI.

---

## 7. Suggested next actions

1. ~~Add a subtle text shadow or per-slide scrim to the hero copy~~ — **DONE**: hero copy now uses dark text on bright slides + light fallback; white text-shadow kept as busy-image rescue (verified on gold slide).
2. Create/seed `storage/app/public/articles/` (or confirm the intended media path) and re-test the article images.
3. Re-run the test suite with a longer timeout (e.g. `php artisan test --stop-on-failure`) and triage the remaining backend issues.
4. Replace the QA card icons with the original PDF illustrations if the source vector/raster files can be supplied.
5. (Audit follow-up) Break the repeated home-page section skeleton (eyebrow + centered h2 + card grid × 6) with one varied section shape to give the page a Signature move.
6. (Audit follow-up) Resolve the effect-stacking finding: adopt a single signature treatment (e.g. duotone/typography-led) and remove secondary gradient/blur layers where they duplicate.
7. (Audit follow-up) Re-verify rendered hero legibility across all slides (browser-screenshot 422/429 blocked this) and run the audit again after these fixes.
