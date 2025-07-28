# Copilot Instructions for Nodifi Data

## Architecture Overview

This is a **multi-tenant Laravel 11** financial services platform with **domain-based tenancy** using `stancl/tenancy`. Each tenant gets its own database prefixed with `tenant_` and isolated encryption keys. The system serves multiple frontend applications through **Inertia.js with React** and **Turbo monorepo** structure.

### Core Components

- **Backend**: Laravel 11 with JSON API, Passport OAuth, Nova admin, multi-tenancy
- **Frontend**: Bun/Turbo monorepo with React apps in `resources/apps/*`
- **Databases**: Central + per-tenant MySQL databases
- **Key Platforms**: Asset Finance Exchange (AFX), Introducer Portal, Customer Portal, Nodifi Portal

## Multi-Tenancy Patterns

### Tenant Structure

```php
// Each tenant has isolated database and encryption
$tenant = Tenant::create(['name' => 'client-name']);
$tenant->createDomain(['domain' => 'client.nodifi.local']);
```

### Critical Commands

````bash
# Tenant database operations
php artisan tenants:migrate
php artisan tenants:seed --class=PlatformSeeder  # Seeder class is a fully qualified class name

# Central database operations
php artisan migrate

### Testing Commands
```bash
# Backend Testing
composer test                             # Run all PHPUnit tests
composer test tests/Feature/UserTest.php  # Run specific test file
composer ptest                            # Parallel tests (faster, excludes Central group)
php artisan test:reset-parallel           # Clean up parallel test tenant databases

# Frontend Testing
bun run test:vitest                       # Run Vitest test suite
bun run test:vitest --watch               # Watch mode for frontend tests
````

### Code Quality & Development Tools

```bash
# Code Style & Analysis
composer check-style                      # Check code style with Laravel Pint
composer fix-style                        # Auto-fix code style issues
composer stan                             # Run PHPStan static analysis
composer stan-baseline                    # Update PHPStan baseline (after fixing issues)
composer helpers                          # Generate IDE helpers for tenant models and relationships

# Type Generation & Frontend
bun run generate                          # Generate TypeScript definitions from Laravel
php artisan app:generate-typescript       # Generate Laravel models → TS types
bun run lint                              # Lint all frontend code
```

### Application Development

```bash
# Start Development Servers
bun run app:inertia                       # Main Inertia.js application
bun run app:asset-finance-exchange        # AFX platform
bun run app:introducer-portal             # Introducer management portal
bun run app:customer-portal               # Customer-facing portal
bun run app:nodifi-portal                 # Internal Nodifi admin portal

# Build & Deploy
bun run build                             # Build all applications for production
bun run build @nodifi/[app-name]          # Build specific application
```

## Key Conventions

### Backend Architecture

- Action based controllers which contain minimal business logic
- Business logic is grouped by feature in `app/`
- Use FormRequest objects for validation
- Controllers should return Laravel Data DTOs for consistent API responses

### Backend Code Organization

**Feature-based namespacing** - We organize code by feature rather than function:

```
app/
  Calculators/
    Http/Controllers/          # Laravel controller classes
    Http/Requests/            # Laravel request classes
    Actions/                  # Invokeable actions
    Data/                     # DTOs
    Enums/                    # Enums
    Connectors/               # API connectors
    SaloonRequests/           # API requests
```

### Frontend Architecture

- Workspaces: `resources/apps/*` (React apps), `resources/packages/*` (shared libs)
- Each app has own `package.json` with `@nodifi/` scoped packages
- Shared UI components in `@nodifi/ui` package
- Type generation: `bun run generate`
- Custom hooks are defined using react query
- Backend generated types should be used to ensure a consistent API contract

### TypeScript Integration

Always add TypeScript annotations to Data DTOs for frontend type safety:

```php
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class UserResponse extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public ?string $avatar,
        public UserRole $role,          # Enums automatically converted
        public array $permissions,      # Arrays preserved
    ) {}
}

// Generated TypeScript (automatic):
export interface UserResponse {
    id: number;
    name: string;
    email: string;
    avatar: string | null;
    role: UserRole;
    permissions: string[];
}
```
