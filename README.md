# Nimbus — Mini E-commerce (Laravel + Vue + Stripe)

A small but complete e-commerce demo. **Laravel 11 REST API** serves products and creates Stripe Checkout sessions; **Vue 3 + Pinia** frontend handles the storefront, cart, and post-payment order confirmation. Stripe **webhook** fulfills orders & decrements stock atomically.

![Stack](https://img.shields.io/badge/stack-Laravel%2011%20·%20Vue%203%20·%20Pinia%20·%20Stripe-7c4dff)
![License](https://img.shields.io/badge/license-MIT-00d4ff)

---

## Features

- 🛍️ **Product catalog** with category filter and search
- 🛒 **Cart** with localStorage persistence and quantity controls
- 💳 **Stripe Checkout** integration (test mode out of the box)
- 🔐 **Webhook-driven fulfillment** — orders flip to `paid` atomically and stock is decremented
- 📦 **Order receipts** — post-checkout status page with auto-polling while webhook fires
- 🌙 **Dark, modern UI** — Inter + Space Grotesk, gradient accents, glassmorphism nav
- 📱 **Fully responsive** — mobile-first layout

## Tech

| Layer       | Tech                                                                |
| ----------- | ------------------------------------------------------------------- |
| Backend     | Laravel 11, PHP 8.2+, stripe/stripe-php, Sanctum (ready), SQLite    |
| Frontend    | Vue 3 (Composition API), Pinia, Vue Router, Vite                    |
| Payments    | Stripe Checkout + Webhooks                                          |

## Project Structure

```
mini-shop/
├── backend/                                     # Laravel 11 API
│   ├── app/
│   │   ├── Models/             Product, Order, OrderItem
│   │   └── Http/Controllers/Api/
│   │       ├── ProductController.php           # GET /api/products, /api/products/{slug}
│   │       ├── CheckoutController.php          # POST /api/checkout/session
│   │       └── WebhookController.php           # POST /api/webhooks/stripe
│   ├── database/
│   │   ├── migrations/         3 tables (products, orders, order_items)
│   │   └── seeders/            ProductSeeder — 8 realistic products
│   ├── routes/api.php
│   ├── config/services.php     Stripe config
│   ├── bootstrap-snippets.md   ← post-bootstrap tweaks (CSRF + CORS)
│   ├── composer.json
│   └── .env.example
└── frontend/                                    # Vue 3 storefront
    ├── src/
    │   ├── views/              Home, ProductDetail, Cart, OrderStatus
    │   ├── stores/cart.js      Pinia cart (localStorage backed)
    │   ├── api.js              Fetch wrapper
    │   ├── style.css           Dark theme
    │   ├── App.vue, main.js
    ├── vite.config.js
    └── package.json
```

## Quick Start

### Prerequisites
- PHP 8.2+, Composer 2.x
- Node 18+
- A Stripe account (free) — get test keys at https://dashboard.stripe.com/test/apikeys
- Stripe CLI (for forwarding webhooks locally) — https://stripe.com/docs/stripe-cli

### 1. Bootstrap Laravel (one-time)

```bash
cd backend
composer create-project laravel/laravel . --prefer-dist
composer require stripe/stripe-php laravel/sanctum
```

Then apply the two small tweaks documented in **[`backend/bootstrap-snippets.md`](backend/bootstrap-snippets.md)** (enabling `routes/api.php`, exempting `/api/webhooks/stripe` from CSRF, and CORS for the Vue dev server).

### 2. Backend

```bash
cd backend
cp .env.example .env
# Edit .env — fill in STRIPE_KEY, STRIPE_SECRET, STRIPE_WEBHOOK_SECRET
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve                # http://localhost:8000
```

### 3. Frontend

```bash
cd frontend
cp .env.example .env
npm install
npm run dev                       # http://localhost:5173
```

### 4. Stripe webhook (local dev)

In a third terminal:

```bash
stripe listen --forward-to localhost:8000/api/webhooks/stripe
```

Copy the `whsec_...` secret it prints into your `.env` as `STRIPE_WEBHOOK_SECRET`, then restart the Laravel server.

## Test the full flow

1. Open http://localhost:5173
2. Add a couple of items to your cart
3. Hit **Checkout with Stripe**
4. Use the magic card: `4242 4242 4242 4242` · any future expiry · any CVC · any ZIP
5. You'll be redirected to `/order/ORD-XXXXXXXXXX` — and once the webhook fires (instant via Stripe CLI) the order flips to **paid** and stock decrements in the DB.

## API Reference

| Method | Endpoint                              | Body / Params                                                   | Description                                  |
| ------ | ------------------------------------- | --------------------------------------------------------------- | -------------------------------------------- |
| GET    | `/api/products`                       | `?category=&q=`                                                 | List active products + categories            |
| GET    | `/api/products/{slug}`                |                                                                 | Single product                               |
| POST   | `/api/checkout/session`               | `{ items:[{id,qty}], customer_email, customer_name }`           | Creates a Stripe Checkout session            |
| GET    | `/api/checkout/orders/{reference}`    |                                                                 | Order status (used by the success page poll) |
| POST   | `/api/webhooks/stripe`                | (Stripe-signed payload)                                         | Fulfillment webhook                          |

## Architecture Notes

- **Stripe is the source of truth for payment state.** The Laravel app records a `pending` order before redirecting, then trusts only the signed webhook to mark it `paid` — never the front-end success redirect. This is what production stripe integrations do.
- **Atomic stock decrement** is done inside a `DB::transaction` with `lockForUpdate()` to prevent oversells under concurrent webhooks.
- **Reference codes** (`ORD-XXXXXXXXXX`) are used as public order IDs so internal incrementing IDs aren't exposed.
- **Price stored in cents** as an integer — no float math near money.

## Roadmap

- [ ] User accounts (Sanctum is already wired) + order history page
- [ ] Admin panel for product CRUD
- [ ] Tax calculation (Stripe Tax)
- [ ] Multi-currency support
- [ ] Email receipts (Laravel Mail + Mailgun)

## License

MIT © Ali Ahmad
