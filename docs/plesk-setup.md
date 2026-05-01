# Setup Plesk pour A2C Énergies

## Pré-requis
- VPS OVH avec Plesk Obsidian à jour
- Accès admin Plesk
- Domaines pointant vers le VPS :
  - `preprod.a2cenergies.fr` → IP du VPS (configurer un enregistrement A chez le registraire DNS)
  - `a2cenergies.fr` → IP du VPS (à basculer **après** validation de la preprod)

## Étape 1 — Activer PHP 8.3+ et les extensions requises

Plesk > Tools & Settings > Updates > assurer PHP 8.3 (ou 8.4) installé.
Extensions PHP nécessaires : `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `intl`, `json`, `mbstring`, `mysqli`, `openssl`, `pcre`, `pdo_mysql`, `pdo_sqlite`, `tokenizer`, `xml`, `zip`, `gd` (pour Media Library en Plan 6).

## Étape 2 — Créer le domaine `preprod.a2cenergies.fr`

1. Plesk > Domains > Add Domain
2. Domain name : `preprod.a2cenergies.fr`
3. Hosting type : *Website hosting*
4. Document root : `/httpdocs/public` (Laravel sert depuis `public/`)
5. PHP version : `8.3` ou `8.4`, mode : `FPM application served by nginx`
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
3. Repository URL : `git@github.com:a2c-energies/website.git` (ou l'URL exacte du repo créé en Task 17)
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
