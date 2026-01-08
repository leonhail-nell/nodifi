# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Development Commands

### Backend Commands
```bash
# Testing
composer test                             # Run full PHPUnit test suite
composer test tests/Feature/MyTest.php    # Run specific test file
composer ptest                            # Parallel tests (faster, excludes Central group)

# Code Quality
composer check-style                      # Check code style with Laravel Pint
composer fix-style                        # Auto-fix code style issues
composer stan                             # Run PHPStan static analysis
composer helpers                          # Generate IDE helpers for tenant models
```

### Frontend Commands

**CRITICAL**: This project requires the **hoisted linker** for all Bun operations.

```bash
# Development
bun install --linker=hoisted              # Install all workspace dependencies (MUST use --linker=hoisted)
bun run generate                          # Generate TypeScript definitions from Laravel
bun run build                             # Build all applications for production

# Application Development Servers
bun run app:inertia                       # Main Inertia.js application (Nodifi main app)
bun run app:asset-finance-exchange        # Asset Finance Exchange (AFX) portal
bun run app:introducer-portal             # Introducer/broker portal
bun run app:customer-portal               # Customer-facing portal
bun run app:nodifi-portal                 # Internal Nodifi admin portal

# Testing & Quality
bun run test:vitest                       # Run Vitest test suite
bun run lint                              # Lint all frontend code
bun run typecheck                         # TypeScript type checking
```

### Multi-Tenant Commands
```bash
# Tenant Management
php artisan tenants:migrate               # Migrate all tenant databases
php artisan tenants:seed                  # Seed all tenant databases
php artisan tenants:seed --class=DatabaseSeedersMySeeder  # Seed with specific seeder

# Central Database
php artisan migrate                       # Migrate central database
php artisan db:seed                       # Seed central database
```

## Architecture Overview

This is a **multi-tenant Laravel 11 financial services platform** using domain-based tenancy (`stancl/tenancy`). The system serves as a finance broker platform connecting brokers, customers, and 20+ lending institutions.

### Core Architecture
- **Multi-tenancy**: Each tenant has isolated database (`tenant_{id}`) and encryption keys
- **Domains**: Tenants can have custom domains for white-label solutions
- **Monorepo Frontend**: Bun/Turbo workspace with React applications in `resources/apps/*`
- **API-First**: JSON:API v1 and RESTful v2 APIs with TypeScript type generation

### Monorepo Tooling Architecture

This project uses a **Turborepo monorepo** with shared tooling packages. Understanding this architecture is critical for debugging and development.

#### Shared Tooling Packages (`resources/packages/`)

**IMPORTANT**: Development tools (ESLint, TypeScript config, etc.) are NOT installed globally or in the root `node_modules`. They are installed as shared packages that all apps consume:

- **@nodifi/eslint**: Shared ESLint configuration and dependencies
  - Contains `eslint`, plugins, and all linting dependencies
  - All apps reference this package via `"@nodifi/eslint": "*"`
  - **Why you won't find `eslint` in PATH**: It's only in this package's node_modules

- **@nodifi/tsconfig**: Shared TypeScript configurations
  - Base configs that all apps and packages extend
  - Includes `base.json`, `package-library.json`, etc.

- **@nodifi/types**: Shared TypeScript type definitions
  - Auto-generated from Laravel backend via `bun run generate`
  - Contains all API response types, enums, and shared interfaces

#### How Turbo Orchestrates Commands

Commands like `bun run lint` or `bun run typecheck` use **Turbo** to run tasks across all packages in parallel:

```bash
# This command:
bun run lint

# Actually runs (via Turbo):
# - @nodifi/asset-finance-exchange:lint
# - @nodifi/customer-portal:lint
# - @nodifi/introducer-portal:lint
# - @nodifi/nodifi-portal:lint
# - @nodifi/ui:lint
# - @nodifi/pages:lint
# ... and all other packages with a "lint" script
```

**Each package's lint script** references ESLint from `@nodifi/eslint`:
```json
{
  "scripts": {
    "lint": "eslint . --ext ts,tsx --report-unused-disable-directives --max-warnings 0"
  },
  "devDependencies": {
    "@nodifi/eslint": "*"  // References the shared package
  }
}
```

#### Debugging "Command Not Found" Errors

**If you see `eslint: command not found` or similar errors:**

❌ **WRONG**: "ESLint is not installed"
✅ **RIGHT**: "ESLint IS installed in `@nodifi/eslint` package, this is a PATH or package resolution issue"

**Common causes:**
1. Package references broken (check `package.json` has `"@nodifi/eslint": "*"`)
2. Dependencies not installed (run `bun install`)
3. Turbo cache issue (run `turbo daemon clean`)

**Verification:**
```bash
# Check if ESLint exists in the shared package
ls resources/packages/nodifi-eslint/node_modules/.bin/eslint

# Check if a package correctly references it
cat resources/apps/customer-portal/package.json | grep eslint
```

#### Other Shared Packages

Beyond tooling, the monorepo includes shared business logic packages:
- **@nodifi/ui**: Shared React components (Material-UI based)
- **@nodifi/auth**: Authentication components and utilities
- **@nodifi/client-api**: API client and request utilities
- **@nodifi/loaders**: React Router data loaders
- **@nodifi/pages**: Shared page components
- **@nodifi/utils**: Utility functions
- **@nodifi/i18n**: Internationalization
- **@nodifi/datadog**: Datadog RUM integration
- **@nodifi/paths**: Route path definitions
- **@nodifi/insights**: AI insights components

### Bun Package Manager Configuration

**CRITICAL REQUIREMENT**: This project MUST use Bun's **hoisted linker** for all package operations.

#### Why Hoisted Linker is Required

The monorepo architecture relies on hoisted dependencies to ensure shared packages can access their dependencies correctly. Without `--linker=hoisted`, package resolution will fail and TypeScript will not be able to find type definitions.

#### Commands That MUST Use --linker=hoisted

```bash
# ✅ CORRECT
bun install --linker=hoisted
bun add --linker=hoisted package-name
bun add --linker=hoisted -D dev-package
bun update --linker=hoisted package-name
bun remove --linker=hoisted package-name

# ❌ WRONG - Will break the monorepo
bun install
bun add package-name
bun update package-name
```

#### Fixing Installations Done Without Hoisted Linker

If you accidentally run `bun install` or `bun add` without `--linker=hoisted`:

# 2. Reinstall with correct linker
`bun install --linker=hoisted`

#### Every Package Operation Needs --linker=hoisted

This applies to:
- Root package operations: `bun add --linker=hoisted package-name`
- App-specific operations: `cd resources/apps/customer-portal && bun add --linker=hoisted package-name`
- Package-specific operations: `cd resources/packages/nodifi-ui && bun add --linker=hoisted package-name`

**ALWAYS use `--linker=hoisted` for ANY Bun package operation in this project.**

### Key Business Domains

#### Applications (`app/ApplicationForms/`)
- **Core Entity**: `Application` - loan/finance applications
- **Supporting Models**: `Person`, `Business`, `Loan`, `Asset`, `Income`, `Expense`, `Liability`
- **Workflow**: Draft → Submit to Lenders → Settlement
- **Document Generation**: Automated compliance documents via PDF generation

#### Lender Integration (`app/Lenders/`)
- **20+ Lender APIs**: Pepper, Plenti, SocietyOne, NowFinance, MoneyPlace, Macquarie, etc.
- **Standardized Interface**: `SubmitsApplications` contract for consistent lender communication
- **Quote Engine**: Real-time rate quotes and serviceability calculations
- **Submission Tracking**: Application status across multiple lenders

#### CRM Integrations (`app/Salesforce/`, `app/MyCRM/`)
- **Salesforce**: Lead management and opportunity tracking
- **MyCRM**: Broker management system integration
- **Bi-directional Sync**: Applications, leads, and customer data

### Frontend Applications

#### Main Applications (`resources/apps/`)
- **nodifi-inertia**: Primary Laravel Inertia.js application with Vue.js
- **asset-finance-exchange**: AFX portal (React)
- **customer-portal**: Customer application interface (React)
- **introducer-portal**: Broker/referrer interface (React)
- **nodifi-portal**: Internal admin interface (React)

#### Shared Packages (`resources/packages/`)
See the "Monorepo Tooling Architecture" section above for comprehensive details on shared packages.

Key packages:
- **@nodifi/ui**: Shared React component library
- **@nodifi/types**: TypeScript type definitions
- **@nodifi/utils**: Utility functions
- **@nodifi/eslint**: Shared ESLint configuration
- **@nodifi/tsconfig**: Shared TypeScript configurations

## Development Patterns

### Backend Conventions

#### Action Pattern
Business logic is organized into single-purpose Action classes:
```php
// app/Actions/Applications/CreateApplication.php
class CreateApplication
{
    public function __invoke(CreateApplicationRequest $request): ApplicationData
    {
        // Single responsibility: create application
    }
}
```

#### Data Transfer Objects
Use Spatie Laravel Data for type-safe API responses:
```php
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]  // Automatically generates TypeScript types
class ApplicationData extends Data
{
    public function __construct(
        public int $id,
        public string $status,
        public PersonData $applicant,
        public ?LoanData $loan,
    ) {}
}
```

#### Feature-Based Organization
Code is organized by business feature rather than technical function:
```
app/
  Applications/
    Actions/           # Business logic
    Http/             # Controllers, Requests, Resources
    Data/             # DTOs
    Models/           # Eloquent models
    Events/           # Domain events
```

### Frontend Conventions

#### TypeScript Integration
- Always run `bun run generate` after backend changes to update types
- Use generated types from Laravel Data DTOs for type safety
- Frontend types are automatically generated from PHP classes with `#[TypeScript]` attribute

#### React Query Pattern
Use React Query for all API interactions:
```typescript
import { useQuery } from '@tanstack/react-query';
import { ApplicationData } from '@nodifi/types';

const useApplication = (id: number) => {
  return useQuery<ApplicationData>({
    queryKey: ['application', id],
    queryFn: () => api.get(`/applications/${id}`),
  });
};
```

#### Component Structure
- Shared components go in `@nodifi/ui` package
- App-specific components in `src/components/`
- Use Material-UI as the base design system

### Database Patterns

#### Multi-Tenant Models
All tenant-scoped models should extend the base tenant model:
```php
use Stancl\Tenancy\Database\Models\Tenant;

class Application extends Model
{
    // Automatically tenant-scoped
    protected $connection = 'tenant';
}
```

#### Central vs Tenant Data
- **Central Database**: Tenants, lenders, global configuration, user management
- **Tenant Database**: Applications, customers, tenant-specific data
- **Quotes Database**: Lender rate tables and algorithms (shared across tenants)

## External Integrations

### Required Services
- **Box API**: Document storage and e-signature (Box Sign)
- **Salesforce**: CRM integration for lead management
- **Equifax**: Credit bureau checks
- **SimpleKYC**: Know Your Customer verification
- **AWS Bedrock**: AI insights and recommendations

### Environment Setup
Key environment variables for local development:
```bash
# Multi-tenant domains (add to .env)
SANCTUM_STATEFUL_DOMAINS=*.asset-finance-exchange.test,*.introducer.test,*.customer.test,*.nodifi-inertia.test

# Platform URLs
APP_AUTH_URL=https://nodifi.nodifi-inertia.test
APP_API_URL=https://nodifi.nodifi-inertia.test/api/v2

# Tenant database configuration
APP_TENANT_ID=1  # Set to your app tenant ID
```

## Testing Strategy

### Backend Testing
- **Test framework**: We use Pest for tests being added to the codebase (not PHPUnit style)
- **Feature Tests**: Test complete workflows (application creation, lender submission)
- **Unit Tests**: Test individual components and services
- **Parallel Testing**: Use `composer ptest` for faster test execution
- **Tenant Isolation**: Tests create isolated tenant databases

### Frontend Testing
- **Component Tests**: Cypress for component testing
- **Unit Tests**: Vitest for utility functions and hooks
- **Integration Tests**: Test API integration with React Query

## Common Workflows

### Adding a New Lender
1. Create lender configuration in central database
2. Implement `SubmitsApplications` contract in `app/Lenders/`
3. Add rate tables to quotes database
4. Create API connector using Saloon HTTP client
5. Add tests for submission and quote retrieval

### Creating a New Application Type
1. Extend base `Application` model with type-specific fields
2. Create corresponding Laravel Data DTOs with `#[TypeScript]`
3. Run `bun run generate` to update frontend types
4. Implement frontend forms using generated types
5. Add validation rules and business logic

### Multi-Tenant Feature Development
1. Ensure all models use tenant database connection
2. Test with multiple tenants to verify isolation
3. Consider tenant-specific configuration needs
4. Verify proper domain routing and authentication

### Other backend considerations
1. To ensure consistent style, ensure that `composer fix-style` is run when you make changes. There is no need to run `composer check-style` first.
2. To avoid introducing type violations, ensure that `composer stan` is run to identify any gaps and resolve them

## Security Considerations

- **Tenant Isolation**: Always verify tenant-scoped queries
- **API Authentication**: Use Laravel Passport for API access
- **Data Encryption**: Sensitive data is encrypted per tenant
- **CSRF Protection**: Required for all state-changing operations
- **Rate Limiting**: Per-tenant API rate limiting implemented

## TypeScript Standards

- **No `any` or `unknown` Types**: Never use `any` or `unknown` types in the codebase
- **Explicit Typing**: Create proper interfaces and types for all data structures
- **Type Safety**: All code must compile without type assertions or suppressions

## Performance Notes

- **Queue System**: Use Laravel Horizon for background job processing
- **Caching**: Tenant-scoped caching with Redis
- **Database Optimization**: Proper indexing for multi-tenant queries
- **Asset Building**: Vite for optimized frontend builds
