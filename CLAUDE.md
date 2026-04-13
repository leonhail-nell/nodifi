# Nodifi Data Platform

Finance broker platform connecting brokers, customers, and 20+ lending institutions. **Backend**: PHP 8.5, Laravel 13, MySQL (multi-database), Redis. **Frontend**: React 18, TypeScript 5.8, Material-UI 7, Vite 7, Bun 1.3.0.

## Development Commands

### Backend

```bash
composer test # Run full Pest test suite
composer test tests/Feature/MyTest.php # Run specific test file
composer ptest # Parallel tests (faster)
composer check-style # Check code style (Laravel Pint)
composer fix-style # Auto-fix code style
composer stan # PHPStan static analysis
composer helpers # Generate IDE helpers
php artisan migrate # Run migrations
php artisan db:seed # Seed database
```

### Frontend

**CRITICAL**: Always use `--linker=hoisted` for ALL Bun operations.

```bash
bun install --linker=hoisted # Install dependencies
bun run generate # Generate TypeScript types from Laravel DTOs
bun run app:customer-portal # Dev server: customer portal
bun run app:introducer-portal # Dev server: introducer portal
bun run app:nodifi-portal # Dev server: nodifi portal
bun run app:asset-finance-exchange # Dev server: AFX portal
bun run lint # Lint all packages
bun run typecheck # TypeScript type checking
bun run test:vitest # Run Vitest test suite
bun run build # Build all applications
```

## Architecture Overview

**Frontend** (React 18 + TypeScript + Vite 7): 4 portal apps (Customer, Introducer, Nodifi, AFX) built on shared packages (`@nodifi/*`: ui, auth, client-api, types, utils, paths, loaders).

**Backend** (Laravel 13 + PHP 8.4): API layer (JSON:API v1, RESTful v2, External API) serving business domains (ApplicationForms, Lenders, Quotes, Documents, CRM, Insights).

**Data Layer**: 3 MySQL databases - `default` (users, applications, lenders, config), `quotes` (rate tables, quote algorithms), `knowledge` (AWS Bedrock AI training data).

## Key File Locations

- Backend app code: `app/`
- Frontend apps: `resources/apps/`
- Shared packages: `resources/packages/`
- Database migrations: `database/migrations/`
- Route definitions: `routes/`
- Laravel config: `config/`
- Tests: `tests/`
- OpenAPI schemas: `schemas/`

## Code Style

**CRITICAL**: Only run `composer fix-style` (or `vendor/bin/pint`) **after all changes to a file are complete**. Running Pint mid-edit will remove any `use` imports that are not yet referenced in the file, silently discarding them.

## Language and Locale Standards

**CRITICAL**: Use **Australian English** everywhere (code, comments, UI text, tests). E.g. authorised, organisation, colour, behaviour, centre - never the American spelling.
