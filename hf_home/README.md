# Humanity Foundation — Website (hforg.in)

A hand-coded, static website for **Humanity Foundation** (hforg.in) — built with [Astro](https://astro.build) and a custom CSS design system. No CMS, no database, no runtime dependencies. Content lives in typed data files.

## Quick start

```bash
npm install
npm run dev        # local dev server → http://localhost:4321
npm run build      # production build → ./dist
npm run preview    # preview the production build
```

> On Windows PowerShell where `npm` is blocked by execution policy, use `npm.cmd` or `cmd /c "npm run build"`.

## Project structure

```
├── public/
│   ├── images/            # optimised webp gallery, hero, team, partner logos
│   ├── docs/              # certificates (80G, Darpan, LEI, 12A, PAN)
│   ├── contact.php        # contact form handler → emails info@hforg.in
│   ├── .htaccess          # Apache config: 301 redirects, HTTPS, caching, 404
│   └── robots.txt
├── src/
│   ├── components/        # Header, Footer, Icon, PageHero, CtaBand
│   ├── data/              # ← EDIT CONTENT HERE
│   │   ├── site.ts            # name, tagline, phones, address, links
│   │   ├── programs.ts        # 6 programmes / services
│   │   ├── team.ts            # board members
│   │   ├── gallery.ts         # 42 photos + categories
│   │   ├── districts.ts       # 8 districts, managers, partner hospitals, labs
│   │   ├── partners.ts        # Suvida, DBS Bank, Dr Lal PathLabs
│   │   └── certifications.ts  # certificate PDFs
│   ├── layouts/BaseLayout.astro   # SEO meta, JSON-LD, fonts, reveal + counter scripts
│   ├── pages/             # routes (see below)
│   └── styles/global.css  # design tokens + base styles
├── astro.config.mjs       # site URL + sitemap
└── package.json
```

## Routes

| URL | Page |
| --- | --- |
| `/` | Home |
| `/about` | About Us (story, approach, mission/vision, board) |
| `/programs` | Six programmes + how we work |
| `/services` | Services overview + detail cards (anchors: `#medical-services`, `#patient-care`, …) |
| `/district-info` | All districts overview |
| `/district-info/{slug}` | District page — `bankura`, `birbhum`, `burdwan`, `malda`, `murshidabad`, `nadia`, `north-24-parganas`, `south-24-parganas` |
| `/gallery` | 42-photo gallery with category filter + lightbox |
| `/partners` | Partner organisations |
| `/certifications` | Certificates with PDF view/download |
| `/contact` | Contact details, form, OpenStreetMap |
| `/donate` | Donation information + donation desk |
| `/404.html` | Not found page |

Old WordPress URLs (`/about-us`, `/about-us/our-partners`, `/about-us/certifications`, `/our-services`, `/gallary`, `/contact-us`) are 301-redirected in `public/.htaccess`.

## Editing content

- **Text & contact details:** `src/data/site.ts`
- **Programmes / services:** `src/data/programs.ts` (each item has `id`, `num`, `title`, `icon`, `summary`, `detail`, `points`). Icons map to names in `src/components/Icon.astro`.
- **District teams:** `src/data/districts.ts`. A district with `status: 'upcoming'` shows the "expanding soon" panel; `blocks: null` hides the blocks tile. `hospitals` / `labs` render the care-network card.
- **Gallery:** add images to `public/images/` and an entry in `src/data/gallery.ts` (`category` must be one of `Events`, `Health Camps`, `Community`).
- **Board members:** `src/data/team.ts` — omit `image` to show a monogram.
- **Certificates:** replace PDFs in `public/docs/` and update `src/data/certifications.ts`.

## Contact form

`public/contact.php` handles `POST` from `/contact`, validates name/email/message, uses a honeypot field, and sends mail via PHP `mail()` to `info@hforg.in`. On Hostinger, ensure the mailbox `info@hforg.in` exists and test delivery after deployment. Spam protection beyond the honeypot can be added later if needed.

## Donations

No payment gateway is connected yet. The `/donate` page explains the donation desk (phone / email / WhatsApp) and includes a visible "online payments coming soon" note. When a gateway (e.g. Razorpay) or UPI details are available, replace the `.desk-actions` block in `src/pages/donate.astro`.

## Design system

- **Palette:** navy `#060b26 → #101c5c`, emerald `#0a6b51 / #0e8a68`, gold `#d4a437 / #e6bc55`, cream `#f8f6f1`, ink `#0d1229`.
- **Fonts:** Outfit (display) + Inter (body) via Google Fonts.
- **Tokens, buttons, cards, reveal animations:** `src/styles/global.css`.

## Deployment notes (Hostinger)

1. `npm run build` → upload the **contents of `dist/`** into `domains/hforg.in/public_html` (replacing the WordPress install after backing up files + database).
2. Do **not** import/modify the shared database — `dashboard.hforg.in` uses the same Hostinger DB.
3. Confirm `mod_rewrite` / `.htaccess` is honoured and PHP 8.x is active for `contact.php`.
4. Test `/contact` form delivery, the 301 redirects, and the 404 page after switching.
