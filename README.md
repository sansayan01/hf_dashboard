# HF Portals — Humanity Foundation Monorepo

All Humanity Foundation projects live in this single repository:

| Folder | Project | Live |
|---|---|---|
| [`hf_dashboard/`](#hf_dashboard--laravel-dashboard-portal) | Laravel internal portal (team, patients, memberships, camps, payments) | dashboard.hforg.in |
| [`hf_home/`](#hf_home--astro-public-website) | Astro 5 static public website | hforg.in |
| [`hf_children/`](#hf_children--legacy-static-landing-page) | Legacy plain-HTML landing page (kept for reference, superseded by `hf_home`) | — (not deployed) |

```
hf_portals/
├── .github/workflows/build-apk.yml   ← builds the Android app (see below)
├── hf_dashboard/                      ← Laravel app + android-app/ (WebView wrapper)
├── hf_home/                           ← Astro website
└── hf_children/                       ← legacy static HTML site
```

> This repo was merged from three older repos (`hf_dashboard`, `hf_home`,
> `hf_landing_page`) with git history preserved. `hf_dashboard` was renamed
> to `hf_portals`; the old standalone repos have been deleted.

---

## hf_dashboard — Laravel Dashboard Portal

Internal ERP-style portal used by the foundation's team across West Bengal.

**Stack:** Laravel (Blade + Tailwind), MySQL

**Main features**

- Role hierarchy: Super Admin → Head of State → District Manager → Block
  Manager → Relationship Manager → Relationship Officer / Staff, with a
  visual Down Tree on the dashboard
- User management with approvals, permissions per designation, ID cards and
  joining/offer letters (PDF)
- Patients/surveys (HFP ids), premium members (HFPM ids, ₹200/year),
  appointments and camps
- Inventory: medicines/pharmacy, pathology tests & diagnostic labs
- Payments: Razorpay donations + membership fees (signature-verified,
  webhook-safe), donation receipts, incentives & attendance
- Public APIs consumed by the website:
  - `POST /api/donations/order|verify`
  - `POST /api/membership/order|verify` (fixed ₹200, instant PDF card + receipt email)
  - `GET /api/public/districts` (district-wise DM/BM/RM teams + blocks covered)
- Android WebView app (see [Android app](#android-app--hf-dashboard-apk))

**Local setup**

```bash
cd hf_dashboard
cp .env.example .env        # fill DB_*, MAIL_*, RAZORPAY_* etc.
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

**Deploy (manual, Hostinger)**

Copy changed files with scp into `public_html/dashboard/`, then on the server:

```bash
php artisan optimize:clear && php artisan config:cache
touch app/Models/User.php   # touch any changed PHP files (opcache refresh)
```

Notes: `exec()` is disabled on the hosting PHP — avoid it. Secrets live only
in `.env`, never in code.

---

## hf_home — Astro Public Website

Public-facing static site for hforg.in (Astro 5, no server runtime).

**Highlights**

- "Where We Work" district data is fetched **at build time** from
  `https://dashboard.hforg.in/api/public/districts` and merged over the
  snapshot in `src/data/districts.ts` (new dashboard districts appear
  automatically; the snapshot is the fallback if the API is down)
- Donate buttons open the donation modal; membership apply form
  (`/membership/apply`) posts to the dashboard public membership API
- Mobile-first design with a sticky mobile action bar and a mobile-only
  "Download App" card linking to `https://hforg.in/app/hf-dashboard.apk`

**Local setup**

```bash
cd hf_home
npm install
npm run dev          # dev server
npm run build        # static output → dist/
npm run preview      # preview dist on http://127.0.0.1:4321
```

**Deploy (manual, Hostinger)**

```bash
npm run build
tar -czf website.tar.gz -C dist .
scp website.tar.gz <server>:~/website.tar.gz
# on server: extract into public_html/ — NEVER touch the dashboard/ folder inside it
tar xzf ~/website.tar.gz -C ~/domains/hforg.in/public_html
```

Always back up `public_html` before deploying.

---

## hf_children — Legacy Static Landing Page

The original plain-HTML landing page (index/about/programs/donate/etc.).
Fully superseded by the Astro site in `hf_home/`; kept in the repo for
reference only and not deployed anywhere.

Open `hf_children/index.html` in a browser or serve with any static server.

---

## Android App — HF Dashboard APK

A lightweight WebView wrapper around **dashboard.hforg.in**
(`hf_dashboard/android-app/`, package `in.hforg.dashboard`):

- Persistent login cookies, file-upload chooser, DownloadManager downloads,
  back-button web navigation
- App icon = Humanity Foundation round badge (legacy + adaptive icons)
- Pinch zoom disabled; update check against `https://hforg.in/app/version.json`

**Build:** no local Android Studio needed — GitHub Actions
(`.github/workflows/build-apk.yml`) builds the APK on every push touching
`hf_dashboard/android-app/**` or the workflow itself, and publishes it as a
release asset. The live copy served to users is at
**https://hforg.in/app/hf-dashboard.apk**.

**Releasing a new version — bump all three together:**

1. `hf_dashboard/android-app/app/build.gradle` → `versionCode` / `versionName`
2. `MainActivity.CURRENT_VERSION_CODE` in `hf_dashboard/android-app/.../MainActivity.java`
3. `hf_home/public/app/version.json` → `versionCode` / `versionName`

Then push, wait for the Actions build, download the APK from the release,
upload it to `hforg.in/app/hf-dashboard.apk`, and deploy the website
(so `version.json` updates). Existing installs then show an update popup.

---

## Conventions

- Single branch: `main` on this repo is the source of truth for all three projects.
- Website and dashboard deploys are manual (tar + scp); only the APK is CI-built.
- Never commit secrets (`.env`, keys) — they are gitignored per subproject.
