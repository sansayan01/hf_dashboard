# HF Portals (Monorepo)

All Humanity Foundation projects in one repository:

| Folder | Project |
|---|---|
| `hf_dashboard/` | Laravel dashboard portal (dashboard.hforg.in) + Android app (`hf_dashboard/android-app/`) |
| `hf_home/` | Astro public website (hforg.in) |
| `hf_children/` | Legacy static landing page (superseded by hf_home) |

Deploys are manual (tar + scp to Hostinger); only the Android APK is built
automatically via GitHub Actions (`.github/workflows/build-apk.yml`).
