# Local Deployment Guide

## About the Application

This application is a **flexible eshop** built on top of [Lunar](https://lunarphp.io) for Laravel 12. It was developed as a **bachelor's thesis project** and is intended for production use by a real client.

The storefront is rendered with Livewire 3 and the administration runs on Filament 3. The codebase is based on the official `lunarphp/livewire-starter-kit` and extended with custom features tailored to the client's needs.

**Core stack:**
- **Laravel 12** + **PHP 8.2+** — application framework
- **Lunar** — products, collections, carts, orders, taxation, shipping, customers
- **Livewire 3** — reactive storefront (product page, checkout, cart, customer area)
- **Filament 3** — admin panel at `/lunar` for managing the catalog, orders, pages, banners, blog
- **Filament Fabricator** — page builder driving CMS pages from reusable blocks (Hero, FAQ, Collection Tiles, Product Carousel, Map, References, Video, Content Section, Footer)
- **Meilisearch** (via Laravel Scout) — full-text search across products, collections, customers, orders, brands
- **Stripe** (`lunarphp/stripe`) — card payments via Payment Intents + webhook-driven status updates
- **Tailwind CSS 3 + Alpine.js** — frontend styling and interactivity
- **Mailpit** — local SMTP catcher for outgoing transactional emails during development
- **MySQL 8 + Redis** — primary data store and cache/session/queue backend

---

## 1. System Requirements

| Tool | Version | Notes |
|---|---|---|
| PHP | **8.2+** (8.5 recommended) | Extensions: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `intl`, `mbstring`, `mysql`, `openssl`, `pdo`, `tokenizer`, `xml`, `zip` |
| Composer | 2.x | |
| Node.js | 18+ | LTS recommended |
| npm | 9+ | |
| MySQL | 8.0+ (or MariaDB 10.6+) | |
| Redis | 6+ | optional in `sync` mode |
| Meilisearch | 1.6+ | required for catalog search |
| Mailpit | latest | local SMTP catcher |
| Stripe CLI | latest | only for testing webhooks locally |

## 2. Prepare the Project

The source code is delivered as an archive attached to the thesis in the university information system. Extract it to a working directory of your choice, then from inside that directory run the steps below **in this order**.

The order matters: `tailwind.config.js` loads a preset from `vendor/filament/...`, so PHP dependencies must be installed **before** the frontend build. The frontend build must in turn finish **before** any Artisan command that boots Filament (e.g. `lunar:install` in §4) — those commands render views that read `public/build/manifest.json`.

```bash
cp .env.example .env

# 1. PHP dependencies (populates vendor/, required by tailwind.config.js)
composer install

# 2. Frontend assets (creates public/build/manifest.json)
npm i
npm run build       # one-off production build
# — or, for active development with hot module reload (separate terminal):
# npm run dev

# 3. Application key
php artisan key:generate
```

If you ever see `Vite manifest not found at: .../public/build/manifest.json`, you skipped the `npm run build` step.

## 3. Environment Configuration (`.env`)

### 3.1 Application

```ini
APP_NAME="Your Shop"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
```

### 3.2 Database

Create an empty MySQL database, then:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shop
DB_USERNAME=root
DB_PASSWORD=
```

### 3.3 Cache, Queue, Session

Simplest local combo:

```ini
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
```

If you switch to Redis:

```ini
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
REDIS_PASSWORD=null
```

With `QUEUE_CONNECTION=redis`, run a worker:

```bash
php artisan queue:work
```

### 3.4 Mail (Mailpit)

The app sends transactional emails (order confirmation, payment success, shipping notification, customer invitations). Mailpit catches them locally so nothing leaks to real recipients during development.

**Install:**
- macOS: `brew install mailpit`
- Linux: `sudo bash -c "$(curl -L https://raw.githubusercontent.com/axllent/mailpit/develop/install.sh)"`
- Other: <https://mailpit.axllent.org/>

**Run:** `mailpit` (SMTP on `1025`, web UI at <http://127.0.0.1:8025>)

```ini
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 3.5 Search (Meilisearch)

**Install:**
- macOS: `brew install meilisearch`
- Linux/Windows: <https://www.meilisearch.com/docs/learn/getting_started/installation>
- Docker: `docker run -p 7700:7700 -v $(pwd)/meili_data:/meili_data getmeili/meilisearch:latest`

**Run:**

```bash
meilisearch --master-key=masterKey --env=development
```

```ini
SCOUT_DRIVER=meilisearch
SCOUT_PREFIX=shop_
SCOUT_QUEUE=false

MEILISEARCH_HOST=http://127.0.0.1:7700
MEILISEARCH_KEY=masterKey
```

Indexing is performed in §5, **after** `lunar:install` and seeding.

### 3.6 Stripe

Payments use `lunarphp/stripe`. Create a free account in **test mode** for development.

1. Register at <https://dashboard.stripe.com/register>.
2. Switch dashboard to **Test mode** (top-right toggle).
3. Open <https://dashboard.stripe.com/test/apikeys> and copy:
   - **Publishable key** → `STRIPE_KEY` (`pk_test_…`)
   - **Secret key** → `STRIPE_SECRET` (`sk_test_…`)

```ini
STRIPE_KEY=pk_test_xxx
STRIPE_SECRET=sk_test_xxx
LUNAR_STRIPE_WEBHOOK_SECRET=
```

**Test cards:**
- `4242 4242 4242 4242` — succeeds
- `4000 0025 0000 3155` — requires 3DS
- `4000 0000 0000 9995` — declined

Any future expiry, any 3-digit CVC.

#### Webhooks (optional)

Stripe webhooks notify the app when a Payment Intent succeeds or fails. For local testing, use the Stripe CLI:

```bash
# Install Stripe CLI: https://docs.stripe.com/stripe-cli
stripe login
stripe listen --forward-to http://127.0.0.1:8000/stripe/webhook
```

Copy the `whsec_…` printed on startup into `LUNAR_STRIPE_WEBHOOK_SECRET`.

### 3.7 Filesystem

```ini
FILESYSTEM_DISK=public
MEDIA_DISK=public
FILAMENT_FILESYSTEM_DISK=public
```

Then once:

```bash
php artisan storage:link
```

## 4. Database & Lunar Setup

Run the Lunar installer first. `lunar:install` publishes Lunar's config, runs **all** Laravel + Lunar migrations, registers the admin panel, and creates the first super-admin user interactively — there is no need to call `php artisan migrate` separately.

```bash
php artisan lunar:install
```

You'll be prompted for the admin name, email, and password — these are your initial Filament admin credentials.

Then seed the base data:

> **Meilisearch must already be running** when you invoke `db:seed`. Lunar models are Scout-searchable, so seeded records are immediately pushed to the configured Meilisearch index — without a reachable instance the seed crashes with a connection error. Start it in a separate terminal first:
>
> ```bash
> meilisearch --master-key=masterKey --env=development
> ```

```bash
php artisan db:seed
```

This populates default currency, languages, tax classes/zones, shipping rates, and any demo catalog content shipped with the project.

## 5. Indexing into Meilisearch

After seeding, push everything Lunar tracks into Meilisearch.

### 5.1 Configure Meilisearch indexes

This step tells Meilisearch which attributes are filterable and sortable for each searchable Lunar model. The command reads filterable and sortable fields from each model's indexer and applies them to the matching Meilisearch index:

```bash
php artisan lunar:search
```

Re-run this any time you change the indexer of a Lunar model (e.g. add a new filterable or sortable attribute).

### 5.2 Import the searchable models

Run one `scout:import` per model. Order doesn't matter; each command bulk-pushes everything from the database in chunks of 500:

```bash
php artisan scout:import "Lunar\Models\Brand"
php artisan scout:import "Lunar\Models\Collection"
php artisan scout:import "Lunar\Models\Customer"
php artisan scout:import "Lunar\Models\Order"
php artisan scout:import "Lunar\Models\Product"
php artisan scout:import "Lunar\Models\ProductOption"
```

Or run them all in a single loop:

```bash
for MODEL in \
    "Lunar\\Models\\Brand" \
    "Lunar\\Models\\Collection" \
    "Lunar\\Models\\Customer" \
    "Lunar\\Models\\Order" \
    "Lunar\\Models\\Product" \
    "Lunar\\Models\\ProductOption"
do
    php artisan scout:import "$MODEL"
done
```

### 5.3 When to re-index

| Trigger | Action |
|---|---|
| Database reseeded | re-run §5.2 |
| Bulk catalog import / mass update | re-run §5.2 for the affected model |
| `toSearchableArray()` changed on a model | re-run §5.2 for that model |
| Lunar model indexer changed (filterable/sortable fields) | re-run §5.1 (and §5.2 if attributes were added) |
| Stale or corrupt index | `php artisan scout:flush "Lunar\\Models\\Product"` then re-import |

> `SCOUT_QUEUE=false` makes imports run synchronously in your terminal. If you flip it to `true`, make sure a queue worker is running (`php artisan queue:work`) — otherwise the imports will sit in the queue forever.

## 6. Run the App

```bash
php artisan serve
# http://127.0.0.1:8000
```

Run in separate terminals:

| Service | Command | Port |
|---|---|---|
| Laravel | `php artisan serve` | 8000 |
| Vite | `npm run dev` | 5173 |
| Meilisearch | `meilisearch --master-key=masterKey` | 7700 |
| Mailpit | `mailpit` | 1025 / 8025 |
| Queue worker (if Redis) | `php artisan queue:work` | — |
| Stripe CLI (optional) | `stripe listen --forward-to …` | — |

## 7. Verify the Setup

- Storefront: <http://127.0.0.1:8000>
- Admin: <http://127.0.0.1:8000/lunar> (login with the user created by `lunar:install`)
- Mailpit UI: <http://127.0.0.1:8025> — place a test order and check the confirmation mail
- Search: type into the storefront search bar — Meilisearch should return live results

## 8. Tests

```bash
php artisan test --compact
```

`tests/Unit/` are pure unit tests (rules, traits) and don't hit the database. `tests/Feature/` use `RefreshDatabase` against your configured connection.

## 9. CMS Configuration

CMS pages, blog posts, navigation menus, the homepage banner, footer columns and the global site settings (legal pages, company identity printed on invoices, etc.) are managed entirely from the Lunar admin panel — no code changes required.

1. Sign in at <http://127.0.0.1:8000/lunar> with the credentials created by `lunar:install`.
2. In the left navigation, expand the **CMS** group. There you will find:
   - **Pages** — the page builder (Filament Fabricator) for landing pages, About, Contact, etc.
   - **Blog Posts**, **Categories**, **Authors** — content editorial workflow.
   - **Banners** — the homepage campaign banner with date scheduling.
   - **Site Settings** — global toggles, footer menus, social links, supplier identity for invoices, references to the legal pages (terms, privacy, GDPR).
