# Tests

> **DEPRECATED**: This documentation is outdated and refers to Laravel 6.x with stancl/tenancy 2.x.
> The current project uses **Laravel 11** with **Pest PHP** and does **NOT** use stancl/tenancy.
> Please refer to `CLAUDE.md` for current testing commands: `composer test`, `composer ptest`

### Running tests

Tests may be run using the `composer test` script. Additional arguments, for example, to run an individual test class may be passed directly i.e. `composer test tests/Unit/GlobalHelpersTest.php`

The `composer test` script runs some composer configuration then runs phpunit. 

```bash
"test": [
    "Composer\\Config::disableProcessTimeout",
    "vendor/bin/phpunit"
],
```
### Test Options
You can pass `phpunit` options through the `composer test` command using the double dash `--`. 
The full list of options for phpunit can be found in the [phpunit docs](https://phpunit.readthedocs.io/en/8.5/textui.html). Below are some examples of common options you may want to use.

### Option: Show Test Names
Add phpunit's `--testdox` option e.g.
```bash
composer test -- tests/Unit/GlobalHelpersTest.php --testdox
```

### Option: Filter a Single Test Method
Add phpunit's `--filter` option e.g. 
```bash
composer test -- --filter method_name path/to/file.php
```
Or using one of our existing tests (and combining with the above `--testdox` option) 
```bash
composer test -- --filter it_handles_getting_bare_nodifi_cloud_url tests/Unit/GlobalHelpersTest.php --testdox
```
### Memory Limits
You may experience issues with hitting memory limits when running the `composer test` command. If this happens, you can run the full test suite using the `composer test-chunk` command. You'll see in `composer.josn` that this breaks the tests up into their indiviudal directories and runs each as a seperate process, allowing the memory accumulation to reset between each one.
```bash
"test-chunk": [
    "Composer\\Config::disableProcessTimeout",
    "vendor/bin/phpunit tests/Unit",
    "vendor/bin/phpunit tests/Feature/*.php",
    "vendor/bin/phpunit tests/Feature/Api",
    "vendor/bin/phpunit tests/Feature/Filtering",
    "vendor/bin/phpunit tests/Feature/Initialisers",
    "vendor/bin/phpunit tests/Feature/Permissions",
    "vendor/bin/phpunit tests/Feature/Postman",
    "vendor/bin/phpunit tests/Feature/Quotes",
    "vendor/bin/phpunit tests/Feature/Regression",
    "vendor/bin/phpunit tests/Feature/Services",
    "vendor/bin/phpunit tests/Feature/SimpleKyc"
],
```
>{info}
>**Add any new directories to composer's `test-chunk` command**
>
>If new top-level directories are added to Feature testsuite ( `tests/Feature/` ), they also need to be addd to this composer script.
>If you can't see a test running when using `test-chunk` the `composer.json` file is the first place you should look.

### Configuration

You will first need a copy of `phpunit.xml`.

```bash
cp phpunit.example.xml phpunit.xml
```

> {info}
> **Important**
>
> You'll notice in the `phpunit.example.xml` file that the `DB_DATABASE` and the `CENTRAL_DB_DATABASE` values are both set to the central database:

> ```bash
> <server name="DB_DATABASE" value="test_dat_central"/>
> <server name="CENTRAL_DB_DATABASE" value="test_dat_central"/>
> ```
>This is contradictory to the standard application `.env` which is configured wiuth unique databses for each. However this is deliberate for the test configuration. It's a necessary workaround, so Laravel's `RefreshDatabase` trait (used in the base test classes) will work in combination with the tenancy package (the tenancy package requires a `--database=central` flag to be added to any database commands that are run on central, the `RefreshDatabase` trait doesn't apply this flag, so the workaround is to make the default database `DB_DATABASE` the central database).


**Note**: The call to `Artisan::call('config:clear')` has been removed from the base test case's `setUp(): void` method, as the test environment is bootstrapped on each test run.

The `config:cache` command should not be run during local development. See [Configuration Caching](https://laravel.com/docs/6.x/configuration#configuration-caching).

### Environment

If you need to make environment-specific configuration during test execution, create an `.env.testing` file and add your environment variables here. This environment file will automatically be used when running `vendor/bin/phpunit`.

### Test cases

Tests that need the framework bootstrapped, but do not otherwise need the database, should extend from the `Tests\TestCase` base class.

Tests that require database connectivity either to `central` or `tenant` connections will need to extend from the `Tests\TenantedTestCase` base class. This class does some important scaffolding for the way that we handle separate database configurations for the `central` and `tenant` database connections, in order to handle migrations, transactions, seeding, and rollback correctly.

`TenantedTestCase` ensures that tests run as quickly as possible, encouraging a rapid red-green-refactor development cycle.

#### Test naming

For consistency and readability, test methods should be defined with `snake_case` and annotated with the `@test` docblock.

```php
/** @test */
public function it_should_do_the_thing_we_think_it_should()
{
    // ...
}
```

When testing a variety of test scenarios using [data providers](https://phpunit.readthedocs.io/en/8.5/writing-tests-for-phpunit.html?highlight=data%20provider#data-providers), the provider should be named using `camelCaseStyle`.

**Note** When using multi-line phpdoc comments, the `@test` annotation _must be within_ the docblock.

This will *not* work.

```php
/** @test
 *
 * @dataProvider variousScenarioProvider
 */
```

This *will* work.

```php
/**
 * @test
 *
 * @dataProvider variousScenarioProvider
 */
public function it_tests_various_scenarios($argument1, $argument2)
{
    // ..
}

public function variousScenarioProvider()
{
    return [
        'first scenario description' => ['first argument', 'second argument'],
        'second scenario description' => ['first argument', 'second argument'],
    ];
}
```

### Database seeding

The first time you run a test that requires the database to be scaffolded, a new tenant will be created using the `Tests\TenantDatabaseState::UNIVERSAL_TENANT_ID` identifier. This ensures consistency across test runsand a known initial state for all tests. This universal tenant database will exist between test runs.

The universal tenant will be seeded with the `TestingSeeder` class. Should additional seeders be required on a per-test class basis, you may add them to the `protected array $seeders` property in your test class. This ensures your seeders are run _in addition to_ and _after_ the `TestingSeeder` class.

Should you make changes to migrations, you will need to drop the universal tenant database then run your test(s) again, which will recreate the database automatically. New database migrations will always be run between executions of the test suite as per normal.

```php
<?php

namespace Tests\Feature;

use Database\Seeds\Tenant\Nodifi\Seeders\ClientSeeder;
use Tests\TenantedTestCase;

class MySpecialTest extends TenantedTestCase
{
    /**
     * The `ClientSeeder::class` will be run against the universal tenant _after_ the `TestingSeeder` has been run.
     *
     * @var class-string[]
     */
    protected array $seeders = [
        ClientSeeder::class,
    ];
}
```

In the event you need a new baseline for your tests without the `TestingSeeder`, override the `protected function seeders(): array`. This method should return an array of `class-string` values.

```php
<?php

namespace Tests\Features;

use Database\Seeds\Tenant\Nodifi\Seeders\ClientSeeder;
use Tests\TenantedTestCase;

class MySpecialTest extends TenantedTestCase
{
    /** @return class-string[] */
    protected function seeders(): array
    {
        // Only the `ClientSeeder::class` will be run against the universal tenant 
        return [
            ClientSeeder::class
        ];
    }
}
```

### Central user

When creating tests against the central database, you may use the `centralUser(): User` method to create a user against the `central` database connection.

```php
$centralUser = $this->centralUser();
```

<a name="fixtures" />
### Fixtures

When making assertions against static data, rather than cluttering up your test methods with large data structures, you should instead use fixtures. Fixtures are JSON objects stored within the `tests/fixtures` directory, and can be named however you deem ncessary

Fixture data does not necessarily need to represent a JSON API response payload, but can be used to keep structured data outside of your tests.

You may choose to group related fixture data together with similar name prefixes, to make it easier to locate fixtures if you need to review them.

```bash
tests
└── fixtures
    ├── simplekyc-api-error-detailed-client-400.json
    ├── simplekyc-api-error-detailed-not-found.json
    ├── simplekyc-api-error-detailed-server.json
    ├── simplekyc-api-error-detailed-unknown-code-no-details.json
    ├── simplekyc-api-error-detailed-unknown-code.json
    ├── simplekyc-api-error-no-info.json
    ├── simplekyc-api-error-server.json
    ├── simplekyc-api-error-simple-error-stack.json
    ├── simplekyc-api-error-simple.json
    ├── simplekyc-api-error-unauthorised-subscription-key.json
    ├── simplekyc-api-error-unauthorised-token.json
    └── simplekyc-api-error-unauthorised-username.json
```

To reference the `simplekyc-api-error-detailed-unknown-code.json` fixture in your tests:

```php
$fixture = $this->fixture('simplekyc-api-error-detailed-unknown-code');
```

### Payloads

Payloads are the inverse of [fixtures](#fixtures), and allow you to store structured _request_ data outside of your test classes.

Because PHP does not handle conversion of arrays to JSON in the way we necessarily expect, for example, converting an empty object (`{}`) into an empty array (`[]`), storing the structured JSON data will yield more reliable transformations.

```json
// tests/fixtures/payloads/create-application.json
{
  "type": "applications",
  "attributes": {},
  "relationships": {
    "group": {
        "data": {
            "type": "groups",
            "id": "{group}"
        }
    }
  }
}
```

You will note, also, that payload fixtures support placeholder replacement (`{group}`).

By exposing placeholders, you are able to reuse any given request payload for multiple requests with dynamic data, in any number of scenarios.

```php
/** @test */
public function it_can_make_a_request_to_the_application()
{
    $group = Group::factory()->create();

    $this
        ->withResourceType('applications')
        ->doCreate($this->payload('create-application', [
            'group' => $group->id,
        ]), [], $this->authenticateAs($this->resolveActor('group_app_manager')))
        ->assertStatus(422);
}
```

### Testing concerns

#### `AuthenticatesApiUsers`

This trait is to be used as-needed and is responsible for creating OAuth clients, generating pasword grant and personal access tokens, as well as resolving test actors (users) for HTTP tests.

The `resolveActor(string $actor, bool $testing = true): ?User` method can be called with a test user's `username`. This is useful for quickly fetching a seeded test user for feature tests.

```php
// A `TenantedTestCase` descendant
/** @test */
public function it_does_a_thing_with_an_actor()
{
    $actor = $this->resolveActor('admin');

    // Same as
    $actor = User::firstWhere('username', 'testing.admin');

    $customActor = $this->resolveActor('michael.dyrynda', false);

    // Same as
    $actor = User::firstWhere('username', 'michael.dyrynda');
}
```

In combination with the `authenticateAs(User $user, string $password = 'secret'): array` method, you can make requests to resource endpoints using the `MakesJsonApiRequests` trait.

The `authenticateAs` method will handle fetching an `access_token` and will return an `Authorization` header array.

```php
/** @test */
public function it_fetches_application_users()
{
    // ...

    $this
        ->withResourceType('users')
        ->doSearch([], $this->authenticateAs($actor))
        ->assertOk();
}
```

For guest endpoints, you may use the `authenticateAsGuest(Client $client = null): array` method, which will fetch a `client_credentials` access token, and return an `Authorization` header array.

Should you need to generate additional OAuth clients, you may use the `createClient(?User $user = null): Client` method, which will return a password grant client when `$user` is not `null`, otherwise a personal access token client.

## Static analysis

[Static analysis](https://en.wikipedia.org/wiki/Static_program_analysis) - the process of analysing our application code without executing it - is currently carried out using [Psalm](https://psalm.dev).

This allows us to analyse our and identify issues with functioning, but technically incorrect, code that improves durability and reduces runtime errors that may impact our users but aren't caught in test scenarios.

You should analyse code using `composer stan` _before_ pushing to GitHub, catching errors locally that would otherwise lead to early termination of the CI pipeline.

## Manipulating time

As of our [Laravel 8 upgrade](https://github.com/positivegroup/nodifi-data/pull/172), the codebase will use immutable datetime objects across the board. 

By using immutable dates, we limit edge case scenarios that may lead to unpredictable behaviour in our applications.

As this is enforced at the application level in the `App\Providers\AppServiceProvider`, it is important that we use correct functions in our tests when manipulating time.

If you need to fix a test at a point in time, you should do so using the `Illuminate\Support\Carbon` class.

```php
use Illuminate\Support\Carbon;

/** @test */
public function it_does_something_at_a_fixed_point_in_time()
{
    Carbon::setTestNow('2023-02-24 15:05:00');

    // ...
}
```

You should otherwise use the `Illuminate\Support\Facades\Date` facade, rather than interacting with Carbon directly.

```php
// Do
Date::today()->addMonths(12);

// Do not
Carbon::today()->addMonths(12);
```

This ensures consistency across the board.
