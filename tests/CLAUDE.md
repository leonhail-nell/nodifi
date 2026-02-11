# Testing Patterns

Backend testing conventions for the Nodifi Data Platform. Uses Pest PHP exclusively for all new tests.

## Commands

```bash
composer test                             # Run full Pest test suite
composer test tests/Feature/MyTest.php    # Run specific test file
composer ptest                            # Parallel tests (faster, excludes Central group)
```

## Test Organisation

| Directory                | Purpose                          |
| ------------------------ | -------------------------------- |
| `tests/Feature/`         | Integration tests                |
| `tests/Unit/`            | Unit tests                       |
| `tests/Concerns/`        | Shared test traits               |
| `tests/Fixtures/Saloon/` | HTTP mock fixtures for API tests |

## Base Classes

- **`TenantedTestCase`** - Use for most tests (provides actor resolution and tenant context)
- **`TestCase`** - Standard Laravel test case (use when tenant context is not needed)

Available actors via `$this->resolveActor()`: `'user'`, `'admin'`, `'app-viewer'`, etc.

## Pest Test Pattern

```php
<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Feature\FeatureController;
use App\Models\Feature;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));
});

describe(FeatureController::class, function () {
    it('authorises the endpoint', function () {
        getJson(route('api.v2.feature.index'))
            ->assertForbidden();
    });

    it('returns the expected data', function () {
        $feature = Feature::factory()->create();

        getJson(route('api.v2.feature.show', $feature))
            ->assertOk()
            ->assertJsonStructure(['id', 'name']);
    });
});
```

## API Authentication in Tests

Always use Passport for API tests:

```php
use Laravel\Passport\Passport;

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));
});
```

Use `actingAs` from Pest helpers for simpler auth scenarios:

```php
use function Pest\Laravel\actingAs;

actingAs($this->actor = $this->resolveActor('user'));
```

## Key Conventions

- All new tests must use **Pest syntax** (not PHPUnit class-based style)
- Use `describe()` blocks to group tests by controller or feature
- Use Australian English in test descriptions (e.g. "authorises" not "authorizes")
- Test file naming: `*Test.php`
- Place API contract tests in `tests/Feature/Api/Contracts/`
