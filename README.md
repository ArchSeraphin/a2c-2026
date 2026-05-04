# A2C Énergies — site & backoffice

Refonte du site a2cenergies.fr — Laravel 11 + Filament 3, déployé sur Plesk + VPS OVH.

## État du projet

- ✅ **Plan 1 — Fondations & déploiement** (Tasks 1-16 livrées en local, Tasks 17-18 = actions client GitHub + Plesk en attente)
- ⏳ Plan 2 — CMS & backoffice Filament
- ⏳ Plan 3 — Site public (toutes les pages publiques + composants)
- ⏳ Plan 4 — SEO/GEO infrastructure (sitemap, llms.txt, JSON-LD, robots, IndexNow)
- ⏳ Plan 5 — Migration legacy (scraping a2cenergies.fr + redirects 301)
- ⏳ Plan 6 — Finalisation (Media Library, anti-spam, Matomo, tests étendus, bascule prod)

## Stack

- PHP 8.3+ (testé sur 8.4), Laravel 11.51
- Tailwind CSS v3.4, Alpine.js 3, Vite 5
- Pest 3 (tests), Laravel Pint (formatage)
- MySQL 8 (prod) / SQLite (local)
- Hébergement : Plesk Obsidian + VPS OVH
- Auto-deploy : Plesk Git extension depuis GitHub privé

## Design system

Couleurs principales (tokens Tailwind + variables CSS) :
- `--green` `#0A4D2E` (brand, confiance)
- `--yellow` `#F5C542` (accent, garantie)
- `--ink` `#0E1410` / `--bg` `#FAFAF7` / `--panel` `#FFFFFF`
- `--accent` `#16A34A` (statut live)

Typographies auto-hébergées :
- Inter (300, 400, 500, 600, 700, 800) — sous-sets `latin` + `latin-ext`
- JetBrains Mono (400, 500, 600) — pour les chiffres et codes techniques

Composants Blade : `<x-btn>`, `<x-badge>`, `<x-kpi>`, `<x-live-pill>`, `<x-header>`, `<x-footer>`, `<x-meta>`.
Layouts : `<x-layouts.public>`, `<x-layouts.admin>`.

## Setup local

```bash
git clone git@github.com:ArchSeraphin/a2c-2026.git
cd a2c-2026
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
# → http://127.0.0.1:8000
```

Build assets :
- `npm run dev` (HMR pour développement local)
- `npm run build` (production)

## Tests

```bash
./vendor/bin/pest        # 12 tests à ce stade (Plan 1)
./vendor/bin/pint        # formatage automatique
```

Tests inclus :
- `HealthCheckTest` — endpoint `/healthz` renvoie `{"status":"ok"}`
- `HomePageTest` — home rendue + canonical + og:image
- `MetaTagsTest` — meta SEO/OG/Twitter présentes
- `ProfileBasedSourceTest` — source de production live (288 points, peak ~13h)

## Setup serveur Plesk

Voir [`docs/plesk-setup.md`](docs/plesk-setup.md) — procédure complète en 9 étapes (DNS, vhost, MySQL, Plesk Git, .env, premier deploy, robots staging, vérification).

## Branches & déploiement

- `main` → production (`a2cenergies.fr`, à activer en Plan 6 après bascule DNS)
- `develop` → staging (`preprod.a2cenergies.fr`, auto-deploy via Plesk Git)
- `feature/*` → branches de dev, mergées dans `develop` via PR

Le script `deploy/post-deploy.sh` est exécuté par Plesk après chaque pull (composer install, migrate, npm build, optimize).

## Structure du projet

```
.
├── app/
│   ├── Http/Controllers/        # HomeController, HealthController
│   └── Services/LiveProduction/ # Source production (interface + ProfileBasedSource)
├── deploy/
│   └── post-deploy.sh           # Hook Plesk
├── docs/
│   ├── plesk-setup.md           # Procédure serveur
│   ├── live-production-data.json # Profil-type 288 points (Plan 1)
│   └── superpowers/             # Specs et plans d'implémentation
├── public/
│   └── fonts/                   # Inter + JetBrains Mono auto-hébergées (18 fichiers)
├── resources/
│   ├── css/app.css              # Tailwind + tokens design system
│   ├── js/app.js                # Alpine.js
│   └── views/
│       ├── components/          # Composants Blade alignés design system
│       │   └── layouts/         # Layouts (public + admin)
│       └── home.blade.php       # Home placeholder Plan 1
├── routes/
│   └── web.php                  # `/` (home) + `/healthz`
└── tests/                       # Pest 3
```

## Documentation

- [`docs/superpowers/specs/2026-05-01-a2c-energies-website-design.md`](docs/superpowers/specs/2026-05-01-a2c-energies-website-design.md) — spec de référence
- [`docs/superpowers/plans/`](docs/superpowers/plans/) — plans d'implémentation par lot
- [`docs/plesk-setup.md`](docs/plesk-setup.md) — setup serveur

## Contact projet

- Owner : Nicolas (`nicolas@voilavoila.tv`)
- Client : A2C Énergies — Fabio &amp; Yannick — Maubec (38), Auvergne-Rhône-Alpes
