# Bootstrap snippets

After running `composer create-project laravel/laravel . --prefer-dist` to bootstrap a fresh Laravel 11 app and then overlaying this repo's files, apply these two small tweaks.

---

## 1. Enable API routes & exempt the Stripe webhook from CSRF

Edit `bootstrap/app.php` and replace the default `withMiddleware` block with this:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->validateCsrfTokens(except: [
        'api/webhooks/stripe',
    ]);
})
```

Also make sure `routes/api.php` is registered (Laravel 11 doesn't load it by default):

```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```

If `routes/api.php` isn't picked up automatically, run:

```bash
php artisan install:api
```

## 2. Open CORS for the Vue dev server

Publish the CORS config and set the allowed origin:

```bash
php artisan config:publish cors
```

Then in `config/cors.php`:

```php
'paths'           => ['api/*', 'sanctum/csrf-cookie'],
'allowed_methods' => ['*'],
'allowed_origins' => [env('FRONTEND_URL', 'http://localhost:5173')],
'allowed_headers' => ['*'],
'supports_credentials' => true,
```
