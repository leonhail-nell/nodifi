# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Nodifi Data Platform** is a Laravel 11 financial services platform serving as a finance broker system connecting brokers, customers, and 20+ lending institutions.

| Layer | Technologies |
|-------|--------------|
| **Backend** | PHP 8.4, Laravel 11, MySQL (multi-database), Redis |
| **Frontend** | React 18, TypeScript 5.8, Material-UI 7, Vite 7 |
| **Build** | Turborepo, Bun 1.3.0 (hoisted linker required) |
| **Testing** | Pest PHP, Vitest, Testing Library |
| **Infrastructure** | Laravel Horizon, Laravel Nova 5, Docker, Kubernetes |

## Language and Locale Standards

**CRITICAL**: This project uses **Australian English** spelling throughout the codebase.

- Use "authorised" not "authorized"
- Use "unauthorised" not "unauthorized"
- Use "organisation" not "organization"
- Use "colour" not "color"
- Use "behaviour" not "behavior"
- Use "centre" not "center"

This applies to:

- Code (class names, method names, variables)
- Comments and documentation
- Error messages and user-facing text
- Test descriptions

## Development Commands

### Backend Commands

```bash
# Testing
composer test                             # Run full Pest test suite
composer test tests/Feature/MyTest.php    # Run specific test file
composer ptest                            # Parallel tests (faster, excludes Central group)

# Code Quality
composer check-style                      # Check code style with Laravel Pint
composer fix-style                        # Auto-fix code style issues
composer stan                             # Run PHPStan static analysis
composer helpers                          # Generate IDE helpers
```

### Frontend Commands

**CRITICAL**: This project requires the **hoisted linker** for ALL Bun operations.

```bash
# Installation - ALWAYS use hoisted linker
bun install --linker=hoisted              # Install all workspace dependencies
bun add --linker=hoisted package-name     # Add a package
bun update --linker=hoisted package-name  # Update a package

# Type Generation (run after backend DTO changes)
bun run generate                          # Generate TypeScript definitions from Laravel

# Development Servers
bun run app:customer-portal               # Customer-facing portal
bun run app:introducer-portal             # Broker/referrer portal
bun run app:nodifi-portal                 # Internal Nodifi admin portal
bun run app:asset-finance-exchange        # AFX marketplace portal

# Quality Checks
bun run lint                              # Lint all frontend packages
bun run lint:fix                          # Auto-fix lint issues
bun run typecheck                         # TypeScript type checking
bun run test:vitest                       # Run Vitest test suite

# Production Build
bun run build                             # Build all applications
```

### Database Commands

```bash
# Standard Laravel migrations
php artisan migrate                       # Run migrations
php artisan db:seed                       # Seed database
```

## Architecture Overview

```
┌─────────────────────────────────────────────────────────────────────────┐
│                         NODIFI DATA PLATFORM                            │
├─────────────────────────────────────────────────────────────────────────┤
│  Frontend (React 18 + TypeScript + Vite 7)                              │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ ┌─────────────┐       │
│  │  Customer   │ │ Introducer  │ │   Nodifi    │ │    AFX      │       │
│  │   Portal    │ │   Portal    │ │   Portal    │ │   Portal    │       │
│  └──────┬──────┘ └──────┬──────┘ └──────┬──────┘ └──────┬──────┘       │
│         └────────────────┴────────────────┴────────────────┘            │
│                              ↓                                          │
│  ┌──────────────────────────────────────────────────────────────────┐  │
│  │               Shared Packages (@nodifi/*)                         │  │
│  │  ui | auth | client-api | types | utils | paths | loaders        │  │
│  └──────────────────────────────────────────────────────────────────┘  │
├─────────────────────────────────────────────────────────────────────────┤
│  Backend (Laravel 11 + PHP 8.4)                                         │
│  ┌──────────────────────────────────────────────────────────────────┐  │
│  │  API Layer: JSON:API v1 | RESTful v2 | External API | OData      │  │
│  ├──────────────────────────────────────────────────────────────────┤  │
│  │  Business Domains:                                                │  │
│  │  ApplicationForms | Lenders | Quotes | Documents | CRM | Insights │  │
│  └──────────────────────────────────────────────────────────────────┘  │
├─────────────────────────────────────────────────────────────────────────┤
│  Data Layer                                                             │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐                       │
│  │   Central   │ │   Quotes    │ │  Knowledge  │                       │
│  │  Database   │ │  Database   │ │  Database   │                       │
│  └─────────────┘ └─────────────┘ └─────────────┘                       │
└─────────────────────────────────────────────────────────────────────────┘
```

### Database Connections

The application uses multiple database connections defined in `config/database.php`:

| Connection | Purpose |
|------------|---------|
| **default** | Main application database (users, applications, lenders, config) |
| **quotes** | Lender rate tables and quote algorithms |
| **knowledge** | AI knowledge base (AWS Bedrock training data) |

## Backend Architecture

### Domain-Driven Organization

The `app/` directory uses feature-based organization:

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

### Key Patterns

#### Action Pattern
Business logic in single-purpose, readonly invokable classes:

```php
// app/Actions/Referral/CreateReferral.php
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

#### Data Transfer Objects (DTOs)
Type-safe API contracts with automatic TypeScript generation:

```php
// app/Data/Applications/ApplicationData.php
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

#### Lender Integration Contract
Standardized interface for all lender APIs:

```php
// app/Lenders/Contracts/SubmitsApplications.php
interface SubmitsApplications {}

// Implemented by: Pepper, Plenti, SocietyOne, NowFinance, MoneyPlace,
//                 Macquarie, Wisr, FinanceOne, Money3, Morris, Westpac
```

### API Layer

| API | Route File | URL Pattern | Package |
|-----|------------|-------------|---------|
| **JSON:API v1** | `routes/json-api.php` | `/api/v1/{resource}` | cloudcreativity/laravel-json-api |
| **REST v2** | `routes/api-v2.php` | `/api/v2/{resource}` | Native Laravel |
| **External** | `routes/external-api.php` | `/external/{resource}` | Partner APIs |

### Authentication

- **Passport OAuth2**: API authentication with configurable token expiry
- **Sanctum**: SPA session-based authentication
- **Fortify**: Two-factor authentication, password management
- **MyCRM SSO**: Okta-based SSO integration
- **Salesforce SSO**: OAuth2 with Canvas app support

### Queue Processing

Laravel Horizon manages background jobs:
- **Supervisor**: Auto-scaling (1 local, 10 production processes)
- **Key Jobs**: Lender submissions, credit checks, document uploads, email notifications
- **Failure Handling**: Email notifications on job failures

## Frontend Architecture

### Monorepo Structure

```
resources/
├── apps/                           # Frontend applications
│   ├── customer-portal/            # @nodifi/customer-portal
│   ├── introducer-portal/          # @nodifi/introducer-portal
│   ├── nodifi-portal/              # @nodifi/nodifi-portal
│   └── asset-finance-exchange/     # @nodifi/asset-finance-exchange
└── packages/                       # Shared packages
    ├── nodifi-ui/                  # Component library (842 components)
    ├── nodifi-types/               # Auto-generated TypeScript types
    ├── nodifi-auth/                # Authentication utilities
    ├── nodifi-client-api/          # Axios HTTP client
    ├── nodifi-loaders/             # React Router data loaders
    ├── nodifi-paths/               # Type-safe route paths
    ├── nodifi-pages/               # Shared page components
    ├── nodifi-utils/               # Utility functions
    ├── nodifi-i18n/                # Internationalization
    ├── nodifi-insights/            # AI insights components
    ├── nodifi-datadog/             # Datadog RUM integration
    ├── nodifi-eslint/              # Shared ESLint config
    └── nodifi-tsconfig/            # Shared TypeScript configs
```

### Shared Tooling Architecture

**IMPORTANT**: Development tools (ESLint, TypeScript config) are NOT installed globally. They exist as shared packages:

- **@nodifi/eslint**: Contains all linting dependencies and configs
- **@nodifi/tsconfig**: Contains base TypeScript configurations

Apps reference these via workspace protocol:
```json
{
  "devDependencies": {
    "@nodifi/eslint": "*",
    "@nodifi/tsconfig": "*"
  }
}
```

### Key Frontend Patterns

#### Type Generation Workflow
```bash
# After backend DTO changes:
bun run generate  # Runs: php artisan app:generate-typescript

# Updates:
# - resources/packages/nodifi-types/src/generated.d.ts
# - resources/packages/nodifi-types/src/enums.ts
```

#### React Query for Server State
```typescript
import { useQuery } from '@tanstack/react-query';
import type { App } from '@nodifi/types';

const useApplication = (id: number) => {
  return useQuery<App.Data.Applications.ApplicationData>({
    queryKey: ['application', id],
    queryFn: () => clientApi.get(`/applications/${id}`),
  });
};
```

#### Form Handling (react-hook-form + Zod)
```typescript
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { applicationSchema } from '@nodifi/ui/schemas';

const { control, handleSubmit } = useForm({
  resolver: zodResolver(applicationSchema),
});
```

#### React Router v7 Data Loading
```typescript
// routes/main.routes.tsx
{
  path: paths.applications.application.path,
  loader: async ({ params }) =>
    await applicationLoader({ queryClient, application: params.application }),
  lazy: () => import('@/pages/Application.page').then(convertModule())
}
```

### UI Component Library (@nodifi/ui)

```
src/
├── components/     # 842 components in domain folders
│   ├── Applications/
│   ├── Forms/
│   ├── Tables/
│   ├── ConsumerAsset/
│   ├── CommercialLending/
│   └── ...
├── hooks/          # 447 custom hooks
├── schemas/        # 146 Zod validation schemas
├── providers/      # Context providers (Auth, Theme, Platform)
├── themes/         # Material-UI customization
└── utils/          # Component utilities
```

## Development Patterns

### Creating New Backend Features

1. **Create Action class** for business logic:
   ```php
   // app/Actions/Feature/CreateFeature.php
   final readonly class CreateFeature
   {
       public function __invoke(FeatureData $data): Feature { }
   }
   ```

2. **Create DTO** with TypeScript attribute:
   ```php
   // app/Data/Responses/Feature/FeatureData.php
   #[TypeScript]
   final readonly class FeatureData extends Data { }
   ```

3. **Run type generation**: `bun run generate`

4. **Create/update tests** using Pest syntax

5. **Run quality checks**:
   ```bash
   composer fix-style && composer stan && composer test
   ```

### Creating New Frontend Features

1. **Add shared components** to `@nodifi/ui` if reusable

2. **Create Zod schema** in `@nodifi/ui/schemas`

3. **Create React Query hooks** for data fetching

4. **Use generated types** from `@nodifi/types`

5. **Run quality checks**:
   ```bash
   bun run lint && bun run typecheck
   ```

## External Integrations

### Lender APIs (12+ integrations)

| Lender | Type | Location |
|--------|------|----------|
| Pepper | Consumer/Commercial | `app/Lenders/Integrations/Pepper/` |
| Plenti | Consumer | `app/Lenders/Integrations/Plenti/` |
| SocietyOne | Consumer | `app/Lenders/Integrations/SocietyOne/` |
| NowFinance | Consumer | `app/Lenders/Integrations/NowFinance/` |
| Westpac | Commercial | `app/Lenders/Integrations/Westpac/` |
| Macquarie | Commercial | `app/Lenders/Integrations/Macquarie/` |

### Third-Party Services

| Service | Purpose | Location |
|---------|---------|----------|
| **Equifax** | Credit bureau checks | `app/Equifax/` |
| **Box** | Document storage & e-signature | `app/Box/` |
| **Salesforce** | CRM integration | `app/Salesforce/` |
| **MyCRM** | Broker management | `app/MyCRM/` |
| **SimpleKYC** | Identity verification | `app/Lenders/Integrations/SimpleKyc/` |
| **AWS Bedrock** | AI insights | `app/Insights/` |
| **Glass Guide** | Vehicle valuation | `app/Data/GlassGuide/` |

## Testing Strategy

### Backend (Pest PHP)

```bash
# Run all tests
composer test

# Run specific test
composer test tests/Feature/Applications/CreateApplicationTest.php

# Parallel execution (faster)
composer ptest
```

**Test Organization**:
- `tests/Feature/` - Integration tests
- `tests/Unit/` - Unit tests
- `tests/Concerns/` - Test traits
- `tests/fixtures/saloon/` - HTTP mock fixtures

**Base Classes**:
- `TestCase` - Standard Laravel test case

### Frontend (Vitest)

```bash
bun run test:vitest
```

Tests located in `@nodifi/ui/src/tests/` and alongside components.

## Code Quality Standards

### TypeScript Standards

- **No `any` or `unknown` types**: Create proper interfaces
- **Explicit typing**: All functions must have return types
- **Generated types**: Use `@nodifi/types` for API contracts

### PHP Standards

- **PHPStan Level 5**: Static analysis baseline
- **Laravel Pint**: Code style enforcement
- **Pest syntax**: For all new tests (not PHPUnit style)
- **Readonly classes**: For Actions and DTOs
- **Strict types**: Declared in all PHP files

### ESLint Rules

- No `any` types (enforced)
- No unused imports (auto-removed)
- React hooks rules (enforced)
- Prettier integration (formatting)

## Common Issues & Solutions

### Issue: "eslint: command not found"
**Cause**: ESLint is in `@nodifi/eslint`, not globally installed

**Solution**: Verify `@nodifi/eslint: "*"` in package.json, then `bun install --linker=hoisted`

### Issue: Type errors after backend changes
**Cause**: TypeScript types not regenerated

**Solution**: `bun run generate` then restart TypeScript server

### Issue: Module resolution errors
**Cause**: Bun installed without hoisted linker

**Solution**:
```bash
rm -rf node_modules
bun install --linker=hoisted
```

## Key File Locations

| Purpose | Location |
|---------|----------|
| Backend app code | `app/` |
| Frontend apps | `resources/apps/` |
| Shared packages | `resources/packages/` |
| Database migrations | `database/migrations/` |
| Route definitions | `routes/` |
| Laravel config | `config/` |
| Tests | `tests/` |
| OpenAPI schemas | `schemas/` |
| Deployment | `deployment/` |

## Security Considerations

- **API Authentication**: Laravel Passport for API, Sanctum for SPA
- **Data Encryption**: Application-level encryption for sensitive data
- **CSRF Protection**: Required for state-changing operations
- **Rate Limiting**: API rate limiting (configurable per user)
- **CSP**: Content Security Policy via spatie/laravel-csp
- **Password Requirements**: 12+ chars, mixed case, numbers, symbols, HaveIBeenPwned check

## Performance Notes

- **Queue System**: Laravel Horizon for background jobs
- **Caching**: Redis for cache, sessions, queues
- **External API Caching**: 24-hour TTL for Glass Guide, Google Places, Equifax
- **React Query**: 1-minute stale time, disabled window refocus
- **Code Splitting**: Route-based lazy loading in frontend
- **Asset CDN**: Public S3 bucket for static assets

## Quick Reference Patterns

### Backend: Controller Pattern
```php
<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Feature;

use App\Actions\Feature\DoSomething;
use App\Data\Feature\FeatureData;
use App\Http\Controllers\Controller;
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

### Backend: Action Pattern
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

### Backend: FormRequest Pattern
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

### Backend: DTO Pattern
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

### Backend: Pest Test Pattern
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

### Frontend: React Query Hook Pattern
```typescript
import { clientApi } from '@nodifi/client-api';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';

// Query hook
export const useFeature = (id?: string) => {
  return useQuery<App.Data.Feature.FeatureData>({
    queryKey: ['features', id],
    queryFn: () => clientApi.get(`features/${id}`),
    enabled: !!id,
  });
};

// Mutation hook
export const useCreateFeature = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (data: CreateFeatureData) =>
      clientApi.post('features', data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['features'] });
    },
  });
};
```

### Frontend: Form Component Pattern
```typescript
import { zodResolver } from '@hookform/resolvers/zod';
import { Button, Stack, TextField } from '@mui/material';
import { Controller, useForm } from 'react-hook-form';
import { featureSchema, FeatureSchemaType } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const FeatureForm = () => {
  const { control, handleSubmit, formState: { errors, isValid } } = useForm<FeatureSchemaType>({
    resolver: zodResolver(featureSchema),
    mode: 'onChange',
  });

  return (
    <Stack spacing={2}>
      <FieldWrapper
        fieldId="name"
        label="Name"
        renderField={(error) => (
          <Controller
            control={control}
            name="name"
            render={({ field }) => (
              <TextField {...field} error={!!error} />
            )}
          />
        )}
      />
      <Button type="submit" disabled={!isValid}>Submit</Button>
    </Stack>
  );
};
```

## File Discovery Guide

### Finding Backend Code

| Looking for... | Search in... | Pattern |
|---------------|--------------|---------|
| API endpoint logic | `app/Http/Controllers/Api/` | Controller classes |
| Business logic | `app/Actions/` or `app/{Domain}/Actions/` | Action classes |
| Request validation | `app/Http/Requests/` | FormRequest classes |
| Data contracts | `app/Data/` or `app/{Domain}/Data/` | DTO classes |
| Database models | `app/Models/` | Eloquent models |
| Route definitions | `routes/api-v2.php` | v2 API routes |
| Route definitions | `routes/json-api.php` | JSON:API v1 routes |
| Enums | `app/Enums/` | Enum classes |
| Jobs | `app/Jobs/` | Queue job classes |
| Events | `app/Events/` | Event classes |
| Listeners | `app/Listeners/` | Event listeners |

### Finding Frontend Code

| Looking for... | Search in... | Pattern |
|---------------|--------------|---------|
| React components | `resources/packages/nodifi-ui/src/components/` | `.component.tsx` files |
| Custom hooks | `resources/packages/nodifi-ui/src/hooks/` | `use*.ts` files |
| Zod schemas | `resources/packages/nodifi-ui/src/schemas/` | Schema files |
| Generated types | `resources/packages/nodifi-types/src/` | `generated.d.ts`, `enums.ts` |
| App routes | `resources/apps/*/src/routes/` | Route definitions |
| App pages | `resources/apps/*/src/pages/` | `.page.tsx` files |
| Shared pages | `resources/packages/nodifi-pages/src/` | Page components |

### Finding Tests

| Test type | Location | Pattern |
|-----------|----------|---------|
| Backend feature tests | `tests/Feature/` | `*Test.php` |
| Backend unit tests | `tests/Unit/` | `*Test.php` |
| API contract tests | `tests/Feature/Api/Contracts/` | `*Test.php` |
| Frontend tests | `resources/packages/nodifi-ui/src/tests/` | `*.test.tsx` |

## Import Conventions

### Backend PHP Imports
```php
// Always include strict types
declare(strict_types=1);

// Standard import order:
// 1. App classes (alphabetical)
use App\Actions\Feature\DoSomething;
use App\Data\Feature\FeatureData;
use App\Enums\SomeEnum;
use App\Http\Controllers\Controller;
use App\Models\Feature;

// 2. Laravel/Framework classes
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

// 3. Third-party packages
use Spatie\LaravelData\Data;
```

### Frontend TypeScript Imports
```typescript
// Standard import order:
// 1. External libraries
import { zodResolver } from '@hookform/resolvers/zod';
import { Button, Stack, TextField } from '@mui/material';
import { useQuery } from '@tanstack/react-query';
import { useCallback } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

// 2. @nodifi packages
import { clientApi } from '@nodifi/client-api';
import { t } from '@nodifi/i18n';
import { SomeEnum } from '@nodifi/types';

// 3. Relative imports (../../)
import { useFeature } from '../../hooks';
import { featureSchema } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
```

## React Query Key Conventions

```typescript
// Standard query key patterns used in this codebase:
['applications']                           // List all applications
['applications', applicationId]            // Single application
['applications', applicationId, 'details'] // Application with expanded data
['applications', applicationId, 'notes']   // Application notes
['users', 'accessible-users']              // Accessible users list
['users', 'current']                       // Current user
['lenders']                                // All lenders
['features', featureId]                    // Single feature
```

## Common Gotchas

### Bun Package Management
```bash
# ALWAYS use hoisted linker - this is critical
bun install --linker=hoisted
bun add --linker=hoisted package-name

# If you get module resolution errors:
rm -rf node_modules && bun install --linker=hoisted
```

### Type Generation
```bash
# After ANY backend DTO changes, regenerate types:
bun run generate

# This updates:
# - resources/packages/nodifi-types/src/generated.d.ts
# - resources/packages/nodifi-types/src/enums.ts
```

### Test Base Classes
```php
// Use TenantedTestCase for most tests (provides actor resolution)
uses(TenantedTestCase::class);

// Available actors: 'user', 'admin', 'app-viewer', etc.
$this->actor = $this->resolveActor('user');
```

### API Authentication in Tests
```php
// Always use Passport for API tests
use Laravel\Passport\Passport;

beforeEach(function () {
    use function Pest\Laravel\actingAs;

    actingAs($this->actor = $this->resolveActor('user'));
});
```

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
// Backend: Use Rule::enum() for validation
'status' => ['required', Rule::enum(StatusEnum::class)]

// Backend: Use ->enum() on requests
$request->enum('status', StatusEnum::class)

// Frontend: Import from @nodifi/types
import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
```

### DTO TypeScript Attribute
```php
// Add #[TypeScript] attribute to DTOs that need frontend types
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class FeatureData extends Data { }
```

### Component File Naming
```
// Frontend components follow this pattern:
ComponentName.component.tsx  # React component
useHookName.ts               # Custom hook
schemaName.schema.ts         # Zod schema
```

## Useful Search Patterns

### Finding API Endpoints
```bash
# Find route definitions for a resource
grep -r "applications" routes/api-v2.php

# Find controller for specific functionality
grep -r "class.*Controller" app/Http/Controllers/Api/
```

### Finding Related Code
```bash
# Find all files related to a feature
find app -name "*Application*" -type f

# Find hooks for a domain
ls resources/packages/nodifi-ui/src/hooks/use*Application*.ts
```

### Finding Enums
```bash
# List all enums
ls app/Enums/

# Find enum usage
grep -r "ApplicationFormType" app/
``````
