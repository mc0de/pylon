# Pylon

Pylon is a Laravel 13 reference application that demonstrates how to build and
operate a **production-grade outbound webhook system**. It pairs a small demo
API with a full webhook lifecycle — signed payloads, rotating secrets, queued
delivery with exponential backoff, and a delivery-history dashboard — all backed
by Laravel Horizon and documented with Scramble.

It's essentially a working blueprint for "how do I let third parties subscribe
to events in my app and reliably deliver them?".

## What's inside

### 1. Webhooks (the core feature)

An admin-facing CRUD interface (`/webhooks`) for registering webhook endpoints,
plus the machinery to deliver events to them reliably.

- **Domain events implement a `WebhookEvent` contract** (`app/Events/WebhookEvent.php`),
  which forces each event to expose a stable identifier, a type
  (e.g. `wallpaper.fetched`), and a JSON payload. `WallpapersFetched` is the
  reference implementation.
- When an event fires, `WallpaperEventSubscriber` fans it out to every **active**
  webhook by dispatching a `SendWebhookNotification` job onto the `webhooks` queue.
- **Signed payloads.** Every request carries a `Pylon-Signature` header
  (`t=<timestamp>,v1=<hmac-sha256>`) so receivers can verify authenticity — the
  same scheme used by Stripe.
- **Rotating secrets.** Each webhook owns many `WebhookSecret`s. A fresh secret
  (`whsec_…`) is generated on creation via `WebhookObserver`, and secrets can be
  expired/rotated from the UI without downtime (`expire` → old secret gets an
  `expires_at`, a new one is minted).
- **Resilient delivery.** The delivery job retries on failure with a long
  exponential backoff schedule (30s → 2m → 10m → 1h → 4h → 1d → 3d).
- **Full audit trail.** Every attempt — success or failure — is persisted as a
  `WebhookConversation` (HTTP status, request body, response body, exception
  code). The webhook index shows 7-day totals and failure counts; the detail
  page lists recent conversations.
- **Self-pruning.** `Notification` and `WebhookConversation` are `Prunable` and
  are cleaned up after a month via the scheduled `model:prune` command.

Public identifiers use human-readable prefixes: webhooks are `we_…`, events are
`evt_…`, secrets are `whsec_…`.

### 2. Demo API (v1)

A small Sanctum-protected JSON API under `/api/v1`, used as the source of
webhook-triggering events:

| Method | Endpoint             | Description                                                         |
| ------ | -------------------- | ------------------------------------------------------------------ |
| `GET`  | `/api/v1/cats`       | Returns a paginated collection of cats via an API Resource.        |
| `GET`  | `/api/v1/wallpapers` | Proxies a third-party wallpaper service and fires a webhook event. |
| `GET`  | `/api/user`          | Returns the authenticated token owner.                             |

The `wallpapers` endpoint is the interesting one: hitting it calls out to an
external service (`WallpaperService`) **and** dispatches the `WallpapersFetched`
event, which in turn triggers webhook delivery to all subscribers.

### 3. Wallpaper service (third-party integration example)

`app/Services/Wallpaper/` shows the idiomatic Laravel pattern for wrapping an
external HTTP API:

- A dedicated `WallpaperService` built on Laravel's HTTP client (pre-configured
  base URL, timeout, retries).
- A `WallpaperServiceProvider` that binds it as a singleton and registers a
  `Wallpaper` facade — with commented-out scaffolding showing where credential
  validation would live.
- A custom exception type and facade for clean call sites (`Wallpaper::recent()`).

### 4. API access tokens

Admins can mint and revoke API credentials from `/tokens`. Each token is backed
by a dedicated "API client" user (`is_api_client`) created on the fly, so tokens
are attributable to an owner and cleanly revocable. Built on Laravel Sanctum
personal access tokens.

### 5. Auth, dashboard & admin gate

- Authentication scaffolding provided by **Laravel Breeze** (login, registration,
  password reset, email verification, profile management).
- An `admin` middleware (`CheckAdmin`) restricts the dashboard, tokens, and
  webhooks to users with `is_admin = true`.

## Tech stack

- **PHP 8.3+ / Laravel 13**
- **Laravel Sanctum** — API token authentication
- **Laravel Horizon** — Redis queue management & monitoring (webhook delivery)
- **Laravel Breeze** — auth scaffolding (Blade + Alpine.js + Tailwind CSS)
- **Scramble** (`dedoc/scramble`) — automatic OpenAPI docs for the API
- **Pest 4** — testing; **Larastan** — static analysis; **Pint** — code style
- MySQL (default), Redis for queues/cache

## Getting started

Requirements: PHP 8.3+, Composer, Node, MySQL, and Redis (for Horizon/queues).

```bash
# Install dependencies, copy env, generate key, migrate, build assets
composer setup

# Seed a local admin (test@example.com) + 100 demo cats
php artisan db:seed

# Run the full dev stack (server, queue, logs, vite) concurrently
composer dev
```

Then start Horizon to process the webhook queue:

```bash
php artisan horizon
```

The app is served by Laravel Herd at `https://pylon.test`.

### Key URLs

- **Dashboard:** `/dashboard`
- **Webhooks:** `/webhooks`
- **API tokens:** `/tokens`
- **Horizon:** `/horizon`
- **API docs (Scramble):** `/docs/api`
- **Demo endpoint:** `/api/v1/cats`

## How the webhook flow works end-to-end

```
GET /api/v1/wallpapers
        │
        ├─ WallpaperService::recent()  ──► external wallpaper API
        │
        └─ event(new WallpapersFetched)
                   │  (creates a Notification record: evt_…)
                   ▼
        WallpaperEventSubsriber  ──► for each ACTIVE webhook:
                   │
                   ▼
        SendWebhookNotification (queued on "webhooks")
                   │  signs payload → POST to webhook.url
                   │  retries with backoff on failure
                   ▼
        WebhookConversation (audit record: status, req/resp bodies)
```

## Development commands

```bash
composer test          # config clear + static analysis + Pest
composer lint          # Pint (fix)
composer types:check   # Larastan / PHPStan

php artisan test --compact              # run tests
php artisan test --compact --filter=Webhook
```

## Project layout highlights

```
app/
├── Events/            WebhookEvent contract + WallpapersFetched
├── Jobs/              SendWebhookNotification (queued, retrying delivery)
├── Listeners/         WallpaperEventSubscriber (fan-out to subscribers)
├── Observers/         WebhookObserver (id + secret generation)
├── Models/            Webhook, WebhookSecret, WebhookConversation, Notification, Cat, User
├── Http/
│   ├── Controllers/   Webhooks, AccessTokens, Profile, Api/V1/*
│   ├── Middleware/    CheckAdmin (admin gate)
│   └── Resources/     CatResource / CatCollection
└── Services/Wallpaper/  Third-party HTTP integration (service + facade + provider)
```
