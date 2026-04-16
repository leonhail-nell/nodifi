# Backend Architecture

PHP 8.5 / Laravel 13 backend conventions for the Nodifi Data Platform.

## Domain-Driven Organisation

- Feature-based `app/` layout. Domain directories (e.g. `ApplicationForms/`, `Lenders/`) contain their own `Actions/`, `Data/`, `Enums/` subdirectories
- Global shared code lives in top-level `Actions/`, `Data/`, `Enums/`, `Models/`, `Http/`, `Jobs/`, `Events/`, `Listeners/`
- External integrations: `Salesforce/`, `MyCRM/`, `Box/`, `Equifax/`, `Insights/`

## Key Patterns

## API Layer

| API          | Route File                | URL Pattern            | Package        |
| ------------ | ------------------------- | ---------------------- | -------------- |
| **REST v2**  | `routes/api-v2.php`       | `/api/v2/{resource}`   | Native Laravel |
| **External** | `routes/external-api.php` | `/external/{resource}` | Public APIs    |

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

## PHP Code Quality Standards

- **PHPStan Level 5**: Static analysis baseline
- **Laravel Pint**: Code style enforcement
- **Strict types**: Declared in all PHP files

## Quick Reference Patterns

### Controller Pattern

- Always return a Spatie Laravel Data DTO from controller methods (e.g. `return FeatureData::from(...)`)
- Do **not** add explicit return types to controller methods
- Use `$request->authenticatedUser()` not `Auth::user()` or `auth()->id()`

### Action Pattern

- Single-purpose classes with an `__invoke()` method
- Accept a DTO or validated data, return a model or result
- Place in `app/Actions/` or domain-specific `Actions/` directories
- **Prefer HTTP-agnostic**: no `abort()`, no `ValidationException`, no HTTP responses
- Should have explicit return types

### Domain Conventions

- Pass models into actions, not raw IDs
- Use `Money` value object for dollar values; use `Money::makeWhen()` for nullable monetary values
- **Must use enums** instead of magic strings
- Enum cases should be **PascalCase**
- Use `Relation::getMorphAlias()` not hardcoded morph strings

### FormRequest Pattern

- Each form request rule array item must be on its own line:
    ```php
    'field' => [
        'required',
        'string',
    ],
    ```
- Prefer `Illuminate\Validation\Rule::` methods over string-based rules where available (e.g. `Rule::enum()`, `Rule::exists()`, `Rule::unique()`, `Rule::in()`)
- Prefer typed request helpers when retrieving validated input: `$request->enum()`, `$request->boolean()`, `$request->integer()`, `$request->float()`, `$request->date()`, `$request->string()`
- **Security**: all `Rule::exists()` for CRM entities must scope to `owning_broker_group_id` to prevent cross-tenant access

### DTO Pattern

- Extend `Spatie\LaravelData\Data`, mark the class `final`
- Use promoted constructor properties with explicit types
- Place in `app/Data/` or domain-specific `Data/` directories
- Simple DTOs that don't need transformation/validation — use `final readonly class` without extending Laravel Data
- Prefer explicit `fromFoo()` factory methods (e.g. `fromModel()`, `fromRequest()`) over Laravel Data's magic casting/creation

### Eloquent Idioms

- Use `firstOrFail()` instead of manual null checks + `abort(404)`
- Use `firstOrCreate()` / `syncWithoutDetaching()` instead of check-then-create
- Use `->latest()` not `->orderByDesc('created_at')`
- Use `filled()` helper for null/empty checks
- Use `$model->loadMissing()` not `$model->load()` when relations may already be loaded
- Use `decimal:2` cast for monetary model fields

### Migration Conventions

- **Never write `down()` methods** — forward-only migrations
- Don't use migrations for data corrections — seeders run on every deploy
- Use `timestampsTz()` for timezone-aware timestamps
- Column types should match constraints
- Foreign keys should cascade on delete for dependent-only records

## TypeScript Type Generation

- Add `#[TypeScript]` attribute to DTOs that need frontend types
- Enums also need `#[TypeScriptTransformer(AsConstEnumTransformer::class)]` alongside `#[TypeScript]`
- Run `bun run generate` after any DTO or enum changes to regenerate types
