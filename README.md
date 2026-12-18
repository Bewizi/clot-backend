# CLOT Backend

CLOT Backend is a REST API for a clothing shopping application. It provides user authentication, product discovery, shopping preferences, carts, and wishlists, built with Laravel 13 and Laravel Sanctum.

## Features

- User registration, login, logout, and email verification
- Password reset flow
- Token-based API authentication with Laravel Sanctum
- Product listing and product details
- Personalized shopping preferences
- Shopping cart creation and quantity updates
- Product wishlists

## Tech Stack

- PHP 8.3+
- Laravel 13
- Laravel Sanctum
- SQLite by default
- Pest for tests
- Laravel Pint for formatting
- Larastan/PHPStan for static analysis

## Requirements

- PHP 8.3 or newer
- Composer
- A supported database (SQLite is configured by default)
- Node.js and npm only if you run frontend asset tooling

## Local Setup

1. Clone the repository and enter the project directory:

```bash
git clone https://github.com/Bewizi/clot-backend.git
cd clot-backend
```

2. Install PHP dependencies:

```bash
composer install
```

3. Create the environment file:

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure SQLite:

```bash
touch database/database.sqlite
php artisan migrate
```

To add sample products:

```bash
php artisan db:seed
```

The database seeder creates 200 product records.

5. Start the API:

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`. Laravel prefixes API routes with `/api`, so the registration endpoint is `http://localhost:8000/api/register`.

## Authentication

The API uses Laravel Sanctum bearer tokens.

Include a token in protected requests:

```http
Authorization: Bearer <token>
Accept: application/json
```

Registration and login return a `token` and `user` object:

```json
{
  "token": "1|example",
  "user": {}
}
```

## API Routes

### Authentication

| Method | Endpoint | Access | Description |
| --- | --- | --- | --- |
| `POST` | `/api/register` | Public | Register a user and issue a token |
| `POST` | `/api/login` | Public | Authenticate and issue a token |
| `POST` | `/api/forgot-password` | Public | Send a password reset link |
| `POST` | `/api/reset-password` | Public | Reset a password |
| `GET` | `/api/verify-email/{id}/{hash}` | Authenticated | Verify an email address |
| `POST` | `/api/email/verification-notification` | Authenticated | Resend verification notification |
| `POST` | `/api/logout` | Authenticated | Log out the current user |

### Products

| Method | Endpoint | Access | Description |
| --- | --- | --- | --- |
| `GET` | `/api/products` | Public | List products |
| `GET` | `/api/products/{product}` | Public | Retrieve a product |

### User Preferences

| Method | Endpoint | Access | Description |
| --- | --- | --- | --- |
| `POST` | `/api/preferences` | Authenticated | Create or update shopping preferences |

Supported preference values:

- `shopping_for`: `men` or `women`
- `age_range`: `18-24`, `25-34`, or `35-44`

### Cart

| Method | Endpoint | Access | Description |
| --- | --- | --- | --- |
| `POST` | `/api/carts` | Authenticated | Add an item or increase an existing cart quantity |

Example cart payload:

```json
{
  "product_id": "product-uuid",
  "name": "Classic Hoodie",
  "image": "https://example.com/hoodie.jpg",
  "price": 79.99,
  "size": "M",
  "color": "Black",
  "category": "Hoodies",
  "quantity": 1
}
```

### Wishlist

| Method | Endpoint | Access | Description |
| --- | --- | --- | --- |
| `POST` | `/api/products/{product}/like` | Authenticated | Add a product to the wishlist |
| `DELETE` | `/api/products/{product}/like` | Authenticated | Remove a product from the wishlist |
| `GET` | `/api/wishlist` | Authenticated | List wishlisted products |

## Testing and Quality Checks

Run the test suite:

```bash
php artisan test
```

Run the formatter check:

```bash
composer lint:check
```

Run static analysis:

```bash
composer types:check
```

Run the complete configured test and quality workflow:

```bash
composer test
```

## Environment

The main environment settings are in `.env`. Copy `.env.example` for local development. The default configuration uses SQLite, database-backed sessions and queues, the local filesystem, and log-based mail delivery.

For production, review at least:

- `APP_URL`
- `APP_ENV`
- `APP_DEBUG`
- `APP_KEY`
- Database credentials
- `SESSION_DRIVER`
- `QUEUE_CONNECTION`
- `MAIL_*`
- CORS and allowed frontend origins

## License

This project is licensed under the MIT License.
