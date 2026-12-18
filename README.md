# Car Sold API

A Laravel REST API for vehicle sales data, with token authentication, a Postman collection, and automated tests. Useful for development, integration testing, or mocking an automotive sales backend.

## Features

- Token-based authentication with Laravel Sanctum
- Full CRUD for vehicle sales records (`apiResource`)
- Postman collection included for quick manual testing
- Automated test suite

## Tech Stack

- PHP, Laravel
- Laravel Sanctum (API authentication)
- MySQL/SQLite (configurable)

## API Overview

| Method | Endpoint | Description | Auth |
| --- | --- | --- | --- |
| POST | `/api/login` | Log in and receive an API token | No |
| GET | `/api/sales` | List sales | Yes |
| POST | `/api/sales` | Create a sale | Yes |
| GET | `/api/sales/{id}` | Get a single sale | Yes |
| PUT/PATCH | `/api/sales/{id}` | Update a sale | Yes |
| DELETE | `/api/sales/{id}` | Delete a sale | Yes |

## Getting Started

```bash
git clone https://github.com/OGO-OLUWA897/Car-Sold-API-Stub.git
cd Car-Sold-API-Stub
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Then import `postman_collection.json` into Postman to explore the endpoints.

## Running Tests

```bash
php artisan test
```

## Project Structure

```text
Car-Sold-API-Stub/
├── app/
│   ├── Http/           # Controllers and middleware
│   └── Models/         # Eloquent models
├── database/           # Migrations and seeders
├── routes/
│   └── api.php         # API routes
├── tests/              # Automated tests
└── postman_collection.json
```

## Author

**Kolipe Ogo-Oluwa Emmanuel** — [GitHub](https://github.com/OGO-OLUWA897)
