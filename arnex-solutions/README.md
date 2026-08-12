# Arnex Solutions — website

A rebuild of arnexsolution.com: same content, new front end. PHP 8 + HTML5 + CSS3 +
vanilla JavaScript, GSAP/ScrollTrigger for motion, Lenis for smooth scrolling.
Light theme. No framework, no build step, no package manager.

---

## Running it

**PHP built-in server** (fastest way to look at it):

```bash
cd arnex-solutions
php -S localhost:8000
# open http://localhost:8000
```

Links render as `/company.php` here, which is correct — clean URLs need Apache.

**Apache / XAMPP / MAMP** — drop the folder into your document root. The bundled
`.htaccess` turns on clean URLs (`/company`), 301-redirects the `.php` form, blocks the
private directories, and adds compression, caching and security headers.

Requirements: PHP 8.0+. `mod_rewrite`, `mod_headers`, `mod_deflate` and `mod_expires`
for the full Apache setup.

---

## Content

Everything is taken from **arnexsolution.com**, reorganised into six pages:

| Page | Source pages it consolidates |
|---|---|
| `index.php` | `index.php` — hero, intro, one-stop, capabilities, why-work-with-arnex, counters, testimonials |
| `capabilities.php` | all seven capability pages plus `clinical.php`, `clinical-data-management.php`, `clinical-programming.php`, `statistical-programming.php` (folded into SAS Clinical) |
| `company.php` | `company.php` — mission, vision, core values |
| `careers.php` | `carrer.php` — all ten live openings and the résumé form |
| `resources.php` | `resources.php` — the three case studies |
| `contact.php` | `contact.php` — form, both offices, map |

Body copy is reproduced as written. Three deliberate corrections:

- **"CUSTOMER Responce" → "Customer response"** (typo in the original heading).
- **Copyright year is now dynamic** rather than a hard-coded `© 2020`.
- **Counters show their real targets** (2,098 / 11,001 / 1,600 / 25). The live site
  renders `0+` because its counter script never fires; the numbers were read from the
  `data-stop` attributes in its markup.

The counters, testimonials, addresses, phone, email, LinkedIn URL and every job posting
(title, ID, location, posted date, duties) are the real values from the live site.

### Editing content

All copy lives in **`includes/config.php`** — capabilities, home sections, mission,
vision, core values, case studies, jobs, contact details, navigation. Pages and
components only loop over those arrays, so adding an eighth capability or a new job is a
single array entry with no markup changes.

Two helpers matter when editing: `raw()` prints copy that already contains entities
(e.g. `Data &amp; Analytics`), and `plain()` strips them for attributes and JSON-LD.

Regenerate the artwork after changing palettes, then bump `ASSET_VERSION`:

```bash
php tools/gen-assets.php
```

---

## Structure

```
arnex-solutions/
├── index.php  capabilities.php  company.php  careers.php  resources.php  contact.php
├── privacy.php  terms.php  404.php  sitemap.php  robots.txt  .htaccess
│
├── includes/
│   ├── config.php     all copy + helpers (e, raw, plain, url, cap_url, csrf, flash)
│   ├── header.php     <head>, SEO/OG/schema, preloader, cursor, ambience
│   ├── navbar.php     floating nav, capabilities mega-menu, mobile overlay
│   └── footer.php     footer + script loading
│
├── components/        hero · intro · capabilities-rail · ecosystem · core-values
│                      partner-models · why-arnex · case-studies · stats
│                      testimonials · cooperation · cap-diagram
│
├── handlers/forms.php contact + careers POST handling (PRG, CSRF, spam, upload)
│
├── assets/
│   ├── css/  style.css · animations.css · responsive.css
│   ├── js/   main.js · animations.js · cursor.js
│   ├── images/  generated SVG artwork
│   └── *.pdf    case-study placeholders
│
├── tools/gen-assets.php   regenerates all SVG artwork deterministically
├── storage/               form submission logs (blocked from the web)
└── uploads/               résumé uploads (blocked, PHP execution disabled)
```

---

## The light theme

The palette is driven from a small token set at the top of `style.css`. The one worth
knowing about is `--ink: 15, 23, 42` — an RGB **triple**, not a colour. Every translucent
surface, hairline and shadow is written as `rgba(var(--ink), α)`, so the whole UI stays in
one colour family and re-tinting the site means editing one line.

Depth in a light UI comes from shadow and hairlines rather than fills, so cards are white
with `--shadow-xs` at rest and lift to `--shadow-md` on hover. Accents (`--blue`,
`--cyan`, `--violet`, `--pink`, `--amber`, `--mint`) all pass AA on white at body size;
each capability carries its own via a `--cap-accent` custom property set inline, which
cascades into its icon tile, number, stat card, diagram and list bullets.

The closing call to action is deliberately the one dark surface on the site — it anchors
the bottom of every page and makes the CTA impossible to miss.

---

## How the front end is wired

`main.js` boots in a fixed order: Lenis → preloader (or transition curtain) →
`ATS.anim.init()` → hero timeline. Nothing animates while the page is scroll-locked.

- **`cursor.js`** — dual-speed trailing cursor. Self-disables on touch, coarse pointers,
  narrow viewports and `prefers-reduced-motion`.
- **`animations.js`** — `window.ATS.anim`. Word/line text splitting, scroll reveals,
  counters (with thousands grouping), the hero timeline, the pinned horizontal capability
  rail, the scroll-driven core-values story, the SVG node network, the process rail and parallax.
- **`main.js`** — nav, capabilities mega-menu, mobile overlay, page transitions, magnetic
  buttons, cursor-tracking card glow, hero canvas particle field, cooperation-band motes,
  the interactive capability ecosystem, the ways-to-partner switcher, inline tab groups,
  accordions, filters and form validation.

### Home page sections

| Section | Treatment |
|---|---|
| Hero | Cinematic GSAP timeline over a canvas particle field, with floating stat cards |
| Who we are | Interactive SVG node network that draws itself on scroll, plus counting stats |
| Our Capabilities | **Pinned horizontal rail** — scrolls sideways on desktop, stacks under 1024px |
| Everything under one roof | **Interactive ecosystem** — hover a node to expand it and light its connector |
| Core Values | **Scroll-driven story** — a circular system builds one arc per value |
| Ways to Partner | **Animated switcher** with a sliding pill and cross-fading panels |
| Why work with Arnex | Split feature with an animated diagram |
| Case Studies | Editorial rows with hover-tracking accent rules |
| Customer response | Testimonial cards |
| Cooperation | Near-full-width dark CTA band — the one dark surface on the site |

Three conventions worth knowing before editing:

1. **`data-*` attributes drive reveals.** `data-reveal="up|down|left|right|fade|scale|blur"`,
   `data-reveal-stagger`, `data-split="lines|words"`, `data-clip`, `data-counter="2098"`
   (+ `data-format="thousands"`), `data-parallax="0.2"`, `data-delay="0.1"`. CSS pre-hides
   them so there is no flash before JS runs; the `.no-js` fallback leaves everything visible.
2. **Don't animate `yPercent` onto an element that CSS already translated.** GSAP reads
   the CSS transform as a base `y` and stacks `yPercent` on top of it. Pass `y: 0`
   alongside `yPercent` when clearing a CSS pre-hide (see `initReveals`).
3. **`background-clip: text` cannot paint transformed descendants.** Gradient text that
   also animates must own the gradient itself — that is why `.hero__title .word` carries
   `.grad-text` rather than the line wrapper.

---

## Forms

`handlers/forms.php` handles both forms with POST → validate → store/notify → 303
redirect, so a refresh never resubmits. Results come back through session flashes and
repopulate the form.

Protections: per-session CSRF tokens, a hidden honeypot field, a minimum
time-to-submit, a 25-second throttle, link-count heuristics, and strict server-side
validation independent of the client-side checks.

Résumé uploads are validated by extension **and** `finfo` MIME type, capped at 5 MB,
stored under a generated filename (client names are never trusted), and written to
`uploads/`, which is denied by `.htaccess` with the PHP handler removed.

Submissions are appended as JSON lines to `storage/`. Delivery uses PHP `mail()` as a
best-effort layer on top.

### Before deploying

- Swap `ats_send_mail()` for authenticated SMTP — `mail()` will not reach most inboxes.
- Replace `assets/*.pdf` with the real case-study documents (they are valid but empty
  placeholders so the download links resolve).
- Uncomment the HTTPS redirect block in `.htaccess`.
- Ensure `storage/` and `uploads/` are writable by the web server but not web-readable.
- Point the LinkedIn URL and any other social profiles at the live accounts.

---

## Accessibility & performance

Semantic landmarks, a skip link, visible focus rings, ARIA on the mega-menu, tab and
accordion patterns, focus trapping in the mobile overlay, keyboard support for the
dropdown (Down/Escape), tab groups (arrow keys) and the file drop zone, and labelled form
fields with inline errors.

`prefers-reduced-motion` is honoured throughout: no preloader, no Lenis, no custom
cursor, no canvas animation loops, and all reveal states resolved immediately.

Canvas fields pause via `IntersectionObserver` and on tab blur, particle counts scale
with viewport area, animation is limited to transform and opacity, images are lazy-loaded
with intrinsic dimensions, and all scripts are deferred. Artwork is SVG.

---

## Verified

All pages return 200 with no PHP notices and no console errors; no horizontal overflow at
390 / 820 / 1440 px across 22 page/viewport combinations; every internal link and in-page
anchor resolves; one `<h1>` per page with no duplicate IDs, no heading-level jumps and alt
text on every image; both forms tested end-to-end including CSRF rejection, field
validation, honeypot suppression and upload type rejection; mega-menu, mobile menu,
accordions, filters, tab groups and the capability deep-links all confirmed in a headless
browser.
