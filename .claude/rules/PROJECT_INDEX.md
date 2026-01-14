# Nodifi Data Project Index

This index helps Claude Code quickly locate code without extensive searching.

## Domain Directory Map

### Core Business Domains (app/)

| Domain | Path | Purpose |
|--------|------|---------|
| **ApplicationForms** | `app/ApplicationForms/` | Loan application form management |
| **Lenders** | `app/Lenders/` | Lender integrations and APIs |
| **Crm** | `app/Crm/` | Customer relationship management |
| **Equifax** | `app/Equifax/` | Credit bureau integration |
| **Salesforce** | `app/Salesforce/` | Salesforce CRM sync |
| **MyCRM** | `app/MyCRM/` | MyCRM broker integration |
| **Box** | `app/Box/` | Document storage & e-signatures |
| **Insights** | `app/Insights/` | AWS Bedrock AI features |
| **Calculators** | `app/Calculators/` | Financial calculators |
| **BankStatements** | `app/BankStatements/` | Bank statement analysis |
| **DocumentCollection** | `app/DocumentCollection/` | Document gathering workflows |
| **Enablement** | `app/Enablement/` | Lender enablement features |

### ApplicationForms Subdomains

| Subdomain | Path | Purpose |
|-----------|------|---------|
| People | `app/ApplicationForms/People/` | Applicant management |
| Businesses | `app/ApplicationForms/Businesses/` | Business entity management |
| CreditPapers | `app/ApplicationForms/CreditPapers/` | Credit documentation |
| Enquiry | `app/ApplicationForms/Enquiry/` | Initial enquiry handling |
| Incomes | `app/ApplicationForms/Incomes/` | Income verification |
| Expenses | `app/ApplicationForms/Expenses/` | Expense tracking |
| AssetsAndLiabilities | `app/ApplicationForms/AssetsAndLiabilities/` | Financial position |
| References | `app/ApplicationForms/References/` | Reference management |
| RoleTree | `app/ApplicationForms/RoleTree/` | Applicant roles/relationships |
| CommercialScenarios | `app/ApplicationForms/CommercialScenarios/` | Commercial lending scenarios |
| Feasibility | `app/ApplicationForms/Feasibility/` | Loan feasibility analysis |
| PreferencesAndPriorities | `app/ApplicationForms/PreferencesAndPriorities/` | Customer preferences |

### Lender Integrations

| Lender | Path | Type |
|--------|------|------|
| Pepper | `app/Lenders/Integrations/Pepper/` | Consumer/Commercial |
| Plenti | `app/Lenders/Integrations/Plenti/` | Consumer |
| SocietyOne | `app/Lenders/Integrations/SocietyOne/` | Consumer |
| NowFinance | `app/Lenders/Integrations/NowFinance/` | Consumer |
| Westpac | `app/Lenders/Integrations/Westpac/` | Commercial |
| Macquarie | `app/Lenders/Integrations/Macquarie/` | Commercial |
| Wisr | `app/Lenders/Integrations/Wisr/` | Consumer |
| FinanceOne | `app/Lenders/Integrations/FinanceOne/` | Consumer |
| Money3 | `app/Lenders/Integrations/Money3/` | Consumer |
| Morris | `app/Lenders/Integrations/Morris/` | Consumer |
| MoneyPlace | `app/Lenders/Integrations/MoneyPlace/` | Consumer |
| SimpleKyc | `app/Lenders/Integrations/SimpleKyc/` | Identity verification |

## Key Model Locations

### Application Models (app/Models/Application/)

| Model | File | Purpose |
|-------|------|---------|
| Application | `Application.php` | Core loan application |
| Loan | `Loan.php` | Loan details |
| Person | `Person.php` | Individual applicant |
| Business | `Business.php` | Business entity |
| Address | `Address.php` | Address records |
| Income | `Income.php` | Income records |
| Expense | `Expense.php` | Expense records |
| Asset | `Asset.php` | Asset records |
| Liability | `Liability.php` | Liability records |
| Quote | `Quote.php` | Lender quotes |
| Bid | `Bid.php` | Application bids |
| BidLender | `BidLender.php` | Lender for bid |

### Core Models (app/Models/)

| Model | File | Purpose |
|-------|------|---------|
| User | `../User.php` | User accounts |
| Group | `Group.php` | User groups/teams |
| Lender | `Lender.php` | Lender configuration |
| Connector | `Connector.php` | API connectors |
| Theme | `Theme.php` | Portal themes |

## API Route Files

| File | URL Prefix | Purpose |
|------|------------|---------|
| `routes/api-v2.php` | `/api/v2/` | REST API v2 (primary) |
| `routes/json-api.php` | `/api/v1/` | JSON:API v1 (legacy) |
| `routes/external-api.php` | `/external/` | External partner APIs |
| `routes/web.php` | `/` | Web routes |
| `routes/inertia.php` | `/` | Inertia.js routes |

## Frontend Package Map

### Applications (resources/apps/)

| App | Package Name | Port | Purpose |
|-----|--------------|------|---------|
| customer-portal | `@nodifi/customer-portal` | 3000 | Customer-facing portal |
| introducer-portal | `@nodifi/introducer-portal` | 3001 | Broker/referrer portal |
| nodifi-portal | `@nodifi/nodifi-portal` | 3002 | Internal admin portal |
| asset-finance-exchange | `@nodifi/asset-finance-exchange` | 3003 | AFX marketplace |

### Shared Packages (resources/packages/)

| Package | Path | Purpose |
|---------|------|---------|
| @nodifi/ui | `nodifi-ui/` | Component library (842 components) |
| @nodifi/types | `nodifi-types/` | Generated TypeScript types |
| @nodifi/client-api | `nodifi-client-api/` | Axios HTTP client |
| @nodifi/auth | `nodifi-auth/` | Authentication utilities |
| @nodifi/loaders | `nodifi-loaders/` | React Router loaders |
| @nodifi/paths | `nodifi-paths/` | Type-safe route paths |
| @nodifi/pages | `nodifi-pages/` | Shared page components |
| @nodifi/utils | `nodifi-utils/` | Utility functions |
| @nodifi/i18n | `nodifi-i18n/` | Internationalization |
| @nodifi/insights | `nodifi-insights/` | AI insights components |

## Enum Locations

### Application Enums (app/Enums/Applications/)

| Enum | Purpose |
|------|---------|
| `ApplicationFormType` | Individual, Business, Commercial |
| `ProductType` | Consumer Asset, Personal Loan, etc. |
| `ListStatus` | Application list statuses |
| `RoleType` | Applicant roles |

### Quote Enums (app/Enums/Quote/)

| Enum | Purpose |
|------|---------|
| `AssetType` | Vehicle, Equipment, etc. |
| `DocType` | Full doc, Low doc, etc. |
| `BrokerageMethod` | Brokerage calculation methods |

### Common Enums (app/Enums/)

| Enum | Purpose |
|------|---------|
| `LenderSlug` | Lender identifiers |
| `Platform` | Portal platform identifiers |
| `AuState` | Australian states |

## Component Directories (nodifi-ui/src/components/)

| Directory | Purpose | Example Components |
|-----------|---------|-------------------|
| Applications/ | Application-related | ApplicationHeader, CreateApplicationForm |
| Forms/ | Form components | FieldWrapper, ToggleButtonField |
| Tables/ | Data tables | DataGrid, PaginatedTable |
| ConsumerAsset/ | Consumer asset forms | VehicleDetails, LoanDetails |
| CommercialLending/ | Commercial forms | FacilityForm, SecurityForm |
| Crm/ | CRM components | IndividualCard, OrganisationForm |
| Quotes/ | Quote components | QuoteTable, QuoteDetails |
| Documents/ | Document components | DocumentList, UploadDialog |
| Insights/ | AI insights | InsightCard, InsightPanel |

## Hook Categories (nodifi-ui/src/hooks/)

| Category | Pattern | Examples |
|----------|---------|----------|
| Application hooks | `useApplication*` | useApplication, useApplications, useCreateApplication |
| User hooks | `useUser*`, `useCurrent*` | useCurrentUser, useAccessibleUsers |
| Form hooks | `use*Form` | useBusinessActivityStatementForm |
| Data fetching | `useGet*` | useGetIndividual, useGetGroups |
| Mutations | `useCreate*`, `useUpdate*` | useCreateIndividual, useUpdateOrganisation |
| UI utilities | `use*` | useDebounce, useModal, useStepper |

## Test Fixtures

| Location | Purpose |
|----------|---------|
| `tests/fixtures/saloon/` | HTTP mock fixtures for API tests |
| `tests/Concerns/` | Shared test traits |
| `database/factories/` | Model factories |
| `database/seeders/` | Database seeders |

## Configuration Files

| File | Purpose |
|------|---------|
| `config/database.php` | Database connections (central, quotes, knowledge, soql) |
| `config/auth.php` | Authentication configuration |
| `config/horizon.php` | Queue processing configuration |
| `config/lenders.php` | Lender configuration |
| `config/passport.php` | OAuth configuration |
