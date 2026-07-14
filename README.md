# Prahari — Rebuilt (PHP, GIGW 3.0 compliant)

A rebuilt version of the UPPWD Prahari contractor/tender portal, addressing every
"Not In Compliance" item flagged in `IIPL_Prahari_GIGWv3_R1.pdf`.

## Requirements
- PHP 8.0+ (uses `password_hash`, `str_replace`, native sessions — no external deps)
- Any web server that can run PHP (Apache/Nginx + php-fpm, or `php -S` for local testing)
- No database required for the demo — it uses a JSON file (`config/demo_users.json`,
  auto-created) for login. Swap `get_demo_users()` in `config/config.php` for a real
  PDO/MySQLi query before production use.

## Quick start (local)
```bash
cd prahari
php -S localhost:8000
```
Visit `http://localhost:8000/login.php`.

**Demo credentials**
- PWD: `pwd_admin` / `Demo@1234`
- Contractor: `contractor01` / `Demo@1234`

## Deploying for real
1. Point your web root at this folder (or a subfolder — update `BASE_URL` in
   `config/config.php` to match).
2. Replace the demo auth in `config/config.php` with a real database connection.
   Hash new passwords with `password_hash($pw, PASSWORD_DEFAULT)`.
3. Serve over HTTPS only (required by the Security Policy page and GIGW 5.3.x).
4. Update `SITE_LAST_UPDATED`, `SUPPORT_EMAIL`, `SUPPORT_PHONE`, and the address
   blocks in `about.php` / `contact.php` with real department details.
5. Replace `assets/images/emblem.svg` with the official State Emblem artwork
   (correct ratio/colour per the emblem usage guidelines).
6. Add real downloadable files under `/downloads/` and update the file-size/format
   metadata in `help.php` to match.

## What was fixed, mapped to the audit's Ref numbers

| Ref No. | Finding | Fix |
|---|---|---|
| 5.1.2 | No sitemap | `sitemap.php` added, linked in header/footer |
| 5.1.4 | No copyright policy | `copyright-policy.php` |
| 5.1.5 | No last-updated date | `SITE_LAST_UPDATED` shown in every footer |
| 5.1.6 | Downloads missing size/format | `help.php` lists title/format/size/purpose for every file |
| 5.1.8 | No archive/archival policy | `content-policy.php` + Sitemap Archive link |
| 5.1.9 | No About Us | `about.php` |
| 5.1.10 | No Contact Us | `contact.php` with named functionaries |
| 5.1.11 | No feedback mechanism | `feedback.php`, writes to a log for follow-up |
| 5.1.12 | No National Portal link | Header nav, `target="_blank"` + `rel="noopener"` |
| 5.1.16 | Unreadable without CSS | Semantic HTML5 structure reads fine with CSS off |
| 5.1.17 | No title/lang/meta | `<html lang>`, `<title>`, description/keywords in `header.php` |
| 5.1.18 | Minimum content missing | All 8 required links present sitewide |
| 5.1.24 | No social media integration | Footer "Connect" column |
| 5.2.1 / 5.2.7 | Non-text content lacking alternatives | `alt` text, `<title>` in SVG, ARIA labels throughout |
| 5.2.8 / 5.2.21 / 5.2.22 / 5.2.29 / 5.2.33 | User Type radio + language switch not keyboard-reachable | Rebuilt with native `<input type="radio">` inside `<fieldset>`/`<legend>` — natively focusable, visible `:focus-visible` ring |
| 5.2.12 / 5.2.14 / 5.2.18 | Contrast issues, color-only meaning | Palette verified ≥4.5:1 body text, ≥3:1 UI components; active states use bold+underline, not colour alone; High Contrast toggle |
| 5.2.27 | No skip link | `.skip-link` to `#main-content` |
| 5.2.30 | Ambiguous link text | All links use descriptive text, no bare "click here" |
| 5.2.31 | No search/sitemap | `sitemap.php` |
| 5.2.36 / 5.2.38 / 5.2.39 | No lang attribute / accessible names | `<html lang="en|hi">` set dynamically, all controls labelled |
| 5.2.41 | No notice on language change | `aria-live` announcement + confirmation before switching |
| 5.2.44–5.2.46 | Poor error handling | `role="alert"`, descriptive messages, values re-populated on error |
| 5.2.48 | HTML validation errors | Clean semantic HTML5, no unclosed/duplicate attributes |
| 5.2.50 | Status messages not announced | `role="alert"` / `role="status"` used for login errors and form success |
| 5.3.3 | No security/privacy policy | `security-policy.php`, `privacy-policy.php` |
| 5.4.1 | No named Web Information Manager | Published in every footer |
| 5.4.3 | Missing policy set | All 10 required policies published (see Sitemap) |
| 5.4.4 | No external-link warning | JS confirmation modal on every external `<a>` |
| 5.4.5 | No moderation policy | `content-policy.php` |
| 5.4.6 / 5.4.10 | Hindi/English not in sync, no Unicode | Single `strings.php` dictionary drives both languages from one source |

Items still requiring department input (can't be faked in a demo): the actual STQC/CERT-In
security audit certificate, the real hosting environment hardening, and genuine WIM/functionary
names should be confirmed with UPPWD before go-live.
