# Mini Wallet (Laravel 12 + Vue 3 + Pusher)

A simplified **wallet & transfer** demo application built with **Laravel (PHP 8.2)**, **Vue 3 (Composition API + Vite)**, and **Pusher** for real-time events. It demonstrates secure money transfers between users with concurrency safety, event broadcasting, and a modern SPA frontend.

---

## Features

* User registration and authentication (Laravel Breeze / Sanctum optional).
* Wallet balances stored in integer cents (safe for financial calculations).
* Secure transfers between users using DB transactions and row locking.
* Real-time transfer notifications with Laravel Broadcasting + Pusher + Vue Echo.
* Vue 3 Composition API frontend with composables for Auth and Echo.
* Clean architecture: Service layer, Request validation, Exception handling.

---

## Requirements

* PHP 8.2+
* Composer
* Node.js 18+ and npm or pnpm
* MySQL
* Pusher account (for real-time broadcasting)
* Git

---

## Installation

```bash
# 1) Clone project or create a new Laravel project
composer create-project laravel/laravel mini-wallet "12.*"
cd mini-wallet

# 2) Install Breeze with Vue (or Inertia if preferred)
composer require laravel/breeze --dev
php artisan breeze:install vue

# 3) Install frontend dependencies
npm install

# 4) Configure environment
cp .env.example .env
php artisan key:generate

# Update .env with database credentials and Pusher keys
DB_DATABASE=mini_wallet
DB_USERNAME=root
DB_PASSWORD=secret

BROADCAST_DRIVER=pusher
PUSHER_APP_ID=xxxx
PUSHER_APP_KEY=xxxx
PUSHER_APP_SECRET=xxxx
PUSHER_APP_CLUSTER=mt1

# 5) Run migrations and seeders
php artisan migrate --seed

# 6) Run dev servers
npm run dev
php artisan serve
```

Visit `http://127.0.0.1:8000` to register users and test transfers.

---

## Broadcasting Setup

Laravel ships with `config/broadcasting.php`. If missing, create it manually and configure Pusher:

```php
// config/broadcasting.php
return [
    'default' => env('BROADCAST_DRIVER', 'log'),

    'connections' => [
        'pusher' => [
            'driver' => 'pusher',
            'key' => env('PUSHER_APP_KEY'),
            'secret' => env('PUSHER_APP_SECRET'),
            'app_id' => env('PUSHER_APP_ID'),
            'options' => [
                'cluster' => env('PUSHER_APP_CLUSTER'),
                'useTLS' => true,
            ],
        ],

        'log' => [
            'driver' => 'log',
        ],
    ],
];
```

---

## Blade Entrypoint

Create `resources/views/spa.blade.php`:

```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Wallet</title>
    @vite('resources/js/main.js')
</head>
<body class="antialiased">
    <div id="app"></div>
</body>
</html>
```

---

## Vue Frontend

* **main.js** sets up Vue app, Axios, and Echo (Pusher).
* **App.vue** as root component.
* **Composables**: `useAuth.js` for authentication state, `useEcho.js` for real-time events.
* **Pages**: `Dashboard.vue` to show balance, `TransferForm.vue` to send transfers.

### Example: Subscribing to Transfer Events

```js
const echo = inject('$echo')
echo.private(`wallet.${user.id}`).listen('TransferCompleted', (event) => {
  console.log('Transfer received:', event)
})
```

---

## Database Design

* **wallets**: stores user_id and balance (BIGINT, cents).
* **wallet_transactions**: immutable ledger with from_wallet_id, to_wallet_id, amount, status, reference.

---

## Code Quality

* Concurrency-safe transfers via DB transactions + `lockForUpdate`.
* Dedicated Service layer (`WalletService`).
* Request validation with FormRequests.
* Domain-specific Exception (`InsufficientFundsException`).
* Events + Broadcasts (`TransferCompleted`, `TransferBroadcast`) for real-time updates.
* Vue Composition API used throughout.

---

## Production Notes

* Use append-only ledger for audit trail.
* Add rate limiting and suspicious transfer detection.
* Consider queueing broadcasts for scale.
* Add 2FA or transaction PIN for additional security.

---

## License

MIT
