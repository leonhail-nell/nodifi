```
$$\   $$\                 $$\ $$\  $$$$$$\  $$\       $$$$$$$\             $$\
$$$\  $$ |                $$ |\__|$$  __$$\ \__|      $$  __$$\            $$ |
$$$$\ $$ | $$$$$$\   $$$$$$$ |$$\ $$ /  \__|$$\       $$ |  $$ | $$$$$$\ $$$$$$\    $$$$$$\
$$ $$\$$ |$$  __$$\ $$  __$$ |$$ |$$$$\     $$ |      $$ |  $$ | \____$$\\_$$  _|   \____$$\
$$ \$$$$ |$$ /  $$ |$$ /  $$ |$$ |$$  _|    $$ |      $$ |  $$ | $$$$$$$ | $$ |     $$$$$$$ |
$$ |\$$$ |$$ |  $$ |$$ |  $$ |$$ |$$ |      $$ |      $$ |  $$ |$$  __$$ | $$ |$$\ $$  __$$ |
$$ | \$$ |\$$$$$$  |\$$$$$$$ |$$ |$$ |      $$ |      $$$$$$$  |\$$$$$$$ | \$$$$  |\$$$$$$$ |
\__|  \__| \______/  \_______|\__|\__|      \__|      \_______/  \_______|  \____/  \_______|
```

# Getting Started

## About

The Nodifi Codebase

### Prerequisites

- [Node.js](https://nodejs.org/en/) - Javascript runtime
- [Yarn](https://yarnpkg.com/en/) - Dependency management
- [Composer](https://getcomposer.org/) - Dependency management
- [PHP](https://www.php.net/) - PHP Runtime
- [MySQL](https://www.mysql.com/) - Database
- [Arbor](https://github.com/artisanexperiences/arbor) - **Optional** Git worktree manager for parallel feature development

### Suggested Environment

- [NVM](https://github.com/nvm-sh/nvm) - Node Verision Manager
    - Note, if you are using Herd, this will be included already and handle version switching based on `.nvmrc` files automatically
- [Herd](https://herd.laravel.com/) - Local PHP Environment
- [DBEngin](https://dbngin.com/) - Multi database server tool
    - Note, if you are using Herd Pro (paid), service management is built in

### Worktree-Based Development (Optional)

This project optionally supports [Arbor](https://github.com/artisanexperiences/arbor), a git worktree manager that simplifies working on multiple features simultaneously. Each worktree gets isolated databases, dependencies, and environments.

**Benefits:**

- Work on multiple features in parallel without switching branches
- Isolated databases per worktree (prevents conflicts)
- Automatic environment configuration
- Simplified cleanup when features are complete

#### Prerequisites for Arbor

If using Arbor, you'll need these tools installed:

**Required:**

- [Laravel Herd](https://herd.laravel.com/) - PHP environment and MySQL/PostgreSQL
- [Bun](https://bun.sh/docs/installation) - JavaScript runtime (with hoisted linker support)
- [1Password CLI](https://developer.1password.com/docs/cli/) - For secrets management
- [Composer](https://getcomposer.org/) - PHP dependency manager

**Optional:**

- [GitHub CLI](https://cli.github.com/) - For PR workflows

#### Installing Arbor

**Preferred method (Homebrew):**

```bash
brew install artisanexperiences/tap/arbor
```

**Alternative method (Binary download):**

Download the latest pre-built binary from [Arbor releases](https://github.com/artisanexperiences/arbor/releases).

For detailed installation instructions, see the [Arbor README](https://github.com/artisanexperiences/arbor#installation).

#### Getting Started with Arbor

**1. Initialize the repository (first time only):**

```bash
# Consult with your team lead or engineering manager for OP_VAULT and OP_ITEM values
OP_VAULT="your-vault-name" OP_ITEM="your-item-name" arbor init git@github.com:positivegroup/nodifi-data.git
```

This creates a project directory with the main worktree automatically scaffolded.

**2. Create a new feature worktree:**

```bash
# Create worktree with 1Password integration
OP_VAULT="your-vault-name" OP_ITEM="your-item-name" arbor work feature/lender-integration
```

This creates a new worktree and automatically runs the scaffold process (see below).

**3. Work on your feature:**

```bash
cd feature-lender-integration
# Make changes, commit, push
```

**4. Remove worktree when done:**

```bash
cd ..
arbor remove feature/lender-integration
```

This automatically cleans up associated databases.

#### What Happens During Scaffolding

The Nodifi `arbor.yaml` configuration extends the Laravel preset with custom setup:

**Pre-flight Checks:**

- Validates 1Password CLI (`op`) is installed
- Confirms `OP_VAULT` and `OP_ITEM` environment variables are set
- Verifies `.env.op` template file exists

**Laravel Preset (automatic):**

- Copies `.env.example` to `.env`
- Runs `composer install`
- Creates primary database (`nodifi_{suffix}`)
- Generates encryption key
- Runs database migrations and seeders
- Links with Laravel Herd

**Nodifi Customizations:**

- **Herd site linking:** Automatically creates a Herd site for the worktree (e.g., `feature-lender-integration.test`)
- **Multi-database creation:** Creates 6 isolated databases with shared suffix
    - `nodifi_{suffix}`, `quotes_{suffix}`, `knowledge_{suffix}`
    - `test_nodifi_{suffix}`, `test_quotes_{suffix}`, `test_knowledge_{suffix}`
- **1Password integration:** Injects secrets into `.env` and `.env.testing`
- **Environment configuration:** Configures domains, database connections, cache, Sanctum domains
- **Additional migrations:** Runs migrations for quotes and knowledge databases
- **Multiple seeders:** Seeds platforms, tenants, portal users, and domain-specific data
- **TypeScript generation:** Runs `php artisan app:generate-typescript`
- **Platform domains setup:** Inserts local domain mappings into database
- **Frontend dependencies:** Installs and builds with `bun install --linker=hoisted && bun run build`
- **Laravel Passport:** Generates encryption keys
- **PHPUnit configuration:** Updates test database names in `phpunit.xml` and `phpunit.parallel.xml` (both generated from their `.dist` templates)

This is a baseline setup to get you up and running quickly. For additional configuration needs, consult `.env.example`. If updates to `.env.op` are required, these can be made via PR to the repository.

For complete details, see the `arbor.yaml` file in the repository root.

#### Accessing Your Worktree

After scaffolding completes, your worktree will be accessible at:

- **Nodifi Portal:** `https://app.{worktree-name}.test`
- **AFX Portal:** `https://afx.{worktree-name}.test`
- **Partner Portal:** `https://{worktree-name}.test`
- **Customer Portal:** `https://{worktree-name}.test`

For example, `feature/lender-integration` would be available at:

- `https://app.feature-lender-integration.test`
- `https://afx.feature-lender-integration.test`
- `https://feature-lender-integration.test` (Partner & Customer portals)

#### Common Arbor Commands

```bash
# List all worktrees
arbor list

# Sync worktree with upstream
arbor sync

# Re-run scaffold on existing worktree
arbor scaffold feature/lender-integration

# Remove merged worktrees
arbor prune
```

For full Arbor documentation, see the [Arbor README](https://github.com/artisanexperiences/arbor).

### Manual Installation

**Note:** If you're using Arbor (recommended for parallel feature development), skip to the [Worktree-Based Development](#worktree-based-development-optional) section above. This section describes manual setup without Arbor.

1. Clone this repo
    ```bash
    git clone git@github.com:positivegroup/nodifi-data.git
    cd nodifi-data
    ```

#### Backend

1. Install dependencies
   `composer install`
2. Create your .env and from the example
   `cp .env.example .env`
    - it is important to set a few key [environment variables](#environment-variables) to get started.
3. Generate app key
   `php artisan key:generate`
4. Create database in your DB tool of choice or CLI
   `mysqladmin create nodifi`
5. Migrate central database
6. Generate passport keys
   `php artisan passport:keys`
   `php artisan migrate`
7. Migrate and seed your newly created tenant (the tenant specific seeder will create some base groups and users for you)
   `php artisan migrate`
   `php artisan db:seed`
   `php artisan db:seed --class="Database\Seeders\Tenant\App\AppTenantSeeder"`
   `php artisan db:seed --database=app --class="Database\Seeders\PlatformsSeeder"`
    - In local development, this will seed configuration for Nodifi, AFX, and Introducer Portal platforms, along with a default set of domains that must be configured as your [separate herd sites](#separate-herd-sites).

#### IDE Helpers

In order to help IDEs and editors (with LSP support) to better understand Laravel's conventions, you can run `composer helpers`.

This will generate some helpers files that enable your editor to provide more complete autocompletion. Generation is done based on project files, so they are easy to keep up-to-date.

If you find you are missing completion of model properties, facade methods, etc., run the helpers command (and possibly restart your LSP).

- [`barryvdh/laravel-ide-helper`](https://github.com/barryvdh/laravel-ide-helper)

#### Frontend

You will need to install the Bun runtime to install dependencies and run the frontend applications.

- [`Bun Installation`](https://bun.sh/docs/installation)

##### Install & Build

1. Install all dependencies for every workspace (apps and packages):

    ```bash
    bun install
    ```

2. Build all frontend applications and packages:
    ```bash
    bun run build
    ```

##### Running Applications Locally

For MacOS users ONLY, you can run the cli tool to step through starting a frontend app:
`bash
    bun run app
    `
Follow the prompts to get started. You will need pm2 installed globally to run the applications

##### Running Applications in Watch Mode

Each frontend application can be run independently. Use the following commands from the project root:

- **Asset Finance Exchange**

    ```bash
    bun run app:watch @nodifi/asset-finance-exchange
    ```

- **Introducer Portal**

    ```bash
    bun run app:watch @nodifi/introducer-portal
    ```

- **Nodifi Portal**
    ```bash
    bun run app:watch @nodifi/nodifi-portal
    ```

These commands will start the development server for the selected application.

<a name="separate-herd-sites"></a>

###### Setting Up Separate Sites in Herd

Add each frontend application as a separate site in Herd. This allows you to access each app via its own local domain. In Herd, add a new site and use the `nodifi-data` directory for each application:

- `nodifi-data`

Frontend is setup to use the following domains for TLS:

- `asset-finance-exchange.test`
- `introducer.test`
- `nodifi-portal.test`
- `customer.test`

Refer to the [Herd documentation](https://herd.laravel.com/docs/macos/getting-started/sites#creating-your-first-site) for details on adding sites.

Ensure you have set the relevant [environment variables](#environment-variables).

Once the migrations and seeders have been done below, the frontend applications should then be accessible at the following URLs:

- [Asset Finance Exchange](https://asset-finance-exchange.test)
- [Nodifi Portal](https://nodifi-portal.test)
- [Introducer Portal](https://portal.introducer.test)
- [Customer Portal](https://portal.customer.test)

##### Workspaces

You can add dependencies to a specific workspace (app or package) by navigating to its directory and running:

```bash
bun add <package-name>
```

You can also run scripts for a specific workspace using:

```bash
bun --filter <workspace-name> run <script>
```

For example:

```bash
bun --filter @nodifi/ui run build
```

### Testing

#### Backend testing

1. Create .env.testing from 1Password
   `op item get .env.testing --fields label=notesPlain >> .env.testing`

**Note for Arbor users:** If using Arbor, the `.env.testing` file is automatically configured during scaffolding with isolated test databases (`test_nodifi_{suffix}`, `test_quotes_{suffix}`, `test_knowledge_{suffix}`). You don't need to manually retrieve or configure test environment files.

2. You can run the full test suite using parallel testing
   `composer ptest`

3. You can run specific tests for your feature passing standard PHPUnit arguments
   `composer test tests\Feature\MyTest.php`

#### Frontend testing

1. See Datadog Browser Tests

### API Documentation

Platform-specific public API documentation is served via [Scramble](https://scramble.dedoc.co/) at `/docs/api` on each platform domain:

- **Nodifi** — `app.nodifi.cloud/docs/api`: Leads, LIXI applications, documents, individuals, organisations, partners, webhooks, and OAuth endpoints.
- **AFX** — `portal.assetfinanceexchange.com.au/docs/api`: Referrals, webhooks, and OAuth endpoints.

The documentation is generated at request time from route metadata and controller annotations. Platform context is determined by the request domain in `ScrambleServiceProvider`.

#### Hidden / Experimental Endpoints

Some API endpoints are hidden from public documentation by default. This is used for new or partner-specific endpoints that are not yet generally available. Hidden endpoints are still fully functional — they are simply excluded from the public-facing OpenAPI spec.

##### Marking an endpoint as hidden

Apply the `#[HiddenFromPublicDocs]` attribute to a controller class (hides all methods) or to individual controller methods. Use the Scramble `#[Group]` attribute alongside it to scope access key permissions:

```php
use App\Scramble\Attributes\HiddenFromPublicDocs;
use Dedoc\Scramble\Attributes\Group;

#[HiddenFromPublicDocs]
#[Group('Partners')]
final class CreatePartnerController
{
    // All methods on this controller are hidden from public docs
}
```

```php
// Or at method level for mixed controllers:
final class IndividualsController
{
    public function index() { /* visible */ }

    #[HiddenFromPublicDocs]
    public function internalReport() { /* hidden */ }
}
```

After filtering, the transformer automatically removes any OpenAPI tags and component schemas that are no longer referenced by a visible path, so the public spec does not leak information about hidden endpoint categories or their request/response shapes.

##### Revealing hidden endpoints

Hidden endpoints are revealed by appending a `?secret=` query parameter with a valid documentation access key:

```
https://app.nodifi.cloud/docs/api?secret=<access-key>
```

Access keys are scoped to specific Scramble groups (matching the `#[Group]` attribute name). A key with `allowed_groups: ["Partners"]` will only reveal endpoints tagged with the `Partners` group.

##### Managing access keys

Documentation access keys are managed through Nova at `/nova/resources/documentation-access-keys`. Each key has:

| Field            | Description                                      |
| ---------------- | ------------------------------------------------ |
| `name`           | Human-readable label for the key                 |
| `allowed_groups` | Array of Scramble group names the key can reveal |
| `active`         | Whether the key is currently enabled             |
| `expires_at`     | Optional expiry date (`null` = evergreen)        |

All accesses are logged to the `documentation_access_logs` table (viewable in Nova under `/nova/resources/documentation-access-logs`), recording the IP address, user agent, and accessible groups for each visit. Duplicate log entries from the same IP within 5 seconds are suppressed to avoid double-counting the UI and JSON spec fetches that happen on a single page load.

##### Architecture reference

| Component                                | File                                                      | Purpose                                                                                                                              |
| ---------------------------------------- | --------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------ |
| `ScrambleServiceProvider`                | `app/Providers/ScrambleServiceProvider.php`               | Platform routing, config, security schemes, and Scramble wiring                                                                      |
| `HiddenFromPublicDocs`                   | `app/Scramble/Attributes/HiddenFromPublicDocs.php`        | PHP attribute to mark a controller or method as hidden                                                                               |
| `HiddenFromPublicDocsOperationExtension` | `app/Scramble/HiddenFromPublicDocsOperationExtension.php` | Operation-level transformer; stamps `x-hidden-from-public-docs` and `x-hidden-group` onto matched operations                         |
| `ExperimentalDocsDocumentTransformer`    | `app/Scramble/ExperimentalDocsDocumentTransformer.php`    | Document-level transformer; filters hidden paths, removes orphaned tags and component schemas, resolves access keys, and logs access |
| `AddWebhooksToOpenApiResponse`           | `app/Http/Middleware/AddWebhooksToOpenApiResponse.php`    | Middleware that injects webhook definitions into the JSON spec response                                                              |
| `DocumentationAccessKey`                 | `app/Models/Application/DocumentationAccessKey.php`       | Eloquent model for access keys with validity and group-scope checks                                                                  |
| `DocumentationAccessLog`                 | `app/Models/Application/DocumentationAccessLog.php`       | Eloquent model for per-access audit log entries                                                                                      |

### External Services (Docker)

We use some external services for certain functionality, for example PDF generation is performed via Gotenberg.

To assist with development a docker compose file has been provided.
Some external services require additional configuration
which can be passed as environment variables when start up the docker compose stack.

For example:

```bash
LOCAL_NODIFI_DOMAIN=app.nodifi-data.test docker compose up
```

<a name="environment-variables"></a>

### Environment Variables

Add these environment variables to your `.env` file and update values accordingly based on your local setup.

**Note for Arbor users:** The scaffold process automatically configures baseline environment variables including database connections, domains, cache settings, and Sanctum domains. Additional variables from `.env.example` can be manually copied as needed for specific integrations (Equifax, Salesforce, lender APIs, etc.).

```
# This key must be set in order for any credentials functionality to work as expected.
# Generate with tinker: php artisan tinker --execute="print 'base64:'.base64_encode(Crypt::generateKey(config('app.cipher')))"
APP_TENANT_KEY=

SANCTUM_STATEFUL_DOMAINS=nodifi-portal.test,*.asset-finance-exchange.test,*.introducer.test,*.customer.test

APP_AUTH_URL=https://nodifi.nodifi-portal.test
APP_API_URL=https://nodifi.nodifi-portal.test/api/v2
APP_PLATFORM_NAME="Nodifi"

# Default database credentials, which should point at the former app tenant.
DB_CONNECTION=mysql
DB_HOST=
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

# Database credentials for the knowldge database.
KNOWLEDGE_DB_HOST=
KNOWLEDGE_DB_PORT=
KNOWLEDGE_DB_DATABASE=
KNOWLEDGE_DB_USERNAME=
KNOWLEDGE_DB_PASSWORD=

# Database credentials for the quotes database.
QUOTES_DB_HOST=
QUOTES_DB_PORT=
QUOTES_DB_DATABASE=
QUOTES_DB_USERNAME=
QUOTES_DB_PASSWORD=

APP_AUTH_URL_AFX=https://react.asset-finance-exchange.test
APP_API_URL_AFX=https://react.asset-finance-exchange.test/api/v2
APP_PLATFORM_NAME_AFX="Asset Finance Exchange"

APP_AUTH_URL_IP=https://react.introducer-portal.test
APP_API_URL_IP=https://react.introducer-portal.test/api/v2
APP_PLATFORM_NAME_IP="Introducer Portal"

VITE_S3_URL=https://portal.nodifi-portal.test/assets
```
