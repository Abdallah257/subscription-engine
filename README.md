# Subscription Lifecycle Engine

A **Laravel 12** RESTful SaaS Subscription Management API built with **PHP 8.2+**, **Service & Repository Patterns**, **PHP Backed Enums**, and **Laravel Sanctum** authentication. Models subscription plan management, trial periods, payment success/failure state transitions, 3-day grace periods, and daily scheduled lifecycle automation.

---

## Key Features

- **Multi-Currency Plan Management:** Create and list subscription plans supporting multiple currencies (e.g., `EGP`, `USD`, `AED`), `monthly` / `yearly` billing cycles (`PaymentType` enum), and configurable `trial_days`.
- **Subscription State Machine (`SubscriptionStatus` Enum):** Cleanly models `trialing`, `active`, `past_due`, and `canceled` states with UUID-backed identifiers.
- **Grace Period Workflow:** Failed payments transition subscriptions to `past_due` with a 3-day `grace_period_end` window before automatic cancellation.
- **Scheduled Lifecycle Automation:** Dedicated `app:process-subscriptions` Artisan command configured to run daily to process expired trials and cancel expired grace periods.
- **Layered Architecture:** Separates HTTP controllers, Form Request validation, `SubscriptionService` business logic, and `SubscriptionRepositoryInterface` / `SubscriptionRepositoryImplement` persistence.

---

## Technology Stack

- **Runtime & Framework:** PHP `^8.2`, Laravel `^12.0`
- **Authentication:** Laravel Sanctum `^4.3`
- **Database:** MySQL `>= 8.0` (uses `DEFAULT (UUID())` column expressions)
- **Code Quality & Tooling:** Laravel Pint, Laravel Sail, PHPUnit `^11.5`, Postman Collection

---

## Architecture Overview

```text
Request -> auth:sanctum -> Form Request -> Controller -> SubscriptionService -> SubscriptionRepositoryInterface -> Eloquent Model -> ApiResponseTrait
```

```text
├── app/
│   ├── Console/Commands/ProcessSubscriptions.php
│   ├── Enums/
│   │   ├── PaymentType.php          # monthly | yearly
│   │   └── SubscriptionStatus.php   # trialing | active | past_due | canceled
│   ├── Http/
│   │   ├── Controllers/Api/         # AuthController, PlanController, SubscriptionController
│   │   └── Requests/Api/            # Register, Login, StorePlan, Subscribe, Payment
│   ├── Models/                      # User, Plan, Subscription
│   ├── Repositories/
│   │   ├── Interfaces/SubscriptionRepositoryInterface.php
│   │   └── Implements/SubscriptionRepositoryImplement.php
│   ├── Services/SubscriptionService.php
│   └── Traits/ApiResponseTrait.php
├── database/migrations/             # users, plans, subscriptions, personal_access_tokens
├── routes/
│   ├── api.php
│   └── console.php
└── subscriptionSystem.postman_collection.json
```

---

## Requirements

- PHP `>= 8.2`
- Composer `>= 2.x`
- **MySQL `>= 8.0`** *(required for `DB::raw('(UUID())')` defaults in `plans` and `subscriptions` migrations)*

---

## Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/Abdallah257/subscription-engine.git
   cd subscription-engine
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Configure a **MySQL 8.0+** database in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=subscription_engine
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Run migrations**
   ```bash
   php artisan migrate
   ```

5. **Run the server & lifecycle command**
   ```bash
   php artisan serve
   # Manually trigger daily subscription lifecycle processing:
   php artisan app:process-subscriptions
   ```

---

## Database Schema Summary

- **`plans`**: `id`, `uuid` (unique), `name`, `price` (`decimal(10,2)`), `currency`, `payment_type` (`monthly` | `yearly`), `trial_days`, timestamps.
- **`subscriptions`**: `id`, `uuid` (unique), `user_id` (FK -> `users`), `plan_id` (FK -> `plans`), `trial_end`, `grace_period_end`, `subscription_end`, `status` (`trialing` | `active` | `past_due` | `canceled`), timestamps.

---

## API Endpoints (`/api`)

Protected routes require `Authorization: Bearer <token>` and `Accept: application/json`.

### Authentication
| Method | Endpoint | Auth | Payload |
| :--- | :--- | :---: | :--- |
| `POST` | `/api/register` | Public | `name`, `email`, `password` |
| `POST` | `/api/login` | Public | `email`, `password` |

### Plans
| Method | Endpoint | Auth | Payload / Purpose |
| :--- | :--- | :---: | :--- |
| `GET` | `/api/plans` | Bearer | List all available subscription plans |
| `POST` | `/api/plans` | Bearer | Create a plan (`name`, `price`, `currency`, `payment_type`: `monthly`\|`yearly`, optional `trial_days`) |

### Subscriptions
| Method | Endpoint | Auth | Payload / Purpose |
| :--- | :--- | :---: | :--- |
| `POST` | `/api/subscriptions/subscribe` | Bearer | Subscribe a user to a plan (`user_id`, `plan_id`) — starts as `trialing` if `trial_days > 0`, otherwise `active` |
| `POST` | `/api/subscriptions/pay` | Bearer | Process payment result (`uuid`, `success`: boolean) — sets `active` on success or `past_due` + 3-day grace period on failure |

---

## Postman Collection

Import `subscriptionSystem.postman_collection.json` from the project root to test all authentication, plan, and subscription lifecycle endpoints.

---

## License

This project is open-sourced under the [MIT License](LICENSE).
