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

### Suggested Environment

- [NVM](https://github.com/nvm-sh/nvm) - Node Verision Manager
    - Note, if you are using Herd, this will be included already and handle version switching based on `.nvmrc` files automatically
- [Herd](https://herd.laravel.com/) - Local PHP Environment
- [DBEngin](https://dbngin.com/) - Multi database server tool
    - Note, if you are using Herd Pro (paid), service management is built in

### Installation

1. Clone this repo [Nodifi](https://github.com/positivegroup/nodifi-data)

#### Backend

1. Install dependencies
   `composer install`
2. Create your .env and from the example
   `cp .env.example .env`
    - it is important to set a few key [environment variables](#environment-variables) to get started.
3. Generate app key
   `php artisan key:generate`
4. Create database in your DB tool of choice or CLI
   `mysqladmin create dat_central`
5. Migrate central database
6. Generate passport keys
   `php artisan passport:keys`
   `php artisan migrate`
7. Create initial tenant

```
php artisan tinker

$tenant = Tenant::create(['name' => 'app']);
$tenant->createDomain([
	'domain' => 'app.nodifi.local',
]);
```

8. Migrate and seed your newly created tenant (the tenant specific seeder will create some base groups and users for you)
   `php artisan tenants:migrate`
   `php artisan tenants:seed`
   `php artisan tenants:seed --class="Database\Seeders\Tenant\App\AppTenantSeeder"`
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
    ```bash
    bun run app
    ```
Follow the prompts to get started. You will need pm2 installed globally to run the applications

##### Running Applications in Watch Mode
Each frontend application can be run independently. Use the following commands from the project root:

- **Asset Finance Exchange**

    ```bash
    bun run app:watch @nodifi/asset-finance-exchange
    ```

- **Nodifi Inertia**

    ```bash
    bun run app:watch @nodifi/inertia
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
- `nodifi-inertia.test`
- `introducer.test`
- `nodifi-portal.test`
- `customer.test`

Refer to the [Herd documentation](https://herd.laravel.com/docs/macos/getting-started/sites#creating-your-first-site) for details on adding sites.

Ensure you have set the relevant [environment variables](#environment-variables).

Once the migrations and seeders have been done below, the frontend applications should then be accessible at the following URLs:
- [Asset Finance Exchange](https://asset-finance-exchange.test)
- [Nodifi Portal](https://nodifi-portal.test)
- [Nodifi Inertia](https://nodifi.nodifi-inertia.test)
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
bun --filter @nodifi/inertia run build
```

### Testing

#### Backend testing

1. Create .env.testing from 1Password
   `op item get .env.testing --fields label=notesPlain >> .env.testing`

2. You can run the full test suite using parallel testing
   `composer test`

3. You can run specific tests for your feature passing standard PHPUnit arguments
   `composer test tests\Feature\MyTest.php`

#### Frontend testing

1. Component testing with Cypress
   `bun --filter @nodifi/ui run cypress:component`

2. Component testing with GUI
   `cd resources/packages/nodifi-ui`
   `npx cypress open`

3. Unit test with Vitest
   `bun test:vitest`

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

```
SANCTUM_STATEFUL_DOMAINS=*.asset-finance-exchange.test,*.introducer.test,*.customer.test,*.nodifi-inertia.test

APP_AUTH_URL=https://nodifi.nodifi-inertia.test
APP_API_URL=https://nodifi.nodifi-inertia.test/api/v2
APP_PLATFORM_NAME="Nodifi"

# Set this to the ID of the app tenant, which is then used for initialising
# the app tenant when accessing routes for a platform-related context.
APP_TENANT_ID=

# Default database credentials
DB_CONNECTION=central
DB_HOST=
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

# Database credentials for the app tenant, used for platform-context
APP_DB_HOST=
APP_DB_PORT=
APP_DB_DATABASE=
APP_DB_USERNAME=
APP_DB_PASSWORD=

# Central database credentials
CENTRAL_DB_HOST=
CENTRAL_DB_PORT=
CENTRAL_DB_DATABASE=
CENTRAL_DB_USERNAME=
CENTRAL_DB_PASSWORD=

APP_AUTH_URL_AFX=https://react.asset-finance-exchange.test
APP_API_URL_AFX=https://react.asset-finance-exchange.test/api/v2
APP_PLATFORM_NAME_AFX="Asset Finance Exchange"

APP_AUTH_URL_IP=https://react.introducer-portal.test
APP_API_URL_IP=https://react.introducer-portal.test/api/v2
APP_PLATFORM_NAME_IP="Introducer Portal"

VITE_S3_URL=https://nodifi.nodifi-inertia.test/assets
```
