# Custom Laravel API Authentication Example

An educational Laravel project that demonstrates **custom authentication** using own implementation of `Guard` and a `UserProvider`.

## What this repository shows
- **Custom Authentication** in stateless API where authentication is performed using a `X-API-KEY` header, the key is composed of two parts:
  `{APP_SECRET_KEY}-{CLIENT_SECRET_KEY}`.
- **Custom Guard** (`ClientKeyGuard`) registered in `auth` configuration.
- **Custom User Provider** (`ConfigUserProvider`) that loads users/clients from `config/clients.php`.
- **API routes protected by the custom guard** (`routes/api.php`).
- **Unit and feature tests** for the guard/provider and protected routes (`tests/Unit/Authentication`, `tests/Feature/Authentication`).

## How it works
- **`ClientKeyGuard`** reads credentials from the incoming HTTP request (`X-API-KEY` header), and uses a `UserProvider` to resolve the authenticated client.
- **`ConfigUserProvider`** implements Laravel’s `UserProvider` contract and returns a user/client object based on values stored in configuration (no database required).
- **Configuration** wires everything together in `config/auth.php`, while example clients/keys live in `config/clients.php`.

## Getting started

### Requirements

- PHP + Composer

### Install

```bash
composer install
```

### Configure

Create an `.env` file based on `.env.example` (standard Laravel setup). A database is **not required** for the custom auth itself, because the example `UserProvider` reads clients from configuration.

### Run

```bash
php artisan serve
```

## Usage

1. Define your API clients in `config/clients.php`, or use default values.
2. Call a API endpoint and pass `X-API-KEY` header expected by `ClientKeyGuard` for guarded endpoint (`/api/users`).

## Testing

Run the tests:

```bash
php artisan test
```
