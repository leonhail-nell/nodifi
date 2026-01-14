# API Endpoints Quick Reference

## v2 API Endpoints (routes/api-v2.php)

### Applications
| Method | Endpoint | Controller |
|--------|----------|------------|
| GET | `/api/v2/applications` | `GetApplicationsController` |
| POST | `/api/v2/applications` | `CreateApplicationController` |
| GET | `/api/v2/applications/{application}` | `GetApplicationController` |
| PATCH | `/api/v2/applications/{application}/archive` | `ArchiveApplicationController` |
| POST | `/api/v2/applications/{application}/duplicate` | `DuplicateApplicationController` |

### Application Forms
| Method | Endpoint | Controller Location |
|--------|----------|---------------------|
| GET/PATCH | `/api/v2/applications/{application}/enquiry` | `app/ApplicationForms/Enquiry/Controllers/` |
| GET/POST/PATCH/DELETE | `/api/v2/applications/{application}/people/*` | `app/ApplicationForms/People/Controllers/` |
| GET/POST/PATCH/DELETE | `/api/v2/applications/{application}/businesses/*` | `app/ApplicationForms/Businesses/Controllers/` |
| GET/POST/PATCH/DELETE | `/api/v2/applications/{application}/incomes/*` | `app/ApplicationForms/Incomes/Controllers/` |
| GET/POST/PATCH/DELETE | `/api/v2/applications/{application}/expenses/*` | `app/ApplicationForms/Expenses/Controllers/` |
| GET/POST/PATCH/DELETE | `/api/v2/applications/{application}/assets/*` | `app/ApplicationForms/AssetsAndLiabilities/Http/Controllers/` |
| GET/POST/PATCH/DELETE | `/api/v2/applications/{application}/liabilities/*` | `app/ApplicationForms/AssetsAndLiabilities/Http/Controllers/` |

### CRM
| Method | Endpoint | Controller Location |
|--------|----------|---------------------|
| GET/POST | `/api/v2/crm/individuals` | `app/Crm/Individuals/Http/Controllers/` |
| GET/PATCH | `/api/v2/crm/individuals/{individual}` | `app/Crm/Individuals/Http/Controllers/` |
| GET/POST | `/api/v2/crm/organisations` | `app/Crm/Organisations/Http/Controllers/` |
| GET/PATCH | `/api/v2/crm/organisations/{organisation}` | `app/Crm/Organisations/Http/Controllers/` |

### Equifax
| Method | Endpoint | Controller Location |
|--------|----------|---------------------|
| GET | `/api/v2/applications/{application}/equifax/reports` | `app/Equifax/Controllers/` |
| POST | `/api/v2/applications/{application}/equifax/apply` | `app/Equifax/Controllers/SubmitApplicationApplyController` |
| POST | `/api/v2/applications/{application}/equifax/ppsr` | `app/Equifax/Controllers/SubmitApplicationPpsrController` |

### Quotes
| Method | Endpoint | Controller Location |
|--------|----------|---------------------|
| GET | `/api/v2/applications/{application}/quotes` | `app/Enablement/Quotes/Http/Controllers/` |
| POST | `/api/v2/applications/{application}/quotes/run` | `app/Enablement/Quotes/Http/Controllers/` |

### Lender Submissions
| Method | Endpoint | Controller Location |
|--------|----------|---------------------|
| POST | `/api/v2/applications/{application}/submit/{lender}` | `app/Lenders/Integrations/{Lender}/` |

### Users & Groups
| Method | Endpoint | Controller |
|--------|----------|------------|
| GET | `/api/v2/users/current` | `CurrentUser` |
| GET | `/api/v2/users/accessible` | `AccessibleUsersController` |
| GET | `/api/v2/groups/accessible` | `AccessibleGroupsController` |

### Calculators
| Method | Endpoint | Controller Location |
|--------|----------|---------------------|
| POST | `/api/v2/calculators/bas` | `app/Calculators/BusinessActivityStatements/Controllers/` |
| POST | `/api/v2/calculators/serviceability` | `app/Actions/ServicingCalculator/` |
| POST | `/api/v2/calculators/wale` | `app/Calculators/WALE/Controllers/` |

## Route Parameter Conventions

| Parameter | Format | Example |
|-----------|--------|---------|
| `{application}` | GUID | `550e8400-e29b-41d4-a716-446655440000` |
| `{individual}` | SNOWFLAKE | `270502249084252160` |
| `{organisation}` | SNOWFLAKE | `270502249084252160` |
| `{lender}` | Slug | `pepper`, `plenti`, `westpac` |

## Route Name Patterns

```php
// v2 API routes use this naming convention:
route('api.v2.{resource}.{action}')

// Examples:
route('api.v2.applications.index')           // GET /api/v2/applications
route('api.v2.applications.store')           // POST /api/v2/applications
route('api.v2.applications.show', $app)      // GET /api/v2/applications/{app}
route('api.v2.applications.archive', $app)   // PATCH /api/v2/applications/{app}/archive
```

## Authentication Middleware

| Middleware | Purpose |
|------------|---------|
| `auth:api` | Passport token authentication |
| `auth:sanctum` | Sanctum SPA authentication |
| `verified` | Email verified users only |
| `2fa` | Two-factor authentication required |
