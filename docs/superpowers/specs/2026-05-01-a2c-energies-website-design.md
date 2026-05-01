# A2C Énergies — Refonte du site & backoffice

**Date** : 2026-05-01
**Auteur** : Nicolas (voilavoila.tv) avec assistant
**Statut** : Spec validée, prête pour planification

---

## 1. Contexte & objectif

A2C Énergies (Maubec, Isère) installe des panneaux photovoltaïques et des bornes de recharge pour particuliers en Auvergne-Rhône-Alpes. Le site actuel (`a2cenergies.fr`) est daté techniquement et visuellement. Un design system "A2C Énergies — Tableau de bord v1.0" est déjà finalisé : palette neutre dominante avec vert profond `#0A4D2E` et jaune solaire `#F5C542`, typographies Inter + JetBrains Mono, ton "preuve avant promesse".

L'objectif est une refonte complète :

- Site public moderne, conforme au design system, parfaitement référencé (SEO classique + GEO pour les moteurs IA en 2026).
- Backoffice simple permettant à Fabio & Yannick de publier des réalisations et des actualités sans intervention dev.
- Migration du contenu existant (images, vidéos, actus, réalisations) sans perte SEO.

## 2. Périmètre fonctionnel V1

### Pages publiques (15 pages au total)

| Page | URL | Source de contenu |
|---|---|---|
| Accueil | `/` | Codée + contenus dynamiques (réalisations récentes, actus, avis, KPIs) |
| Qui sommes-nous | `/qui-sommes-nous` | Page éditable (blocs) |
| Photovoltaïque | `/photovoltaique` | Page semi-éditable (blocs hero, FAQ, CTA) |
| Borne de recharge | `/borne-de-recharge` | Page semi-éditable |
| Liste réalisations | `/nos-realisations` | Dynamique avec filtres (service, ville) |
| Détail réalisation | `/nos-realisations/{slug}` | Dynamique |
| Liste actus | `/actus` | Dynamique avec filtres (catégorie) |
| Détail actu | `/actus/{slug}` | Dynamique |
| FAQ | `/faq` | Dynamique (FaqItems) |
| Aides & primes | `/aides-primes-photovoltaique` | Page éditable |
| Avis clients | `/avis-clients` | Dynamique (Reviews) |
| Contact | `/contact` | Codée + form + mini-simulateur |
| Mentions légales | `/mentions-legales` | Page éditable |
| Politique de confidentialité | `/politique-confidentialite` | Page éditable |
| Cookies | `/cookies` | Page éditable |

URLs techniques : `/sitemap.xml` (index), `/sitemap-pages.xml`, `/sitemap-realisations.xml`, `/sitemap-actus.xml`, `/robots.txt`, `/llms.txt`, `/llms-full.txt`.

### Backoffice (`/admin`, Filament v3)

Resources Filament :

- **RealisationResource** — onglets Contenu / Médias / SEO / Publication. Galerie réordonnable, focal point image, alt obligatoire, score SEO live.
- **ActualiteResource** — éditeur riche TipTap, embed YouTube/Vimeo auto, panneau d'aide rédactionnelle GEO live (première phrase = réponse, H2-question, donnée chiffrée précoce).
- **ReviewResource** — auteur, ville, note, texte, source, date, mise en avant home (max 6 affichés).
- **LeadResource** — read-only sauf `status` et `notes`. Filtres, vue détail avec liens `tel:` et `mailto:`. Bulk actions et export CSV.
- **PageResource** — pour les pages éditables (À propos, FAQ, Aides, légales). Body en blocs Filament : Hero / Texte / KPI / Image / FAQ-bloc / CTA.
- **FaqItemResource** — Q/R, ordre, scope (page parente).
- **RedirectResource** — table des 301 (visible Admin uniquement).
- **UserResource** — réservé Admin.

Dashboard Filament : widgets *Leads à traiter*, *Dernières publications*, *Trafic 7j (Matomo)*, *Santé technique* (sitemap, llms.txt, redirects orphelins).

### Rôles & permissions (Spatie)

| Action | Admin | Editor |
|---|---|---|
| Gérer utilisateurs | ✓ | — |
| Modifier pages éditables (À propos, FAQ, Aides, légales) | ✓ | — |
| Modifier blocs semi-édit. (Photovoltaïque, Borne) | ✓ | — |
| CRUD Réalisations | ✓ | ✓ |
| CRUD Actus | ✓ | ✓ |
| CRUD Avis clients | ✓ | ✓ |
| Voir & traiter Leads | ✓ | ✓ |
| Voir Redirects 301 | ✓ | — |
| Régénérer sitemap / llms.txt | ✓ | — |

Auth + 2FA TOTP obligatoire pour Admin. Rate-limiting `5 tentatives/minute/IP` sur le login.

### Formulaires de conversion

- **Formulaire contact court** sur `/contact` : nom, email, téléphone, type projet (PV/Borne/Les deux), message.
- **Mini-simulateur 3 étapes** en CTA principal (home + pages services) :
  - Étape 1 : Type de logement (maison / appartement / local pro) + surface toit estimée.
  - Étape 2 : Facture mensuelle d'électricité (segmented control 80€ / 150€ / 220€ / 300€+).
  - Étape 3 : Coordonnées (nom, email, téléphone, ville/CP).
- Anti-spam : honeypot Spatie + Cloudflare Turnstile (clé en `.env`).
- Validation côté serveur du téléphone format FR (regex `^(?:(?:\+|00)33|0)\s*[1-9](?:[\s.-]*\d{2}){4}$`).
- Lead écrit en BDD + email envoyé à `contact@a2cenergies.fr` (et tous les comptes admin en copie).

### Widget "Production en direct"

Composant signature visuel reprenant la live-pill du design system. **Source de données V1** : profil-type rejoué synchronisé avec l'heure courante. Une journée ensoleillée d'avril sur installation 6 kWc est stockée en JSON (288 points, pas de 5 min). La courbe affichée correspond à `points[floor((heureCourante en minutes) / 5)]`. Légende explicite : "Profil-type d'une installation 6 kWc, journée ensoleillée de printemps". Composant conçu pour pouvoir basculer en V2 vers un flux Enphase Enlighten réel sans changer l'UI (interface `LiveProductionSource`).

## 3. Architecture technique

### Stack

- **Laravel 11** (PHP 8.3+)
- **MySQL 8** (gérée par Plesk)
- **Filament v3** (backoffice)
- **Spatie Laravel-Permission** (rôles)
- **Spatie Laravel-MediaLibrary** (médias + conversions)
- **Spatie Laravel-Sitemap** (sitemap dynamique segmenté)
- **Spatie Laravel-Honeypot**
- **Cloudflare Turnstile** (clé site + secret en `.env`)
- **Laravel Pulse** (monitoring inclus)
- **Mail SMTP** via Plesk → `contact@a2cenergies.fr`

### Frontend

- **Blade** + composants réutilisables alignés sur le design system
- **Tailwind CSS** avec tokens CSS variables du design system reproduits :
  - Couleurs : `--bg #FAFAF7`, `--panel #FFFFFF`, `--ink #0E1410`, `--ink2 #3A423D`, `--muted #7A8079`, `--hair #E6E6DF`, `--green #0A4D2E`, `--green-light #DFF5E6`, `--yellow #F5C542`, `--yellow-soft #FEF7D8`, `--accent #16A34A`.
  - Spacing base 4px (1/2/3/4/6/8/10/16…).
  - Radius 6/8/10/12/16/full.
  - Élévations e0/e1/e2/e3 telles que définies dans le design system.
- **Alpine.js** pour les interactions (mini-simulateur, accordéons, mobile menu, segmented).
- **Vite** pour le build.
- Pas de SPA framework. Bundle JS cible < 50 ko gzip.

### Outils transverses

- **Matomo auto-hébergé** sur `analytics.a2cenergies.fr` (sous-domaine Plesk dédié), config "no-cookie + anonymize IP" (CNIL OK, pas de bandeau cookies obligatoire).
- Cache Laravel : driver `file` en V1 (Redis envisagé en V2 si besoin).
- Sauvegardes Plesk planifiées : BDD + storage quotidiens, rétention 14 jours.

### Dépôt & déploiement

- Repo GitHub privé `a2c-energies/website` (à créer).
- Branches : `main` = prod, `develop` = preprod, `feature/*` pour le dev.
- **Plesk Git extension** auto-deploy par environnement avec script post-deploy :
  ```
  composer install --no-dev --optimize-autoloader
  php artisan migrate --force
  php artisan optimize
  php artisan filament:upgrade
  npm ci && npm run build
  ```
- Env prod : `a2cenergies.fr`. Env staging : `preprod.a2cenergies.fr` (`noindex` + `Disallow: /` dans son robots.txt).
- `.env` géré dans Plesk (interface chiffrée), jamais en repo.

## 4. Modèle de données

### Tables principales

```
users           id, name, email, password, role (admin|editor), two_factor_secret,
                two_factor_recovery_codes, email_verified_at, timestamps

realisations    id, slug (unique), title, excerpt, body (longtext, rich HTML),
                service_type (enum pv|borne|both), power_kwc (decimal nullable),
                city, postal_code, completed_at (date),
                status (enum draft|published), published_at,
                meta_title, meta_description, og_image_path, timestamps

actualites      id, slug (unique), title, excerpt, body (longtext, rich HTML),
                category (enum realisation_featured|company|guide|aides),
                cover_image_path, status, published_at,
                meta_title, meta_description, og_image_path, timestamps

reviews         id, author_name, author_city, rating (tinyint 1-5), text, source (enum google|other),
                source_date (date), is_featured (bool), display_order (int), timestamps

leads           id, name, email, phone, project_type (enum pv|borne|both),
                city, postal_code, monthly_bill (enum 80|150|220|300_plus, nullable),
                housing_type (enum house|flat|pro, nullable),
                roof_surface (int nullable),
                message, source (enum form|simulator),
                status (enum new|contacted|qualified|converted|lost),
                notes (longtext nullable),
                ip, user_agent, timestamps

pages           id, slug (unique), title, body (json blocks),
                meta_title, meta_description, og_image_path, timestamps

faq_items       id, page_id (fk pages, nullable for global FAQ),
                question, answer (rich), display_order, timestamps

redirects       id, from_path (unique), to_path, status_code (enum 301|302|410),
                hits (counter), last_hit_at, timestamps

legacy_pages    id, source_url (unique), source_title, source_html (longtext),
                source_published_at (datetime nullable), detected_type (enum realisation|actu|page|other),
                action (enum import_realisation|import_actu|import_page|redirect_only|ignore),
                target_id (nullable), target_type (nullable, polymorphic),
                imported_at (nullable), notes, timestamps

media           via spatie/medialibrary (avec conversions: thumb 256×, card 640×, hero 1600×,
                tous formats AVIF + WebP + JPEG fallback)
```

### Préservation des URLs racines

URLs root préservées depuis l'ancien site (scénario C validé) : `/qui-sommes-nous`, `/nos-realisations`, `/actus`, `/contact`. Les anciens slugs internes (réalisations / actus de l'ancien site) sont récupérés via le crawler de migration puis stockés dans la table `redirects` avec leur nouvelle URL canonique.

## 5. SEO, GEO et performance

### SEO technique

- Rendu serveur Blade, HTML indexable instantanément, pas de JS bloquant.
- `<title>` et `<meta description>` : valeur backoffice si remplie, sinon fallback intelligent (titre + suffixe marque).
- `<link rel="canonical">` sur toutes les pages.
- `<meta property="og:*">` + `twitter:card` sur toutes les pages, image OG par défaut + override par contenu.
- URLs en kebab-case, sans paramètres, sans `.php`, sans suffixe inutile, sans trailing slash (redirect 301 si trailing slash entrant).
- Pagination avec `?page=N` et `<link rel="prev/next">`.
- Breadcrumbs visibles + JSON-LD `BreadcrumbList`.
- Sitemap XML segmenté (index + 3 sitemaps), régénéré sur chaque publication via observer Eloquent.
- `robots.txt` : autorise tout sauf `/admin` et `/storage/livewire-tmp`. Référence le sitemap. Autorise explicitement `GPTBot`, `ClaudeBot`, `PerplexityBot`, `Google-Extended`, `Bytespider`, `cohere-ai`, `Applebot-Extended`.
- 404 propre et stylé. 410 pour anciennes URLs sans équivalent.
- IndexNow ping (Bing/Yandex) à chaque publication.

### GEO (Generative Engine Optimization)

- `llms.txt` à la racine : nom marque, description courte, ancrage géographique, services, certifications, URLs canoniques principales (Home, Photovoltaïque, Borne, Réalisations, Actus, FAQ, Aides, Contact). Régénéré sur publication.
- `llms-full.txt` : extension de `llms.txt` avec résumé (~200 mots) de chaque réalisation et actu publiée + URL canonique.
- JSON-LD systématique selon le type de page :
  - `LocalBusiness` (sous-types `Electrician` + `HomeAndConstructionBusiness`) sur toutes les pages, avec `address`, `geo`, `openingHoursSpecification`, `aggregateRating`, `priceRange`, `areaServed` listant les villes desservies.
  - `Service` × 2 (PV, Borne) sur les pages services, avec `provider` → entité LocalBusiness.
  - `FAQPage` sur la page FAQ et bloc FAQ par page service.
  - `Article` sur chaque actu, `Person` auteur si renseigné.
  - `CreativeWork` (proxy de `Project`) sur chaque réalisation, avec `locationCreated`, `dateCreated`, image principale, propriétés custom power_kwc.
  - `Review` + `AggregateRating` sur la page avis et la home.
  - `BreadcrumbList` sur toutes les pages internes.
- Contraintes rédactionnelles dans Filament :
  - Première phrase d'un body = réponse synthétique à la question implicite.
  - Pour catégories *Conseil & guide* / *Aides* : H2 sous forme de question.
  - Au moins une donnée chiffrée dans les 2 premiers paragraphes.
  - Mini-checker live à droite du body qui valide ces critères.
- Brand mentions consistantes : balise `<address>` en footer avec NAP (Name-Address-Phone) identiques à `LocalBusiness` JSON-LD et à `llms.txt`.

### Performance (cible)

- LCP < 1.8s, INP < 100ms, CLS < 0.05 sur 4G mobile.
- Images via Spatie Media Library : 3 conversions par image (AVIF + WebP + JPEG fallback), 4 tailles responsives via `<picture srcset>`. Lazy loading natif sauf hero.
- Fonts Inter + JetBrains Mono auto-hébergées (sous-set `latin-ext`), `font-display: swap`, préchargement du weight 600 pour le titre display.
- CSS critique inline (~6 ko) + reste async via Vite chunks.
- JS minimal : Alpine.js (~15 ko gzip) + 1 chunk par page si besoin (mini-simulateur).
- Cache HTTP : `public, max-age=31536000, immutable` sur assets versionnés Vite ; `max-age=300, s-maxage=600, stale-while-revalidate=86400` sur pages publiques.
- HTTP/2 + Brotli activés (config Plesk standard).
- Pas de CDN externe en V1 (VPS OVH suffit pour la zone Auvergne-Rhône-Alpes ciblée).

### Accessibilité (WCAG 2.2 AA)

- Contrastes vérifiés (vert A2C `#0A4D2E` sur blanc = AAA, jaune sur ink = AAA).
- Focus visible sur tous les éléments interactifs (anneau `var(--green-light)` 3px).
- Navigation clavier complète (skip-to-content, tabindex propre).
- Alt obligatoire sur les images dans Filament (validation form).
- `aria-label` sur boutons icônes.
- Préférence `prefers-reduced-motion` respectée (sparkline live arrêtée).

### Cookies & analytics

- Matomo auto-hébergé configuré "no-cookie + anonymize IP" → pas de bandeau de consentement obligatoire (CNIL OK).
- Aucun cookie tiers en V1 (pas de Google Ads, pas de Meta pixel).
- Bandeau d'information minimal (1 ligne, dismissible) renvoyant vers `/cookies` en cas d'évolution future.

## 6. Migration depuis l'ancien site

### Étape 1 — Crawl & inventaire

Commande artisan `php artisan migration:crawl-old-site` :

- Crawle `a2cenergies.fr` en suivant le sitemap actuel + liens internes.
- Stocke chaque URL dans `legacy_pages` (URL d'origine, titre, HTML brut, date détectée, type présumé, médias référencés).
- Télécharge tous les médias (images, vidéos auto-hébergées) dans `storage/app/legacy-media/{hash}.{ext}`.
- Génère un rapport CSV `migration-inventory.csv` listant chaque URL legacy avec proposition de mapping.

### Étape 2 — Mapping & import semi-automatique

Interface Filament `/admin/migration` (visible Admin uniquement) :

- Tableau de toutes les pages legacy avec preview, type détecté, action proposée.
- Actions disponibles : `import_realisation` / `import_actu` / `import_page` / `redirect_only` / `ignore`.
- Pour `redirect_only`, l'utilisateur saisit l'URL cible existante (autocomplete sur les ressources existantes).
- À la validation par ligne, l'import crée la ressource cible + remplit la table `redirects` automatiquement.
- HTML legacy nettoyé (suppression styles inline et classes legacy) avant injection dans le rich text.
- Médias rattachés à la ressource cible via Spatie Media Library (conversions AVIF/WebP automatiques).

### Étape 3 — Validation pré-bascule

- Crawler interne final qui valide : zéro 404, zéro chaîne de redirects > 1 hop, zéro lien cassé, JSON-LD valide sur 100% des pages.
- Lighthouse sur 10 pages-clés (Home, 2 services, 3 réalisations, 2 actus, FAQ, Aides, Contact) : perf/SEO/a11y > 95.
- Soumission `sitemap.xml` à la GSC du nouveau site (propriété distincte).

### Bascule production

1. TTL DNS abaissé 24h avant bascule.
2. Build complet validé sur preprod.
3. Bascule DNS `a2cenergies.fr` vers le nouveau Plesk vhost.
4. Vérifications post-bascule à 15 min :
   - `robots.txt` autorise tout sauf `/admin` (preprod restait bloqué).
   - 200 sur toutes les URLs racine, 301 sur tous les anciens slugs, redirects sans chaîne.
   - SSL Let's Encrypt OK (issued via Plesk).
   - `sitemap.xml` accessible et soumis à GSC + Bing Webmaster.
5. Monitoring J+1, J+7, J+30 : couverture GSC, erreurs 4xx/5xx Plesk, Core Web Vitals.

## 7. Tests & qualité

Suite Pest couvrant les routes critiques :

- Authentification admin + activation 2FA.
- CRUD Realisation et Actualite avec changement de statut, vérification de génération de slug, conversions Media Library.
- Sitemap, robots.txt, llms.txt, llms-full.txt rendus correctement (snapshot tests).
- Redirects 301 fonctionnent (fixture de redirects → assertion 301 + Location header).
- JSON-LD valide sur Home, Service, Realisation, Actu, FAQ, AvisClients (snapshot test du JSON émis).
- Form contact : envoi mail effectif (Mail::fake), lead créé en BDD, Turnstile vérifié (mock), honeypot bloqué.
- Mini-simulateur 3 étapes : flux complet, validation par étape, lead final correct.
- 404 propre, 410 pour anciennes URLs sans cible.
- Permissions : Editor ne peut pas supprimer un user, Editor ne peut pas modifier les pages éditables.

Audits manuels avant chaque release :
- Lighthouse sur 10 pages-clés (cible >95).
- axe-core a11y scan.
- Validation HTML W3C sur 5 pages.

## 8. Roadmap V1

| # | Lot | Durée estimée |
|---|---|---|
| 1 | Setup & fondations (repo, Laravel skeleton, Plesk vhosts, design tokens Tailwind, fonts) | 2 j |
| 2 | Modèle de données + Resources Filament + roles + 2FA + Dashboard widgets | 3 j |
| 3 | Pages publiques structurelles (Home, services, FAQ, Aides, avis, légales) + composants Blade | 4 j |
| 4 | Pages dynamiques (listes & détails Réalisations / Actus) | 2 j |
| 5 | SEO/GEO (sitemap, llms.txt, JSON-LD, robots, IndexNow, score live Filament) | 2 j |
| 6 | Migration contenu legacy (crawler + écran Filament + import + redirects) | 3 j |
| 7 | Performance & a11y (Media Library conversions, CSS critique, audit Lighthouse) | 2 j |
| 8 | Anti-spam, leads, mailing, formulaire contact, mini-simulateur | 1 j |
| 9 | Matomo (install, tag, widget dashboard) | 0,5 j |
| 10 | Tests Pest sur routes critiques | 1 j |
| 11 | Bascule production (validation preprod, soumission GSC, DNS, vérifs post-bascule) | 1 j |
| **Total** | | **~21,5 j-dev** |

## 9. Risques & mitigations

| Risque | Mitigation |
|---|---|
| Crawl ancien site incomplet (URLs cachées) | Croisement avec sitemaps existants + GSC s'il est partagé par le client |
| Rédaction pages services en retard (input métier) | Templates rédactionnels et briefs livrés en semaine 1, rédaction en parallèle du dev |
| Photos legacy basse qualité | Import quand même, remplacement progressif via backoffice |
| Perte de positions SEO post-bascule | Monitoring quotidien GSC pendant 30 jours, possibilité de rollback DNS pendant 7 jours |
| Disponibilité APIs externes (Turnstile, Matomo) | Turnstile : fallback honeypot seul. Matomo : auto-hébergé donc pas de dépendance externe. |

## 10. Hors scope V1 (V2/V3)

- Pages locales SEO par ville (10-15 pages) — à activer quand A2C aura la bande passante éditoriale.
- Flux Enphase Enlighten temps réel (option A de la conception, V2).
- CRM externe (Hubspot/Pipedrive) si volume de leads l'exige.
- CI/CD GitHub Actions + zero-downtime deploy.
- Espace client (suivi de production de l'installation).
- Programme de parrainage / simulation économique poussée.

## 11. Contraintes & décisions explicites

- Hébergement : Plesk + VPS OVH avec dernières mises à jour.
- Stack imposée : Laravel + Filament (validée).
- Préservation SEO : scénario C (URLs racines préservées + slugs internes propres avec table de redirects 301).
- Pages par ville : pas en V1.
- Authentification : multi-utilisateurs avec rôles Admin/Editor + 2FA TOTP Admin.
- Édition élargie : Réalisations + Actus + Avis + pages soft (À propos, FAQ, Aides, légales) + blocs semi-éditables Photovoltaïque/Borne. Pas Home (codée).
- Contact : formulaire court partout + mini-simulateur 3 étapes en CTA principal.
- Anti-spam : Cloudflare Turnstile + honeypot.
- Pas de CRM externe en V1.
- Live Production : profil-type rejoué synchronisé avec l'heure (interface conçue pour basculer en V2 vers Enphase réel).
- Analytics : Matomo auto-hébergé, no-cookie, pas de bandeau cookies obligatoire.
- Pas de Google Ads / Meta pixel en V1.
- GEO complet : llms.txt, JSON-LD poussé, contenu passage-citable, robots permissif IA, brand mentions, format AI Overviews.
- Déploiement : Plesk Git auto-deploy depuis GitHub privé. Staging sur `preprod.a2cenergies.fr`.
- Langue : français uniquement.
