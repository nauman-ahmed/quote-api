# quote-api

A small **Symfony 8** JSON API that calculates a monthly premium for a made-up home contents insurance (Hausrat) tariff.

`POST /quote` → validated input → pricing domain service → JSON quote.

The pricing logic started as a plain PHP exercise in [php-warmup](https://github.com/nauman-ahmed/php-warmup) and was moved into this app unchanged.

## What it shows

- **Thin controller:** `#[Route]` attribute, single-action controller, no business logic
- **Request mapping and validation:** `#[MapRequestPayload]` maps JSON onto a DTO with `#[Assert]` constraints; invalid input returns **422** with a list of violations
- **Dependency injection:** the controller depends on the `PremiumCalculator` interface; Symfony autowires the implementation
- **Domain separated from the framework:** `src/Pricing/` has no Symfony code
- **Validation in two layers:** HTTP input (DTO) and the domain object itself
- **Money as integer cents**
- **Tests:** PHPUnit unit tests for the pricing rules, plus functional tests with `WebTestCase` for 200, 400, 405 and 422 responses

## Run it

Requires PHP 8.4+ and Composer.

```bash
composer install
php bin/phpunit
php -S 127.0.0.1:8000 -t public
```

In another terminal:

```bash
curl -X POST 127.0.0.1:8000/quote \
  -H 'Content-Type: application/json' \
  -d '{"age": 22, "coverage": "premium", "deductible": 300}'
```

```json
{"tariffName":"Hausrat Standard","coverage":"premium","monthlyPremiumCents":768,"monthlyPremium":"7,68 €","deductible":300}
```

## API

`POST /quote`

| Field | Type | Rules |
|---|---|---|
| `age` | int | 18–120 |
| `coverage` | string | `basic`, `comfort`, `premium` |
| `deductible` | int | 0, 150 or 300 (euros) |

| Status | When |
|---|---|
| 200 | Quote calculated |
| 400 | Malformed JSON |
| 405 | Method other than POST |
| 422 | Validation failed |

## Structure

```
src/
├── Controller/QuoteController.php   HTTP only
├── Dto/QuotePayload.php             request shape + validation
└── Pricing/                         domain: no framework code
    ├── CoverageType.php
    ├── QuoteRequest.php
    ├── Quote.php
    ├── PremiumCalculator.php
    └── HouseholdPremiumCalculator.php
tests/
├── Controller/QuoteControllerTest.php
└── Pricing/
```

## Next steps

- Restructure into DDD layers (Domain / Application / Infrastructure / UI)
- Persist quotes (`POST /quotes` → 201, `GET /quotes/{id}`)
