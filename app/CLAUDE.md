# Backend Architecture

PHP 8.4 / Laravel 11 backend conventions for the Nodifi Data Platform.

## Domain-Driven Organisation

The `app/` directory uses feature-based organisation:

```
app/
├── ApplicationForms/       # Core business domain - loan applications
│   ├── Actions/            # Single-purpose business logic
│   ├── Data/               # Domain DTOs
│   ├── Enums/              # Domain enumerations
│   ├── People/             # Applicant management
│   ├── Businesses/         # Business entity management
│   └── CreditPapers/       # Credit documentation
├── Lenders/                # Lender integration domain
│   ├── Integrations/       # 12+ lender APIs (Pepper, Plenti, Westpac, etc.)
│   ├── Contracts/          # Integration contracts (SubmitsApplications)
│   └── Credentials/        # Lender credentials
├── Data/                   # Global DTOs (Spatie Laravel Data)
├── Models/                 # Eloquent models
│   └── Application/        # 60+ application-related models
├── Actions/                # Global actions
├── Enums/                  # Platform enumerations
├── Http/                   # Controllers, Middleware, Requests, Resources
├── Jobs/                   # Queue jobs (60+ job classes)
├── Events/                 # Domain events
├── Listeners/              # Event subscribers
├── Salesforce/             # Salesforce CRM integration
├── MyCRM/                  # MyCRM integration
├── Box/                    # Box.com document storage & e-signature
├── Equifax/                # Credit bureau integration
└── Insights/               # AWS Bedrock AI insights
```

## Key Patterns

### Action Pattern

Business logic in single-purpose, readonly invokable classes:

```php
final readonly class CreateReferral
{
    public function __invoke(ReferralData $referralData): Application
    {
        $application = Application::forceCreate([...]);
        event(new Created($application));
        return $application->refresh();
    }
}
```

### Data Transfer Objects (DTOs)

Type-safe API contracts with automatic TypeScript generation:

```php
#[TypeScript]  // Auto-generates TypeScript types
final readonly class ApplicationData extends Data
{
    public function __construct(
        public int $id,
        public string $status,
        public PersonData $applicant,
        public ?LoanData $loan,
    ) {}
}
```

### Lender Integration Contract

Standardised interface for all lender APIs:

```php
// app/Lenders/Contracts/SubmitsApplications.php
interface SubmitsApplications {}

// Implemented by: Pepper, Plenti, SocietyOne, NowFinance, MoneyPlace,
//                 Macquarie, Wisr, FinanceOne, Money3, Morris, Westpac
```

## API Layer

| API             | Route File                | URL Pattern            | Package                          |
| --------------- | ------------------------- | ---------------------- | -------------------------------- |
| **JSON:API v1** | `routes/json-api.php`     | `/api/v1/{resource}`   | cloudcreativity/laravel-json-api |
| **REST v2**     | `routes/api-v2.php`       | `/api/v2/{resource}`   | Native Laravel                   |
| **External**    | `routes/external-api.php` | `/external/{resource}` | Partner APIs                     |

## Authentication

- **Passport OAuth2**: API authentication with configurable token expiry
- **Sanctum**: SPA session-based authentication
- **Fortify**: Two-factor authentication, password management
- **MyCRM SSO**: Okta-based SSO integration
- **Salesforce SSO**: OAuth2 with Canvas app support

## Queue Processing

Laravel Horizon manages background jobs:

- **Supervisor**: Auto-scaling (1 local, 10 production processes)
- **Key Jobs**: Lender submissions, credit checks, document uploads, email notifications
- **Failure Handling**: Email notifications on job failures

## Quick Reference Patterns

### Controller Pattern

```php
<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Feature;

use App\Actions\Feature\DoSomething;
use App\Data\Feature\FeatureData;
use App\Http\Requests\Api\Feature\FeatureRequest;
use Illuminate\Support\Facades\Gate;

final class FeatureController
{
    public function __invoke(
        FeatureRequest $request,
        DoSomething $action,
    ) {
        Gate::forUser($request->authenticatedUser())
            ->authorize('action', [Model::class]);

        return FeatureData::from(
            $action->__invoke($request->validated())
        );
    }
}
```

### Action Pattern

```php
<?php

declare(strict_types=1);

namespace App\Actions\Feature;

use App\Data\Feature\FeatureData;
use App\Models\Feature;

final readonly class DoSomething
{
    public function __invoke(FeatureData $data): Feature
    {
        return Feature::create($data->toArray());
    }
}
```

### FormRequest Pattern

```php
<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Feature;

use App\Enums\SomeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class FeatureRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'field' => ['required', 'string'],
            'enum_field' => ['required', Rule::enum(SomeEnum::class)],
            'optional_field' => ['nullable', 'string'],
        ];
    }
}
```

### DTO Pattern

```php
<?php

declare(strict_types=1);

namespace App\Data\Feature;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class FeatureData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public ?string $description,
    ) {}
}
```

## PHP Import Conventions

```php
declare(strict_types=1);

// 1. App classes (alphabetical)
use App\Actions\Feature\DoSomething;
use App\Data\Feature\FeatureData;
use App\Enums\SomeEnum;
use App\Models\Feature;

// 2. Laravel/Framework classes
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

// 3. Third-party packages
use Spatie\LaravelData\Data;
```

## PHP Code Quality Standards

- **PHPStan Level 5**: Static analysis baseline
- **Laravel Pint**: Code style enforcement
- **Pest syntax**: For all new tests (not PHPUnit style)
- **Readonly classes**: For Actions and DTOs
- **Strict types**: Declared in all PHP files

## Creating New Backend Features

1. **Create Action class** for business logic
2. **Create DTO** with `#[TypeScript]` attribute
3. **Run type generation**: `bun run generate`
4. **Create/update tests** using Pest syntax (see `tests/CLAUDE.md`)
5. **Run quality checks**: `composer fix-style && composer stan && composer test`

## Backend Gotchas

### Route Naming Conventions

```php
// v2 API routes follow this pattern:
route('api.v2.{resource}.{action}')

// Examples:
route('api.v2.applications.index')
route('api.v2.applications.show', $application)
route('api.v2.applications.archive', ['application' => $guid])
```

### Enum Usage

```php
// Validation: Use Rule::enum()
'status' => ['required', Rule::enum(StatusEnum::class)]

// Request: Use ->enum()
$request->enum('status', StatusEnum::class)
```

### DTO TypeScript Attribute

```php
// Add #[TypeScript] to DTOs that need frontend types
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class FeatureData extends Data { }
```

After any DTO changes, regenerate types: `bun run generate`
