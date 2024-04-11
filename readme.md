
## Getting Started

### About

The Nodifi Codebase

### Prerequisites

-   [Node.js](https://nodejs.org/en/) - Javascript runtime
-   [Yarn](https://yarnpkg.com/en/) - Dependency management
-   [Composer](https://getcomposer.org/) - Dependency management
-   [PHP](https://www.php.net/) - PHP Runtime
-   [MySQL](https://www.mysql.com/) - Database

### Suggested Environment
-   [NVM](https://github.com/nvm-sh/nvm) - Node Verision Manager
-   [Herd](https://herd.laravel.com/) - Local PHP Environment
-   [DBEngin](https://dbngin.com/) - Multi database server tool

### Installing

1. Clone this repo [Nodifi](https://github.com/positivegroup/nodifi-data)


#### Backend

1. Install dependencies
   `composer install`
2. Create your .env and from the example
   `cp .env.example .env`
3. Generate app key
   `php artisan key:generate`
4. Ensure telescope temporary database exists
`touch database/telescope.sqlite`
5. Create database in your DB tool of choice or CLI
   `mysqladmin create dat_central`
6. Migrate central database
7. Generate passport keys
   `php artisan passport:keys`
   `php artisan migrate`
8. Create initial tenant
    `php artisan tinker`
     `$tenant = Tenant::create(['name' => 'app']);
$tenant->createDomain([
	'domain' => 'app.nodifi.local',
]);`
9. Migrate and seed your newly created tenant (the tenant specific seeder will create some base groups and users for you)
`php artisan tenants:migrate`
`php artisan tenants:seed`
`php artisan tenants:seed --class="Database\Seeders\Tenant\App\AppTenantSeeder"`

#### Frontend

1. Install dependencies
   `yarn`

##### Frontend (Vue3 + Inertia)

1. Start dev server
   `yarn dev`
2. Visit in your browser
   `https://nodifi-data.test/`

#### Frontend (React UI)

1. Build the project
   `yarn react-ui:build`

### Development

The components found in the `React-UI` frontend can be imported into our `Vue3 + Inertia` frontend or other platforms.
You can `--watch` and hot-reload with Vite for developing locally on both projects at the same time.

1. Watch for changed files
   `yarn react-ui:watch`
2. Import components from `React-UI`
   `import { MyComponent } from '@react-ui`

### Installing New Dependencies

Your can use workspaces to install new dependencies to each frontend project and yarn will organise and handle where these dependancies get installed.

1. Install new dependency from root directory
   `yarn workspace react-ui add @mui/material`
   `yarn workspace nodifi-data add tailwindcss`

### Running Scripts (Workspaces)

1. Run certain scripts using workspaces
   `yarn workspace react-ui build`
   `yarn workspace nodifi-data build`

## Testing

1. Create .env.testing from 1Password
   `op item get .env.testing --fields label=notesPlain >> .env.testing`
2. You can run the full test suite using parallel testing
   `composer test`
3. You can run specific tests for your feature passing standard PHPUnit arguments
   `composer test tests\Feature\MyTest.php`

