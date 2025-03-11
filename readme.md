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

9. Migrate and seed your newly created tenant (the tenant specific seeder will create some base groups and users for you)
   `php artisan tenants:migrate`
   `php artisan tenants:seed`
   `php artisan tenants:seed --class="Database\Seeders\Tenant\App\AppTenantSeeder"`

#### IDE Helpers

In order to help IDEs and editors (with LSP support) to better understand Laravel's conventions, you can run `composer helpers`.

This will generate some helpers files that enable your editor to provide more complete autocompletion. Generation is done based on project files, so they are easy to keep up-to-date.

If you find you are missing completion of model properties, facade methods, etc., run the helpers command (and possibly restart your LSP).

- [`barryvdh/laravel-ide-helper`](https://github.com/barryvdh/laravel-ide-helper)

#### Frontend

You will need to download Bun runtime to install dependencies and run the application.

- [`Bun Installation`](https://bun.sh/docs/installation)

##### Build

1. Install dependencies
   `bun install`

2. Build Applications and Packages
   `bun run build`

##### Local Dev

1. Using Herd or Valet link the nodifi-data directory to a domain

    - [`Herd Getting Started`](https://herd.laravel.com/docs/macos/getting-started/sites#creating-your-first-site)
    - [`Valet Link`](https://laravel.com/docs/13.x/valet#the-link-command)

2. Start dev server and watch packages
   `bun run dev`

#### Workspaces

You can use workspaces to install new dependencies to each frontend project and yarn will organise and handle where these dependencies get installed.

1. Install new dependency
   `cd resources/packages/nodifi-ui && bun add @mui/material`
   `cd resources/apps/nodifi-inertia && bun add tailwindcss`

2. Run certain scripts using workspaces
   `bun --filter @nodifi/ui run build`
   `bun --filter @nodifi/inertia run build`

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
