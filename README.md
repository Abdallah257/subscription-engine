# Subscription Lifecycle Engine

##  Overview
This project is a Subscription Management API

It handles:
- Plan management (multi-currency, billing cycles, trial periods)
- Subscription lifecycle (trialing, active, past_due, canceled)
- Grace period handling
- Automated lifecycle transitions using scheduled tasks


## Architecture

The system follows clean architecture principles:

- Controllers → handle HTTP requests
- Form Requests → validation
- Services → business logic
- Repositories → database operations
- Enums → state management


##  Features

### 1. Plan Management
- Create plans
- Multi-currency support (EGP, USD, AED)
- Monthly / Yearly billing
- Trial period support

### 2. Subscription Lifecycle

States:
- trialing
- active
- past_due
- canceled

### 3. Grace Period Logic

- On payment failure → subscription becomes (past_due)
- User keeps access for 3 days
- If no payment → automatically canceled using scheduled tasks

### 4. Automation And scheduled

A scheduled command runs daily to:
- Move expired trials → past_due
- Cancel expired grace periods

---

## Api Endpoints
### Auth
- `POST /api/register`
- `POST /api/login`

### Plans
- `GET /api/plans`
- `POST /api/plans`

### Subscriptions
- `POST /api/subscriptions/subscribe`
- `POST /api/subscriptions/pay`


## Finaly Testing

Use the provided Postman collection to test all endpoints.

##  Postman Collection
The Postman collection is included in the project root (subscriptionSystem.postman_collection.json) .
