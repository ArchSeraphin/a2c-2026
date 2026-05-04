# Plan 1 — Fondations & déploiement (A2C Énergies)

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Mettre en place un squelette Laravel 11 déployé sur `preprod.a2cenergies.fr` via Git auto-deploy Plesk, avec les tokens du design system intégrés à Tailwind, des layouts Blade publics et admin de base, des fonts auto-hébergées, un health-check vérifiable, Pest configuré, et la chaîne CI Plesk fonctionnelle.

**Architecture :** Application Laravel monolithique (PHP 8.3+, MySQL 8). Front public en Blade + Tailwind v3 + Alpine.js. Build via Vite. Pas encore de Filament dans ce plan (Plan 2). Pas encore de modèles métiers (Plan 2). Tout est designé pour que Plan 2 puisse s'y greffer sans refacto.

**Tech Stack :**
- PHP 8.3+, Laravel 11.x, MySQL 8.x
- Vite 5, Tailwind CSS 3.4+, Alpine.js 3
- Pest 3 (tests), Laravel Pint (formatting)
- Fonts Inter (300/400/500/600/700/800) + JetBrains Mono (400/500/600), auto-hébergées (sous-set `latin-ext`)
- Hébergement : Plesk + VPS OVH

**Pré-requis machine locale :**
- PHP 8.3+ (ex: via Herd ou `brew install php@8.3`)
- Composer 2.7+
- Node 20+
- Git
- Optionnel : SQLite (déjà avec PHP)

**Pré-requis serveur :**
- VPS OVH Plesk Obsidian, Git extension activée
- PHP 8.3 activé pour les domaines à créer
- MySQL 8 disponible

---

## File Structure (cible à la fin du plan)

```
.
├── .env.example                      # Template env (versionné)
├── .gitattributes                    # Règles export-ignore
├── .gitignore                        # Standard Laravel + ajouts projet
├── README.md                         # Doc projet + setup local + setup Plesk
├── app/
│   ├── Http/Controllers/
│   │   ├── Controller.php
│   │   ├── HomeController.php        # Placeholder home
│   │   └── HealthController.php      # /healthz
│   └── Services/LiveProduction/
│       ├── LiveProductionSource.php  # Interface
│       └── ProfileBasedSource.php    # V1 implémentation profil-type
├── bootstrap/app.php
├── composer.json / composer.lock
├── config/
│   ├── app.php                       # timezone Europe/Paris, locale fr
│   └── …                             # Standard Laravel
├── database/
│   └── migrations/                   # Vide pour ce plan
├── deploy/
│   └── post-deploy.sh                # Script lancé par Plesk après pull
├── docs/
│   ├── superpowers/                  # Specs et plans (existant)
│   ├── plesk-setup.md                # Procédure Plesk (vhost, MySQL, Git)
│   └── live-production-data.json     # 288 points journée-type (V1)
├── package.json / package-lock.json
├── phpunit.xml / pest.xml
├── public/
│   ├── index.php                     # Standard Laravel
│   ├── fonts/                        # Inter + JetBrains Mono auto-hébergés
│   │   ├── inter-v*-latin-ext-*.woff2
│   │   └── jetbrains-mono-v*-latin-ext-*.woff2
│   └── favicon.ico                   # Placeholder
├── resources/
│   ├── css/
│   │   ├── app.css                   # Tailwind + tokens design system + @font-face
│   │   └── components/               # CSS composants (KPI, badge, btn…)
│   │       ├── buttons.css
│   │       ├── badges.css
│   │       ├── cards.css
│   │       └── live-pill.css
│   ├── js/
│   │   ├── app.js                    # Alpine + petits modules
│   │   └── live-production.js        # Composant live-pill (lecture du JSON statique)
│   └── views/
│       ├── layouts/
│       │   ├── public.blade.php      # Layout site public
│       │   └── admin.blade.php       # Placeholder pour Filament (Plan 2)
│       ├── components/               # Composants Blade
│       │   ├── btn.blade.php
│       │   ├── badge.blade.php
│       │   ├── kpi.blade.php
│       │   ├── live-pill.blade.php
│       │   ├── header.blade.php      # Header public
│       │   ├── footer.blade.php      # Footer public
│       │   └── meta.blade.php        # SEO meta (title, desc, OG, canonical)
│       ├── home.blade.php            # Placeholder home
│       └── errors/
│           └── 404.blade.php         # 404 stylé
├── routes/
│   ├── web.php                       # Routes publiques (home + health)
│   └── console.php
├── tailwind.config.js                # Tokens design system mappés
├── tests/
│   ├── Feature/
│   │   ├── HealthCheckTest.php
│   │   ├── HomePageTest.php
│   │   └── MetaTagsTest.php
│   ├── Unit/
│   │   └── Services/
│   │       └── LiveProduction/
│   │           └── ProfileBasedSourceTest.php
│   ├── Pest.php
│   └── TestCase.php
└── vite.config.js                    # Build assets
```

---

## Task 1 : Initialiser le repo git local et le `.gitignore`

**Files:**
- Create: `.gitignore`
- Create: `.gitattributes`
- Create: `README.md`

- [ ] **Step 1 : Vérifier qu'on est dans le bon dossier et qu'il n'y a pas déjà un `.git`**

```bash
pwd
# Doit afficher: /Users/seraphin/Library/CloudStorage/SynologyDrive/02_Trinity/Projet/github/a2c-2026
ls -la .git 2>&1 | head -1
# Doit afficher: ls: .git: No such file or directory
```

- [ ] **Step 2 : Initialiser git**

```bash
git init -b main
```

Expected: `Initialized empty Git repository in …/.git/`

- [ ] **Step 3 : Créer `.gitignore`**

Contenu du fichier `.gitignore` :

```
/.phpunit.cache
/node_modules
/public/build
/public/hot
/public/storage
/storage/*.key
/storage/pail
/vendor
.env
.env.backup
.env.production
.env.staging
.env.local
.phpactor.json
.phpunit.result.cache
Homestead.json
Homestead.yaml
auth.json
npm-debug.log
yarn-error.log
/.fleet
/.idea
/.nova
/.vscode
/.zed
.DS_Store

# Plesk-specific
/.plesk-stat-cache

# Storage / app artifacts (future)
/storage/app/legacy-media

# OS
Thumbs.db
```

- [ ] **Step 4 : Créer `.gitattributes`**

Contenu :

```
* text=auto eol=lf

/.github                export-ignore
/tests                  export-ignore
/docs                   export-ignore
.editorconfig           export-ignore
.gitattributes          export-ignore
.gitignore              export-ignore
phpunit.xml             export-ignore
README.md               export-ignore
```

- [ ] **Step 5 : Créer un `README.md` minimal**

```markdown
# A2C Énergies — site & backoffice

Refonte du site a2cenergies.fr — Laravel 11 + Filament 3, déployé sur Plesk + VPS OVH.

## Stack
PHP 8.3+, Laravel 11, MySQL 8, Tailwind v3, Alpine.js, Pest 3.

## Setup local
Voir `docs/setup-local.md` (à venir).

## Setup serveur
Voir `docs/plesk-setup.md`.
```

- [ ] **Step 6 : Premier commit du squelette de repo**

```bash
git add .gitignore .gitattributes README.md docs/
git commit -m "chore: init repo with gitignore, gitattributes, README and existing docs"
```

Expected: 1 commit créé sur la branche `main`.

---

## Task 2 : Créer le projet Laravel dans le répertoire courant

**Files:**
- Create: tous les fichiers d'un projet Laravel 11 fresh.

- [ ] **Step 1 : Vérifier la version de PHP locale**

```bash
php -v
```

Expected : `PHP 8.3.x` ou supérieur. Si non, installer via Herd ou `brew install php@8.3` avant de continuer.

- [ ] **Step 2 : Créer Laravel dans un dossier temporaire puis copier le contenu**

Composer ne crée pas de projet dans un dossier non-vide. On contourne via dossier temporaire :

```bash
cd /tmp
composer create-project laravel/laravel:^11.0 a2c-temp --prefer-dist
cd a2c-temp
```

Expected : projet Laravel créé dans `/tmp/a2c-temp` sans erreur.

- [ ] **Step 3 : Copier le contenu (sauf le `.git` du projet temp et le README qu'on a déjà)**

⚠️ **Important** : `--exclude='.gitignore'` (sans slash) exclurait aussi les `.gitignore` internes Laravel (`bootstrap/cache/.gitignore`, `storage/framework/views/.gitignore`, etc.) qui sont indispensables. On utilise `--exclude='/.gitignore'` (avec slash de tête) pour ne cibler que celui à la racine.

```bash
cd "/Users/seraphin/Library/CloudStorage/SynologyDrive/02_Trinity/Projet/github/a2c-2026"
rsync -a --exclude='.git' --exclude='/README.md' --exclude='/.gitignore' --exclude='/.gitattributes' /tmp/a2c-temp/ ./
rm -rf /tmp/a2c-temp
```

Expected : tous les fichiers Laravel apparaissent dans le dossier projet, **incluant les `.gitignore` internes** des dossiers `bootstrap/cache/`, `storage/app/`, `storage/framework/*`, `storage/logs/` (sinon les caches Laravel runtime se feront committer par erreur).

Vérifier après rsync :

```bash
ls bootstrap/cache/.gitignore storage/framework/views/.gitignore storage/logs/.gitignore database/.gitignore
```

Expected : 4 fichiers présents.

- [ ] **Step 4 : Vérifier que Laravel répond**

```bash
php artisan --version
```

Expected : `Laravel Framework 11.x.x`

- [ ] **Step 5 : Lancer le serveur de dev pour valider**

```bash
php artisan serve
```

Ouvrir `http://127.0.0.1:8000` dans un navigateur. Expected : page d'accueil Laravel par défaut visible. Stop avec Ctrl+C.

- [ ] **Step 6 : Commit**

```bash
git add .
git commit -m "feat: scaffold Laravel 11 project"
```

---

## Task 3 : Configurer `config/app.php` (timezone, locale, name)

**Files:**
- Modify: `config/app.php`
- Modify: `.env.example`

- [ ] **Step 1 : Modifier `config/app.php`**

Ouvrir `config/app.php` et changer les valeurs :

```php
'name' => env('APP_NAME', 'A2C Énergies'),
// …
'timezone' => 'Europe/Paris',
// …
'locale' => 'fr',
'fallback_locale' => 'fr',
'faker_locale' => 'fr_FR',
```

- [ ] **Step 2 : Modifier `.env.example`**

Définir les bonnes valeurs par défaut :

```
APP_NAME="A2C Énergies"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost
APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_FAKER_LOCALE=fr_FR
APP_MAINTENANCE_DRIVER=file
APP_TIMEZONE=Europe/Paris

LOG_CHANNEL=daily
LOG_LEVEL=debug
LOG_DAILY_DAYS=14

DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=a2c
# DB_USERNAME=
# DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=false

CACHE_STORE=file
QUEUE_CONNECTION=database

MAIL_MAILER=log
MAIL_FROM_ADDRESS="contact@a2cenergies.fr"
MAIL_FROM_NAME="${APP_NAME}"

# Cloudflare Turnstile (formulaires) — clés à fournir en Plan 6
TURNSTILE_SITE_KEY=
TURNSTILE_SECRET_KEY=

# Matomo (Plan 6)
MATOMO_URL=
MATOMO_SITE_ID=
```

- [ ] **Step 3 : Régénérer la clé d'app si nécessaire**

```bash
cp .env.example .env
php artisan key:generate
```

- [ ] **Step 4 : Vérifier**

```bash
php artisan tinker --execute="echo config('app.timezone');"
```

Expected : `Europe/Paris`

- [ ] **Step 5 : Commit**

```bash
git add config/app.php .env.example
git commit -m "chore: configure timezone Europe/Paris, locale fr, app name"
```

---

## Task 4 : Installer Pest et écrire le test de health-check (TDD)

**Files:**
- Modify: `composer.json`
- Create: `tests/Feature/HealthCheckTest.php`
- Modify: `tests/Pest.php`
- Create: `app/Http/Controllers/HealthController.php`
- Modify: `routes/web.php`

- [ ] **Step 1 : Installer Pest**

```bash
composer require pestphp/pest pestphp/pest-plugin-laravel --dev --with-all-dependencies
```

⚠️ Pest v3 a retiré la commande `php artisan pest:install` — il faut créer `tests/Pest.php` manuellement à partir du stub fourni :

```bash
cp vendor/pestphp/pest-plugin-laravel/stubs/Laravel/Pest.php tests/Pest.php
```

Expected : `tests/Pest.php` présent (stub Laravel officiel, ~25 lignes incluant `uses(\Tests\TestCase::class)->in('Feature')`).

- [ ] **Step 2 : Vérifier que la config Pest fonctionne**

```bash
./vendor/bin/pest
```

Expected : 2 tests passent (les exemples par défaut).

- [ ] **Step 3 : Écrire le test failing pour `/healthz`**

Créer `tests/Feature/HealthCheckTest.php` :

```php
<?php

it('responds 200 with status ok on /healthz', function () {
    $response = $this->get('/healthz');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/json');
    $response->assertExactJson([
        'status' => 'ok',
        'app' => 'A2C Énergies',
    ]);
});
```

- [ ] **Step 4 : Lancer le test et vérifier qu'il échoue**

```bash
./vendor/bin/pest tests/Feature/HealthCheckTest.php
```

Expected : FAIL (`Expected status code 200, got 404` car la route n'existe pas).

- [ ] **Step 5 : Créer `HealthController`**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'app' => config('app.name'),
        ]);
    }
}
```

- [ ] **Step 6 : Ajouter la route dans `routes/web.php`**

Ajouter en bas du fichier :

```php
use App\Http\Controllers\HealthController;

Route::get('/healthz', HealthController::class)->name('health');
```

- [ ] **Step 7 : Lancer le test, vérifier qu'il passe**

```bash
./vendor/bin/pest tests/Feature/HealthCheckTest.php
```

Expected : PASS.

- [ ] **Step 8 : Commit**

```bash
git add composer.json composer.lock tests/ app/Http/Controllers/HealthController.php routes/web.php
git commit -m "feat: install Pest and add /healthz endpoint with passing test"
```

---

## Task 5 : Installer Tailwind CSS v3 + dépendances front

**Files:**
- Modify: `package.json`
- Create: `tailwind.config.js`
- Create: `postcss.config.js` (si non présent)
- Modify: `vite.config.js`
- Modify: `resources/css/app.css`

- [ ] **Step 1 : Installer Tailwind v3, Alpine.js et PostCSS**

```bash
npm install -D tailwindcss@^3.4 postcss autoprefixer
npm install alpinejs
```

- [ ] **Step 2 : Initialiser Tailwind**

```bash
npx tailwindcss init -p
```

Expected : `tailwind.config.js` et `postcss.config.js` créés.

- [ ] **Step 3 : Configurer `tailwind.config.js`**

Remplacer le contenu :

```js
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './app/**/*.php',
  ],
  theme: {
    extend: {},
  },
  plugins: [],
};
```

- [ ] **Step 4 : Vérifier `vite.config.js`**

S'assurer que le contenu est :

```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
```

- [ ] **Step 5 : Initialiser `resources/css/app.css`**

Remplacer le contenu existant par :

```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

- [ ] **Step 6 : Initialiser `resources/js/app.js`**

```js
import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();
```

- [ ] **Step 7 : Vérifier le build**

```bash
npm run build
```

Expected : `public/build/` créé sans erreur, fichiers CSS et JS générés.

- [ ] **Step 8 : Commit**

```bash
git add package.json package-lock.json tailwind.config.js postcss.config.js vite.config.js resources/css/app.css resources/js/app.js
git commit -m "feat: install Tailwind v3 and Alpine.js"
```

---

## Task 6 : Intégrer les tokens du design system A2C dans Tailwind

**Files:**
- Modify: `tailwind.config.js`
- Modify: `resources/css/app.css`

- [ ] **Step 1 : Étendre `tailwind.config.js` avec les tokens du design system**

Remplacer le `theme.extend` :

```js
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './app/**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        bg: '#FAFAF7',
        panel: '#FFFFFF',
        ink: '#0E1410',
        ink2: '#3A423D',
        muted: '#7A8079',
        hair: '#E6E6DF',
        green: {
          DEFAULT: '#0A4D2E',
          light: '#DFF5E6',
        },
        yellow: {
          DEFAULT: '#F5C542',
          soft: '#FEF7D8',
        },
        accent: '#16A34A',
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
      },
      letterSpacing: {
        'tight-1': '-1px',
        'tight-2': '-1.6px',
        'tight-3': '-2.5px',
      },
      borderRadius: {
        'sm-token': '6px',
        'md-token': '8px',
        'lg-token': '10px',
        'xl-token': '12px',
        '2xl-token': '16px',
      },
      boxShadow: {
        'e1': '0 1px 2px rgba(14,20,16,0.04), 0 1px 3px rgba(14,20,16,0.06)',
        'e2': '0 4px 6px -2px rgba(14,20,16,0.05), 0 8px 16px -4px rgba(14,20,16,0.08)',
        'e3': '0 12px 24px -8px rgba(14,20,16,0.12), 0 24px 48px -12px rgba(14,20,16,0.18)',
      },
      maxWidth: {
        'page': '1280px',
      },
      spacing: {
        '0.5': '2px',
        // 4px-based scale (1=4, 2=8, 3=12, 4=16, 6=24, 8=32, 10=40, 16=64) — déjà supporté par Tailwind par défaut
      },
    },
  },
  plugins: [],
};
```

- [ ] **Step 2 : Mettre à jour `resources/css/app.css` avec les variables CSS et les bases**

Remplacer le contenu :

```css
@tailwind base;
@tailwind components;
@tailwind utilities;

@layer base {
  :root {
    --bg: #FAFAF7;
    --panel: #FFFFFF;
    --ink: #0E1410;
    --ink2: #3A423D;
    --muted: #7A8079;
    --hair: #E6E6DF;
    --green: #0A4D2E;
    --green-light: #DFF5E6;
    --yellow: #F5C542;
    --yellow-soft: #FEF7D8;
    --accent: #16A34A;
  }

  html {
    background: var(--bg);
    color: var(--ink);
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 14px;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
  }

  body {
    margin: 0;
    padding: 0;
  }

  h1, h2, h3, h4 {
    margin: 0;
    letter-spacing: -0.5px;
  }
}
```

- [ ] **Step 3 : Rebuild pour valider**

```bash
npm run build
```

Expected : build OK, pas d'erreur de configuration Tailwind.

- [ ] **Step 4 : Commit**

```bash
git add tailwind.config.js resources/css/app.css
git commit -m "feat: integrate A2C design system tokens into Tailwind"
```

---

## Task 7 : Auto-héberger les fonts Inter et JetBrains Mono

**Files:**
- Create: `public/fonts/` (dossier + fichiers .woff2)
- Modify: `resources/css/app.css`

- [ ] **Step 1 : Récupérer Inter et JetBrains Mono auto-hébergés**

Utiliser le service `google-webfonts-helper` (https://gwfh.mranftl.com/fonts) ou télécharger directement depuis https://fonts.google.com.

Poids requis :
- Inter : 300, 400, 500, 600, 700, 800
- JetBrains Mono : 400, 500, 600

Format requis : `woff2` uniquement, charset `latin-ext` (suffit pour le français + fallback européen).

```bash
mkdir -p public/fonts
```

Télécharger les fichiers `.woff2` (un par poids et famille) et les placer dans `public/fonts/`. Nommage suggéré :

```
public/fonts/inter-300.woff2
public/fonts/inter-400.woff2
public/fonts/inter-500.woff2
public/fonts/inter-600.woff2
public/fonts/inter-700.woff2
public/fonts/inter-800.woff2
public/fonts/jetbrains-mono-400.woff2
public/fonts/jetbrains-mono-500.woff2
public/fonts/jetbrains-mono-600.woff2
```

- [ ] **Step 2 : Vérifier la présence des fichiers**

```bash
ls -lah public/fonts/
```

Expected : 9 fichiers `.woff2`.

- [ ] **Step 3 : Ajouter les `@font-face` dans `resources/css/app.css`**

En haut du fichier, **avant** `@tailwind base;` :

```css
/* ── Fonts auto-hébergées ────────────────────────── */
@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 300;
  font-display: swap;
  src: url('/fonts/inter-300.woff2') format('woff2');
}
@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url('/fonts/inter-400.woff2') format('woff2');
}
@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 500;
  font-display: swap;
  src: url('/fonts/inter-500.woff2') format('woff2');
}
@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 600;
  font-display: swap;
  src: url('/fonts/inter-600.woff2') format('woff2');
}
@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url('/fonts/inter-700.woff2') format('woff2');
}
@font-face {
  font-family: 'Inter';
  font-style: normal;
  font-weight: 800;
  font-display: swap;
  src: url('/fonts/inter-800.woff2') format('woff2');
}
@font-face {
  font-family: 'JetBrains Mono';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url('/fonts/jetbrains-mono-400.woff2') format('woff2');
}
@font-face {
  font-family: 'JetBrains Mono';
  font-style: normal;
  font-weight: 500;
  font-display: swap;
  src: url('/fonts/jetbrains-mono-500.woff2') format('woff2');
}
@font-face {
  font-family: 'JetBrains Mono';
  font-style: normal;
  font-weight: 600;
  font-display: swap;
  src: url('/fonts/jetbrains-mono-600.woff2') format('woff2');
}

@tailwind base;
@tailwind components;
@tailwind utilities;

/* … (le reste du fichier inchangé) */
```

- [ ] **Step 4 : Rebuild et tester en local**

```bash
npm run build
php artisan serve &
SERVER_PID=$!
sleep 2
curl -sI http://127.0.0.1:8000/fonts/inter-600.woff2 | head -1
kill $SERVER_PID
```

Expected : `HTTP/1.1 200 OK`.

- [ ] **Step 5 : Commit**

```bash
git add public/fonts/ resources/css/app.css
git commit -m "feat: self-host Inter and JetBrains Mono fonts"
```

---

## Task 8 : Créer les composants Blade de base (btn, badge, kpi, live-pill, header, footer, meta)

**Files:**
- Create: `resources/views/components/btn.blade.php`
- Create: `resources/views/components/badge.blade.php`
- Create: `resources/views/components/kpi.blade.php`
- Create: `resources/views/components/live-pill.blade.php`
- Create: `resources/views/components/header.blade.php`
- Create: `resources/views/components/footer.blade.php`
- Create: `resources/views/components/meta.blade.php`

- [ ] **Step 1 : `resources/views/components/btn.blade.php`**

```blade
@props(['variant' => 'primary', 'tag' => 'button', 'href' => null])

@php
$base = 'inline-flex items-center justify-center px-[18px] py-[11px] rounded-lg-token text-[13.5px] font-medium border border-transparent transition-opacity hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-green/30';
$variants = [
    'primary' => 'bg-ink text-white',
    'success' => 'bg-green text-white',
    'accent' => 'bg-yellow text-ink font-semibold',
    'ghost' => 'bg-panel text-ink border-hair',
    'text' => 'bg-transparent text-green !p-0 !py-1 font-semibold',
];
$classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($tag === 'a' || $href)
  <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
  </a>
@else
  <button {{ $attributes->merge(['class' => $classes, 'type' => 'button']) }}>
    {{ $slot }}
  </button>
@endif
```

- [ ] **Step 2 : `resources/views/components/badge.blade.php`**

```blade
@props(['variant' => 'neutral'])

@php
$base = 'inline-flex items-center gap-1.5 px-[11px] py-[5px] rounded-full text-xs font-medium';
$variants = [
    'success' => 'bg-green-light text-green',
    'warn' => 'bg-yellow-soft text-[#7a5b00]',
    'neutral' => 'bg-bg text-ink2 border border-hair',
];
$dotVariants = [
    'success' => 'bg-accent',
    'warn' => 'bg-yellow',
    'neutral' => 'bg-muted',
];
$classes = $base . ' ' . ($variants[$variant] ?? $variants['neutral']);
$dot = $dotVariants[$variant] ?? $dotVariants['neutral'];
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
  @if($variant === 'success')<span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>@endif
  {{ $slot }}
</span>
```

- [ ] **Step 3 : `resources/views/components/kpi.blade.php`**

```blade
@props(['label', 'value', 'sub' => null])

<div {{ $attributes->merge(['class' => 'p-5 border border-hair rounded-xl-token bg-panel']) }}>
  <div class="text-[11px] uppercase tracking-[1px] text-muted">{{ $label }}</div>
  <div class="font-mono text-[28px] font-semibold text-green mt-1 tracking-tight-1">{{ $value }}</div>
  @if($sub)
    <div class="text-[11.5px] text-muted mt-1">{{ $sub }}</div>
  @endif
</div>
```

- [ ] **Step 4 : `resources/views/components/live-pill.blade.php`**

```blade
@props(['data', 'unit' => 'kWh', 'label' => 'Production en direct', 'caption' => 'Profil-type d\'une installation 6 kWc, journée ensoleillée de printemps.'])

<div
  x-data="livePill(@js($data))"
  x-init="start()"
  {{ $attributes->merge(['class' => 'bg-panel border border-hair rounded-xl-token p-5 min-w-[240px]']) }}
>
  <div class="flex items-center justify-between mb-2">
    <span class="text-[11px] uppercase tracking-[1.5px] font-medium text-muted">{{ $label }}</span>
    <span class="w-1.5 h-1.5 rounded-full bg-accent" style="box-shadow: 0 0 0 4px var(--green-light);"></span>
  </div>
  <div class="font-mono text-[26px] font-semibold text-green tracking-tight-1">
    <span x-text="current.toFixed(2)">0,00</span>
    <span class="text-sm text-ink2 font-normal">{{ $unit }}</span>
  </div>
  <svg viewBox="0 0 200 30" class="w-full h-7 mt-1">
    <path :d="path" fill="none" stroke="var(--green)" stroke-width="1.5" />
  </svg>
  <p class="text-[11px] text-muted mt-2 leading-snug">{{ $caption }}</p>
</div>
```

- [ ] **Step 5 : `resources/views/components/meta.blade.php`** — contient title/desc/canonical/OG/Twitter

```blade
@props([
  'title' => null,
  'description' => null,
  'canonical' => null,
  'ogImage' => null,
  'noindex' => false,
])

@php
$brand = config('app.name');
$fullTitle = $title ? "$title · $brand" : "$brand · Installateur photovoltaïque & bornes de recharge en Auvergne-Rhône-Alpes";
$desc = $description ?? "A2C Énergies installe panneaux photovoltaïques et bornes de recharge en Auvergne-Rhône-Alpes. Étude gratuite, certifications RGE, suivi de production.";
$canonical = $canonical ?? url()->current();
$ogImage = $ogImage ?? asset('img/og-default.jpg');
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $desc }}">
<link rel="canonical" href="{{ $canonical }}">
@if($noindex)<meta name="robots" content="noindex, nofollow">@endif

<meta property="og:type" content="website">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:locale" content="fr_FR">
<meta property="og:site_name" content="{{ $brand }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $desc }}">
<meta name="twitter:image" content="{{ $ogImage }}">
```

- [ ] **Step 6 : `resources/views/components/header.blade.php`**

```blade
<header class="border-b border-hair bg-panel">
  <div class="max-w-page mx-auto px-14 py-6 flex items-center justify-between">
    <a href="{{ route('home') }}" class="flex items-center gap-3">
      <span class="w-9 h-9 rounded-[9px] bg-green text-white flex items-center justify-center font-bold text-[13px] tracking-wider">A2C</span>
      <span class="font-semibold text-base text-ink">A2C Énergies</span>
    </a>
    <nav class="flex items-center gap-7 text-[13.5px]">
      <a href="/qui-sommes-nous" class="text-ink2 hover:text-ink">Qui sommes-nous</a>
      <a href="/photovoltaique" class="text-ink2 hover:text-ink">Photovoltaïque</a>
      <a href="/borne-de-recharge" class="text-ink2 hover:text-ink">Borne de recharge</a>
      <a href="/nos-realisations" class="text-ink2 hover:text-ink">Réalisations</a>
      <a href="/actus" class="text-ink2 hover:text-ink">Actus</a>
      <a href="/contact" class="text-ink2 hover:text-ink">Contact</a>
      <x-btn variant="primary" tag="a" href="/contact">Étude gratuite →</x-btn>
    </nav>
  </div>
</header>
```

- [ ] **Step 7 : `resources/views/components/footer.blade.php`**

```blade
<footer class="border-t border-hair mt-24 bg-panel">
  <div class="max-w-page mx-auto px-14 py-12 grid grid-cols-4 gap-10 text-[13px] text-ink2">
    <div>
      <div class="flex items-center gap-3 mb-4">
        <span class="w-9 h-9 rounded-[9px] bg-green text-white flex items-center justify-center font-bold text-[13px]">A2C</span>
        <span class="font-semibold text-ink">A2C Énergies</span>
      </div>
      <address class="not-italic leading-relaxed">
        Route du Courtil Jacquet<br>
        38300 Maubec, France<br>
        <a href="tel:+33437035710" class="text-ink hover:underline">04 37 03 57 10</a><br>
        <a href="mailto:contact@a2cenergies.fr" class="text-ink hover:underline">contact@a2cenergies.fr</a>
      </address>
    </div>
    <div>
      <div class="text-[11px] uppercase tracking-[1.5px] text-muted mb-3">Solutions</div>
      <ul class="space-y-1.5">
        <li><a href="/photovoltaique" class="hover:text-ink">Photovoltaïque</a></li>
        <li><a href="/borne-de-recharge" class="hover:text-ink">Borne de recharge</a></li>
        <li><a href="/aides-primes-photovoltaique" class="hover:text-ink">Aides &amp; primes</a></li>
      </ul>
    </div>
    <div>
      <div class="text-[11px] uppercase tracking-[1.5px] text-muted mb-3">Entreprise</div>
      <ul class="space-y-1.5">
        <li><a href="/qui-sommes-nous" class="hover:text-ink">Qui sommes-nous</a></li>
        <li><a href="/nos-realisations" class="hover:text-ink">Réalisations</a></li>
        <li><a href="/actus" class="hover:text-ink">Actus</a></li>
        <li><a href="/avis-clients" class="hover:text-ink">Avis clients</a></li>
        <li><a href="/faq" class="hover:text-ink">FAQ</a></li>
      </ul>
    </div>
    <div>
      <div class="text-[11px] uppercase tracking-[1.5px] text-muted mb-3">Légal</div>
      <ul class="space-y-1.5">
        <li><a href="/mentions-legales" class="hover:text-ink">Mentions légales</a></li>
        <li><a href="/politique-confidentialite" class="hover:text-ink">Politique de confidentialité</a></li>
        <li><a href="/cookies" class="hover:text-ink">Cookies</a></li>
      </ul>
    </div>
  </div>
  <div class="border-t border-hair">
    <div class="max-w-page mx-auto px-14 py-5 font-mono text-[11px] text-muted flex justify-between">
      <span>© {{ date('Y') }} A2C ÉNERGIES — TOUS DROITS RÉSERVÉS</span>
      <span>Installateur RGE QualiPV · QualiBat · IRVE</span>
    </div>
  </div>
</footer>
```

- [ ] **Step 8 : Vérifier que les composants compilent**

Créer une page de test temporaire pour les visualiser. On le fera dans la Task 10. Pour l'instant, simple lint :

```bash
php artisan view:cache
php artisan view:clear
```

Expected : pas d'erreur Blade.

- [ ] **Step 9 : Commit**

```bash
git add resources/views/components/
git commit -m "feat: add base Blade components (btn, badge, kpi, live-pill, header, footer, meta)"
```

---

## Task 9 : Créer le layout public et le layout admin (placeholder Filament)

**Files:**
- Create: `resources/views/components/layouts/public.blade.php`
- Create: `resources/views/components/layouts/admin.blade.php`

- [ ] **Step 1 : `resources/views/components/layouts/public.blade.php`**

```blade
<!DOCTYPE html>
<html lang="fr" class="bg-bg text-ink">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="preload" as="font" type="font/woff2" href="/fonts/inter-600.woff2" crossorigin>

  <x-meta
    :title="$metaTitle ?? null"
    :description="$metaDescription ?? null"
    :canonical="$canonical ?? null"
    :og-image="$ogImage ?? null"
    :noindex="$noindex ?? false"
  />

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="icon" href="/favicon.ico" sizes="any">
</head>
<body class="font-sans">
  <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:bg-green focus:text-white focus:px-3 focus:py-2 focus:rounded-md-token">
    Aller au contenu
  </a>

  <x-header />

  <main id="main" class="max-w-page mx-auto px-14 py-16">
    {{ $slot }}
  </main>

  <x-footer />
</body>
</html>
```

- [ ] **Step 2 : `resources/views/components/layouts/admin.blade.php`** — placeholder, sera remplacé par Filament en Plan 2

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin · A2C Énergies</title>
  <meta name="robots" content="noindex, nofollow">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg">
  <main class="max-w-page mx-auto px-14 py-16">
    {{ $slot }}
  </main>
</body>
</html>
```

- [ ] **Step 3 : Commit**

```bash
git add resources/views/components/layouts/
git commit -m "feat: add public and admin layouts"
```

---

## Task 10 : Créer la home placeholder + test, et un OG image par défaut

**Files:**
- Modify: `routes/web.php`
- Create: `app/Http/Controllers/HomeController.php`
- Create: `resources/views/home.blade.php`
- Create: `public/img/og-default.jpg` (placeholder)
- Create: `tests/Feature/HomePageTest.php`

- [ ] **Step 1 : Créer une image OG par défaut placeholder**

```bash
mkdir -p public/img
# Image neutre 1200×630 — placeholder simple à remplacer en production
# On crée un fichier vide pour passer la signature, à remplacer manuellement avant prod
touch public/img/og-default.jpg
```

⚠️ **À remplacer avant la mise en prod** par une vraie image 1200×630 aux couleurs A2C (à fournir par le client ou à designer).

- [ ] **Step 2 : Test failing pour la home**

```php
<?php

it('renders home page with brand title and CTA', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('A2C Énergies', false);
    $response->assertSee('Étude gratuite', false);
    $response->assertSee('<x-meta', false)->status() === 200; // sanity, will adapt
});

it('home page exposes canonical and og:image', function () {
    $response = $this->get('/');
    $response->assertSee('<link rel="canonical"', false);
    $response->assertSee('<meta property="og:image"', false);
});
```

Sauver dans `tests/Feature/HomePageTest.php`.

- [ ] **Step 3 : Lancer le test, vérifier l'échec**

```bash
./vendor/bin/pest tests/Feature/HomePageTest.php
```

Expected : FAIL (la route home par défaut ne renvoie pas notre layout).

- [ ] **Step 4 : Créer `HomeController`**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home');
    }
}
```

- [ ] **Step 5 : Créer `resources/views/home.blade.php`**

```blade
<x-layouts.public>
  <section class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr] gap-14 items-end mb-24">
    <div>
      <div class="text-[11px] uppercase tracking-[1.5px] text-muted mb-6">Installateur en Auvergne-Rhône-Alpes</div>
      <h1 class="text-[72px] leading-none font-semibold tracking-tight-3">
        Reprenez la main sur<br>votre <em class="not-italic text-green">énergie.</em>
      </h1>
      <p class="text-base text-ink2 mt-6 max-w-[520px] leading-relaxed">
        Photovoltaïque et bornes de recharge installés par Fabio &amp; Yannick. Étude personnalisée, suivi de production en temps réel, certifications RGE.
      </p>
      <div class="mt-8 flex gap-3">
        <x-btn variant="primary" tag="a" href="/contact">Étude gratuite →</x-btn>
        <x-btn variant="ghost" tag="a" href="/nos-realisations">Voir nos réalisations</x-btn>
      </div>
    </div>
    <div>
      {{-- Le composant <x-live-pill> existe (Task 8) mais son contrôleur Alpine est ajouté au Plan 3 quand la home sera construite pour de vrai. Ici on affiche un texte placeholder. --}}
      <p class="text-muted text-[11px] uppercase tracking-[1.5px]">Aperçu temps réel — à venir.</p>
    </div>
  </section>

  <p class="text-muted">Site en construction — les sections détaillées arrivent au Plan 3.</p>
</x-layouts.public>
```

- [ ] **Step 6 : Mettre à jour `routes/web.php`**

```php
use App\Http\Controllers\HealthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/healthz', HealthController::class)->name('health');
```

(supprimer la route par défaut `Route::view('/', 'welcome')` si elle existe)

- [ ] **Step 7 : Adapter le test pour matcher la sortie réelle**

```php
<?php

it('renders home page with brand title and CTA', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('A2C Énergies', false);
    $response->assertSee('Étude gratuite', false);
    $response->assertSee('Reprenez la main sur', false);
});

it('home page exposes canonical and og:image', function () {
    $response = $this->get('/');
    $response->assertSee('<link rel="canonical"', false);
    $response->assertSee('<meta property="og:image"', false);
});
```

- [ ] **Step 8 : Lancer le test, vérifier qu'il passe**

```bash
./vendor/bin/pest tests/Feature/HomePageTest.php
```

Expected : PASS (2 passed).

- [ ] **Step 9 : Commit**

```bash
git add routes/web.php app/Http/Controllers/HomeController.php resources/views/home.blade.php public/img/ tests/Feature/HomePageTest.php
git commit -m "feat: home placeholder route + view + tests"
```

---

## Task 11 : Test pour les meta tags (canonical, OG, Twitter)

**Files:**
- Create: `tests/Feature/MetaTagsTest.php`

- [ ] **Step 1 : Test failing**

```php
<?php

it('home page renders canonical, og and twitter meta tags', function () {
    $response = $this->get('/');

    $response->assertSee('<link rel="canonical" href="' . url('/') . '"', false);
    $response->assertSee('<meta property="og:type" content="website">', false);
    $response->assertSee('<meta property="og:locale" content="fr_FR">', false);
    $response->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
});

it('home page title contains brand name', function () {
    $response = $this->get('/');

    $response->assertSee('<title>', false);
    $response->assertSee('A2C Énergies', false);
});
```

- [ ] **Step 2 : Lancer**

```bash
./vendor/bin/pest tests/Feature/MetaTagsTest.php
```

Expected : PASS (le composant `meta` créé en Task 8 produit déjà ces balises).

- [ ] **Step 3 : Commit**

```bash
git add tests/Feature/MetaTagsTest.php
git commit -m "test: meta tags presence on home page"
```

---

## Task 12 : Créer l'interface `LiveProductionSource` et l'implémentation `ProfileBasedSource`

**Files:**
- Create: `app/Services/LiveProduction/LiveProductionSource.php`
- Create: `app/Services/LiveProduction/ProfileBasedSource.php`
- Create: `docs/live-production-data.json`
- Create: `tests/Unit/Services/LiveProduction/ProfileBasedSourceTest.php`

- [ ] **Step 1 : Créer le profil-type 288 points (5 min × 24h)**

Créer `docs/live-production-data.json`. Forme : tableau de 288 nombres représentant la puissance produite (en kW) à chaque pas de 5 min, sur une journée ensoleillée d'avril pour une installation 6 kWc. Profil bell-curve réaliste : 0 la nuit, montée progressive à partir de ~6h, pic ~5,2 kW à ~13h, descente jusqu'à 0 vers 21h.

```json
{
  "label": "6 kWc · 4 avril · ciel dégagé",
  "step_minutes": 5,
  "unit": "kW",
  "points": [
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0.05, 0.10, 0.18, 0.28, 0.40, 0.55, 0.72, 0.90,
    1.10, 1.32, 1.55, 1.80, 2.05, 2.30, 2.56, 2.81, 3.05, 3.28, 3.49, 3.69,
    3.88, 4.05, 4.20, 4.34, 4.46, 4.57, 4.66, 4.73, 4.79, 4.84, 4.88, 4.91,
    4.93, 4.95, 4.96, 4.97, 4.98, 4.99, 5.00, 5.01, 5.02, 5.03, 5.05, 5.07,
    5.10, 5.13, 5.16, 5.18, 5.19, 5.19, 5.18, 5.17, 5.15, 5.13, 5.11, 5.09,
    5.06, 5.02, 4.97, 4.91, 4.83, 4.74, 4.63, 4.50, 4.36, 4.20, 4.03, 3.85,
    3.66, 3.46, 3.25, 3.04, 2.82, 2.60, 2.38, 2.16, 1.94, 1.73, 1.52, 1.32,
    1.13, 0.95, 0.78, 0.62, 0.48, 0.36, 0.26, 0.18, 0.12, 0.07, 0.04, 0.02,
    0.01, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0,
    0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0
  ]
}
```

⚠️ Compter les points : doit être exactement 288 (24×12). Validation à l'étape 5.

- [ ] **Step 2 : Créer l'interface `app/Services/LiveProduction/LiveProductionSource.php`**

```php
<?php

namespace App\Services\LiveProduction;

interface LiveProductionSource
{
    /**
     * Returns the current production point for the given timestamp.
     * @return array{kw: float, time: \DateTimeInterface, label: string}
     */
    public function current(\DateTimeInterface $at): array;

    /**
     * Returns the last $count points (sparkline).
     * @return array<int, float>
     */
    public function recent(\DateTimeInterface $at, int $count = 40): array;
}
```

- [ ] **Step 3 : Créer `app/Services/LiveProduction/ProfileBasedSource.php`**

```php
<?php

namespace App\Services\LiveProduction;

use Illuminate\Support\Facades\Cache;

class ProfileBasedSource implements LiveProductionSource
{
    public function __construct(private readonly string $profilePath)
    {
    }

    public function current(\DateTimeInterface $at): array
    {
        $profile = $this->loadProfile();
        $index = $this->indexFor($at);

        return [
            'kw' => $profile['points'][$index],
            'time' => $at,
            'label' => $profile['label'],
        ];
    }

    public function recent(\DateTimeInterface $at, int $count = 40): array
    {
        $profile = $this->loadProfile();
        $end = $this->indexFor($at);
        $points = [];

        for ($i = $count - 1; $i >= 0; $i--) {
            $idx = ($end - $i + count($profile['points'])) % count($profile['points']);
            $points[] = $profile['points'][$idx];
        }

        return $points;
    }

    private function indexFor(\DateTimeInterface $at): int
    {
        $minutes = ((int) $at->format('H')) * 60 + (int) $at->format('i');
        return intdiv($minutes, 5);
    }

    private function loadProfile(): array
    {
        return Cache::remember(
            'live_production:profile:' . md5($this->profilePath),
            now()->addHour(),
            fn () => json_decode(file_get_contents($this->profilePath), true, 512, JSON_THROW_ON_ERROR)
        );
    }
}
```

- [ ] **Step 4 : Test failing**

```php
<?php

use App\Services\LiveProduction\ProfileBasedSource;

beforeEach(function () {
    $this->source = new ProfileBasedSource(base_path('docs/live-production-data.json'));
});

it('loads 288 points', function () {
    $points = $this->source->recent(new DateTimeImmutable('2026-04-04 12:00:00'), 288);
    expect($points)->toHaveCount(288);
});

it('returns 0 kW at midnight', function () {
    $current = $this->source->current(new DateTimeImmutable('2026-04-04 00:00:00'));
    expect($current['kw'])->toBe(0.0);
});

it('returns peak production around solar noon', function () {
    $current = $this->source->current(new DateTimeImmutable('2026-04-04 13:00:00'));
    expect($current['kw'])->toBeGreaterThan(5.0);
});

it('label is exposed for display', function () {
    $current = $this->source->current(new DateTimeImmutable('2026-04-04 13:00:00'));
    expect($current['label'])->toContain('6 kWc');
});

it('recent returns last N points ending at current time', function () {
    $points = $this->source->recent(new DateTimeImmutable('2026-04-04 13:00:00'), 40);
    expect($points)->toHaveCount(40);
    // dernier point = production à 13h
    expect(end($points))->toBeGreaterThan(5.0);
});
```

- [ ] **Step 5 : Lancer les tests**

```bash
./vendor/bin/pest tests/Unit/Services/LiveProduction/ProfileBasedSourceTest.php
```

Expected : 5 tests PASS.

Si "loads 288 points" échoue car le JSON n'a pas 288 points : revérifier `docs/live-production-data.json` et compléter pour atteindre exactement 288 entrées.

- [ ] **Step 6 : Vérifier longueur du JSON via PHP**

```bash
php -r 'echo count(json_decode(file_get_contents("docs/live-production-data.json"))->points);'
```

Expected : `288`.

- [ ] **Step 7 : Commit**

```bash
git add app/Services/LiveProduction/ docs/live-production-data.json tests/Unit/Services/LiveProduction/
git commit -m "feat: LiveProductionSource interface + ProfileBasedSource implementation with 288-point profile"
```

---

## Task 13 : Configurer le service container pour binder `LiveProductionSource`

**Files:**
- Modify: `app/Providers/AppServiceProvider.php`

- [ ] **Step 1 : Modifier `register()` dans `AppServiceProvider`**

```php
<?php

namespace App\Providers;

use App\Services\LiveProduction\LiveProductionSource;
use App\Services\LiveProduction\ProfileBasedSource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LiveProductionSource::class, function () {
            return new ProfileBasedSource(base_path('docs/live-production-data.json'));
        });
    }

    public function boot(): void
    {
        //
    }
}
```

- [ ] **Step 2 : Test rapide via tinker**

```bash
php artisan tinker --execute="
\$source = app(\App\Services\LiveProduction\LiveProductionSource::class);
echo \$source->current(new DateTimeImmutable('2026-04-04 13:00:00'))['kw'];
"
```

Expected : nombre > 5 affiché.

- [ ] **Step 3 : Commit**

```bash
git add app/Providers/AppServiceProvider.php
git commit -m "feat: bind LiveProductionSource to ProfileBasedSource in container"
```

---

## Task 14 : Configurer le logging quotidien (rotation 14 jours)

**Files:**
- Modify: `config/logging.php`

- [ ] **Step 1 : S'assurer que le canal `daily` rotate sur 14 jours**

Dans `config/logging.php`, le canal `daily` doit avoir `'days' => env('LOG_DAILY_DAYS', 14)` :

```php
'daily' => [
    'driver' => 'daily',
    'path' => storage_path('logs/laravel.log'),
    'level' => env('LOG_LEVEL', 'debug'),
    'days' => env('LOG_DAILY_DAYS', 14),
    'replace_placeholders' => true,
],
```

- [ ] **Step 2 : Vérifier que `.env` utilise bien le canal `daily`**

Vérifier que `.env.example` contient `LOG_CHANNEL=daily` (déjà ajouté en Task 3).

- [ ] **Step 3 : Test**

```bash
php artisan tinker --execute="logger()->info('Test rotation'); echo 'Logged';"
ls -la storage/logs/
```

Expected : un fichier `laravel-YYYY-MM-DD.log` est présent.

- [ ] **Step 4 : Commit**

```bash
git add config/logging.php
git commit -m "chore: enforce daily log rotation (14 days)"
```

---

## Task 15 : Créer le script de post-deploy Plesk

**Files:**
- Create: `deploy/post-deploy.sh`

- [ ] **Step 1 : Créer `deploy/post-deploy.sh`**

```bash
#!/usr/bin/env bash
# Script lancé par Plesk après chaque pull Git.
# Configurer dans : Plesk > Domain > Git > Repository > Actions > Additional deploy actions

set -euo pipefail

cd "$(dirname "$0")/.."

echo "→ composer install"
composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

echo "→ php artisan migrate"
php artisan migrate --force

echo "→ npm ci && npm run build"
npm ci --silent
npm run build

echo "→ php artisan optimize"
php artisan optimize

echo "→ php artisan storage:link (idempotent)"
php artisan storage:link || true

echo "→ Permissions storage & bootstrap/cache"
chmod -R ug+rwX storage bootstrap/cache

echo "✓ Deploy done."
```

- [ ] **Step 2 : Le rendre exécutable**

```bash
chmod +x deploy/post-deploy.sh
```

- [ ] **Step 3 : Commit**

```bash
git add deploy/post-deploy.sh
git commit -m "chore: add Plesk post-deploy script"
```

---

## Task 16 : Documenter la procédure Plesk (USER ACTION)

**Files:**
- Create: `docs/plesk-setup.md`

- [ ] **Step 1 : Créer `docs/plesk-setup.md`**

Voici la procédure complète pour Fabio/Yannick (ou l'admin Plesk) à suivre **une seule fois** par environnement (preprod puis prod) :

```markdown
# Setup Plesk pour A2C Énergies

## Pré-requis
- VPS OVH avec Plesk Obsidian à jour
- Accès admin Plesk
- Domaines pointant vers le VPS :
  - `preprod.a2cenergies.fr` → IP du VPS (configurer un enregistrement A chez le registraire DNS)
  - `a2cenergies.fr` → IP du VPS (à basculer **après** validation de la preprod)

## Étape 1 — Activer PHP 8.3 et les extensions requises

Plesk > Tools & Settings > Updates > assurer PHP 8.3 installé.
Extensions PHP nécessaires : `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `intl`, `json`, `mbstring`, `mysqli`, `openssl`, `pcre`, `pdo_mysql`, `pdo_sqlite`, `tokenizer`, `xml`, `zip`, `gd` (pour Media Library en Plan 6).

## Étape 2 — Créer le domaine `preprod.a2cenergies.fr`

1. Plesk > Domains > Add Domain
2. Domain name : `preprod.a2cenergies.fr`
3. Hosting type : *Website hosting*
4. Document root : `/httpdocs/public` (Laravel sert depuis `public/`)
5. PHP version : `8.3`, mode : `FPM application served by nginx`
6. SSL : activer Let's Encrypt après création du domaine (Plesk > Domain > SSL/TLS Certificates > Install Let's Encrypt)
7. Activer "Permanent SEO-safe 301 redirect from HTTP to HTTPS"

## Étape 3 — Créer la base MySQL

Plesk > Domain > Databases > Add Database :
- Database name : `a2c_preprod`
- Username : `a2c_preprod`
- Password : généré (à stocker dans 1Password / coffre-fort équipe)
- Type : MySQL

Conserver host (`localhost`), port (3306), nom de base, user, password — à reporter dans `.env` à l'étape 5.

## Étape 4 — Connecter le repo GitHub via Plesk Git

1. Plesk > Domain > Git > Add Repository
2. Type : *Pull from remote repository*
3. Repository URL : `git@github.com:ArchSeraphin/a2c-2026.git`
4. Branche : `develop`
5. Cible : `httpdocs/`
6. Mode : *Manual deployment* (pour la première fois) — on bascule sur *Automatic* après validation
7. Plesk affiche une clé SSH publique → l'ajouter aux Deploy Keys du repo GitHub (read-only suffit)

## Étape 5 — Configurer le `.env` de preprod

Connecter en SSH :
```bash
ssh root@<VPS_IP>
cd /var/www/vhosts/preprod.a2cenergies.fr/httpdocs
cp .env.example .env
nano .env
```

Modifier au minimum :
```
APP_ENV=staging
APP_DEBUG=false
APP_URL=https://preprod.a2cenergies.fr
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=a2c_preprod
DB_USERNAME=a2c_preprod
DB_PASSWORD=<le mdp généré>
LOG_LEVEL=info
```

Puis :
```bash
php8.3 artisan key:generate
chmod -R ug+rwX storage bootstrap/cache
```

## Étape 6 — Premier déploiement

Plesk > Domain > Git > Pull Updates → ça lance le pull + le post-deploy hook.

Vérifier que `deploy/post-deploy.sh` s'exécute :
1. Plesk > Domain > Git > Repository > Settings > "Additional deploy actions" :
   ```
   bash deploy/post-deploy.sh
   ```

Si `npm` n'est pas dans le PATH par défaut Plesk, dans le hook on peut spécifier le chemin absolu :
```
export PATH=/usr/local/bin:/usr/bin:$PATH
```

## Étape 7 — Bloquer l'indexation du staging

Sur preprod uniquement, ajouter à `public/robots.txt` (ou via overrides nginx) :
```
User-agent: *
Disallow: /
```

Et dans le `.env` :
```
APP_NOINDEX=true
```

Le site Laravel devra émettre `<meta name="robots" content="noindex">` quand `APP_NOINDEX=true` (logique implémentée en Plan 4).

## Étape 8 — Vérification

```bash
curl -sI https://preprod.a2cenergies.fr/healthz | head -5
curl -s  https://preprod.a2cenergies.fr/healthz
```

Attendu :
```
HTTP/2 200
content-type: application/json

{"status":"ok","app":"A2C Énergies"}
```

## Étape 9 — (Plus tard) production `a2cenergies.fr`

Reproduire les étapes 2 à 6 avec :
- Domain : `a2cenergies.fr`
- Branche Git : `main`
- Database : `a2c_prod`
- `.env` :
  ```
  APP_ENV=production
  APP_DEBUG=false
  APP_URL=https://a2cenergies.fr
  ```

⚠️ La bascule DNS de `a2cenergies.fr` vers le nouveau VPS se fait au Plan 6 (lot 11), **après** validation complète du site.
```

- [ ] **Step 2 : Commit**

```bash
git add docs/plesk-setup.md
git commit -m "docs: complete Plesk setup procedure"
```

---

## Task 17 : Préparer GitHub (USER ACTION) et pousser le repo

**Files :** N/A (action utilisateur + commande locale)

**USER ACTION** (à effectuer par Nicolas/Fabio avant de continuer) :

- [ ] **Step 1 (utilisateur) : Créer le repo GitHub**

Aller sur https://github.com/new :
- Owner : organisation `a2c-energies` (à créer si besoin) OU compte personnel
- Repository name : `website`
- Visibility : **Private**
- Ne pas initialiser avec README, .gitignore ou licence (on a déjà tout)

- [ ] **Step 2 (utilisateur) : Récupérer l'URL SSH du repo**

Format : `git@github.com:ArchSeraphin/a2c-2026.git` (adapter selon le owner)

- [ ] **Step 3 (engineer) : Ajouter le remote**

```bash
git remote add origin git@github.com:ArchSeraphin/a2c-2026.git
git remote -v
```

Expected : 2 lignes `origin … (fetch)` et `origin … (push)`.

- [ ] **Step 4 (engineer) : Créer la branche `develop` à partir de `main`**

```bash
git checkout -b develop
git checkout main
```

- [ ] **Step 5 (engineer) : Push initial des deux branches**

```bash
git push -u origin main
git push -u origin develop
```

Expected : push OK pour les deux branches.

- [ ] **Step 6 (utilisateur) : Configurer les protections de branches**

GitHub > Settings > Branches > Add branch protection rule :
- Branch name pattern : `main`
- Require pull request before merging : ON
- Require approvals : 1 (si plusieurs devs)
- Branch name pattern : `develop` — même règle (optionnel sur un projet solo)

- [ ] **Step 7 : Commit (n/a — pas de fichier modifié)**

Pas de commit pour cette tâche, c'est purement opérationnel.

---

## Task 18 : Premier déploiement preprod via Plesk Git (USER ACTION + vérif)

**Files :** N/A (configuration Plesk + tests)

- [ ] **Step 1 (utilisateur) : Suivre `docs/plesk-setup.md` étapes 2 à 6**

Cf. fichier produit en Task 16.

- [ ] **Step 2 (utilisateur) : Lancer le pull initial dans Plesk**

Plesk > Domain `preprod.a2cenergies.fr` > Git > Pull Updates.

Vérifier la fenêtre de logs Plesk : `composer install`, `php artisan migrate`, `npm ci`, `npm run build` doivent tous passer sans erreur.

- [ ] **Step 3 (utilisateur) : Activer le déploiement automatique**

Plesk > Git > Repository > Settings > Mode : *Automatically*. À partir de là, chaque push sur `develop` déclenche un pull preprod.

- [ ] **Step 4 (engineer) : Tester le health-check distant**

```bash
curl -sI https://preprod.a2cenergies.fr/healthz
curl -s  https://preprod.a2cenergies.fr/healthz
```

Expected :
```
HTTP/2 200
content-type: application/json
…
{"status":"ok","app":"A2C Énergies"}
```

- [ ] **Step 5 (engineer) : Tester la home distante**

```bash
curl -s https://preprod.a2cenergies.fr/ | grep -o '<title>[^<]*</title>'
```

Expected : `<title>A2C Énergies · Installateur photovoltaïque & bornes de recharge en Auvergne-Rhône-Alpes</title>`

- [ ] **Step 6 (engineer) : Tester le rendu visuel dans un navigateur**

Ouvrir `https://preprod.a2cenergies.fr/` :
- La home placeholder s'affiche.
- Le header A2C avec navigation est présent.
- La typo Inter est chargée (vérifier dans DevTools > Network > Fonts → un fichier `inter-600.woff2` est téléchargé et `200`).
- Le CSS Tailwind est appliqué (vert A2C visible sur le bouton "Étude gratuite").
- Le footer est présent avec adresse Maubec.

- [ ] **Step 7 (engineer) : Tester l'auto-deploy**

Sur la machine locale :

```bash
git checkout develop
echo "<!-- preprod test -->" >> resources/views/home.blade.php
git add resources/views/home.blade.php
git commit -m "test: trigger preprod auto-deploy"
git push origin develop
```

Patienter 30-60s, recharger `https://preprod.a2cenergies.fr/` et vérifier que le commentaire HTML est présent dans la source.

```bash
curl -s https://preprod.a2cenergies.fr/ | grep "preprod test"
```

Expected : la ligne `<!-- preprod test -->` apparaît.

- [ ] **Step 8 (engineer) : Cleanup du commit de test**

```bash
git checkout develop
# retirer la ligne test du fichier home.blade.php
git add resources/views/home.blade.php
git commit -m "chore: revert preprod auto-deploy test"
git push origin develop
```

---

## Task 19 : Run final tests + lint + cleanup

**Files :** N/A

- [ ] **Step 1 : Lancer toute la suite Pest**

```bash
./vendor/bin/pest
```

Expected : tous les tests passent (12 tests : 2 par défaut + HealthCheck + HomePage × 2 + MetaTags × 2 + ProfileBasedSource × 5).

- [ ] **Step 2 : Lancer Pint (formatter Laravel)**

```bash
./vendor/bin/pint
```

Expected : formatte sans soulever d'erreur.

- [ ] **Step 3 : Vérifier le build prod en local**

```bash
npm run build
```

Expected : `public/build/manifest.json` à jour, pas d'erreur.

- [ ] **Step 4 : S'il y a des modifs après pint/build, commit final**

```bash
git status
# si modifs :
git add -u
git commit -m "chore: pint + build"
git push origin main develop
```

---

## Task 20 : Mettre à jour le README avec ce qui marche maintenant

**Files :** `README.md`

- [ ] **Step 1 : Réécrire `README.md`**

```markdown
# A2C Énergies — site & backoffice

Refonte du site a2cenergies.fr — Laravel 11 + Filament 3, déployé sur Plesk + VPS OVH.

## État du projet
- ✅ Plan 1 — Fondations & déploiement (en cours / terminé)
- ⏳ Plan 2 — CMS & backoffice Filament
- ⏳ Plan 3 — Site public
- ⏳ Plan 4 — SEO/GEO infrastructure
- ⏳ Plan 5 — Migration legacy
- ⏳ Plan 6 — Finalisation (perf, anti-spam, Matomo, tests, bascule)

## Stack
- PHP 8.3+, Laravel 11
- Tailwind v3, Alpine.js, Vite 5
- Pest 3 (tests)
- MySQL 8 (prod) / SQLite (local)
- Hébergement : Plesk + VPS OVH

## Setup local

```bash
git clone git@github.com:ArchSeraphin/a2c-2026.git
cd website
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
# → http://127.0.0.1:8000
```

Build assets : `npm run build` (prod) ou `npm run dev` (HMR local).

## Tests

```bash
./vendor/bin/pest
```

## Setup serveur (Plesk)

Voir `docs/plesk-setup.md`.

## Branches & déploiement

- `main` → production (`a2cenergies.fr`, à activer en Plan 6)
- `develop` → staging (`preprod.a2cenergies.fr`, auto-deploy via Plesk Git)
- `feature/*` → branches de dev, mergées dans `develop` via PR

## Documentation
- `docs/superpowers/specs/2026-05-01-a2c-energies-website-design.md` — spec de référence
- `docs/superpowers/plans/` — plans d'implémentation par lot
- `docs/plesk-setup.md` — procédure d'install serveur
- `docs/live-production-data.json` — profil-type V1 du widget production
```

- [ ] **Step 2 : Commit final du plan**

```bash
git add README.md
git commit -m "docs: update README with project status and setup"
git push origin main develop
```

---

## Validation finale du Plan 1

- [ ] **Checklist** :
  - [ ] `./vendor/bin/pest` passe (12 tests)
  - [ ] `npm run build` passe
  - [ ] Repo GitHub `ArchSeraphin/a2c-2026` accessible avec branches `main` et `develop`
  - [ ] `https://preprod.a2cenergies.fr/healthz` renvoie `{"status":"ok","app":"A2C Énergies"}`
  - [ ] `https://preprod.a2cenergies.fr/` renvoie la home placeholder avec header, footer, fonts Inter chargées
  - [ ] Auto-deploy fonctionne (push develop → mise à jour preprod en <60s)
  - [ ] SSL Let's Encrypt actif sur preprod
  - [ ] Robots de preprod en `Disallow: /`

À ce stade, on peut enchaîner sur **Plan 2 — CMS & backoffice Filament**.

---

## Spec coverage check (auto-vérification)

Le Plan 1 couvre exclusivement la section "Lot 1 — Setup & fondations" du spec :
- ✅ Repo GitHub (Tasks 1, 17)
- ✅ Laravel skeleton (Task 2)
- ✅ Plesk vhost prod + preprod (Task 16, 18)
- ✅ MySQL configuré (Task 16)
- ✅ Tailwind + design tokens (Tasks 5, 6)
- ✅ Layout Blade public + admin (Task 9)
- ✅ Fonts auto-hébergées (Task 7)
- ✅ Composants de base (Task 8)
- ✅ Health-check (Task 4)
- ✅ Pest configuré (Task 4)
- ✅ Live production source pour V2 (Tasks 12, 13)
- ✅ Logging (Task 14)
- ✅ Script post-deploy Plesk (Task 15)
- ✅ Premier déploiement preprod fonctionnel (Task 18)

Pas encore couvert (mais c'est intentionnel — réservé aux Plans 2+) :
- Filament (Plan 2)
- Modèles métiers Réalisation, Actu, Lead, Page, Review, FAQ, Redirect, User (Plan 2)
- 2FA admin (Plan 2)
- Pages publiques détaillées (Plan 3)
- SEO/GEO (sitemap, llms.txt, JSON-LD) (Plan 4)
- Migration legacy (Plan 5)
- Anti-spam, Matomo, Media Library, tests Pest étendus, bascule prod (Plan 6)
