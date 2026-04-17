# Testing Patterns

## Commands

```bash
composer test                             # Run full Pest test suite
composer test tests/Feature/MyTest.php    # Run specific test file
composer ptest                            # Parallel tests (faster, excludes Central group)
```

## Structure

- `tests/Feature/` integration, `tests/Unit/` unit, `tests/Concerns/` shared traits, `tests/Fixtures` mock fixtures
- Available actors via `resolveActor()`: `'user'`, `'admin'`, `'app-viewer'`, `'group_app_manager'`, etc.

## Syntax

- Function-style imports: `use function Pest\Laravel\{actingAs, getJson, postJson, patchJson, deleteJson};`
- `uses(TenantedTestCase::class);` at file level when a populated database is required for testing
- Flat `it()` blocks — no `describe` wrapper needed

**Authentication** — `actingAs` from Pest helpers with `resolveActor` and explicit group attachment:

```php
$brokerGroup = Group::factory()->newcrm()->create();
$user = resolveActor('user');
$user->groups()->attach($brokerGroup);
$user->defaultGroup()->associate($brokerGroup);
actingAs($user);
```

Alternative — chain `actingAs` per-request when auth varies between tests:

```php
actingAs($user)
    ->postJson(route('api.v2.individuals.notes.store', [...]), [...])
    ->assertCreated();
```

**Factories** — chain methods on separate lines:

```php
Individual::factory()
    ->ownedBy($user)
    ->ownedByBrokerGroup($brokerGroup)
    ->create();
```

- `Date::setTestNow('2025-01-01')` for time-dependent ordering tests
- `forceCreate()` when precise control of guarded/timestamp fields is needed

**Routes** — always `route('api.v2.resource.action', ['param' => $value])`, never raw URLs. Query params passed as route array: `route('...', ['sort' => 'name', 'order' => 0])`

**Authorisation** — cross-group isolation: create entity in a different group, attempt access, assert `403`. Unauthenticated: hit endpoint without `actingAs`, assert `401`.

**Actions** — invoke explicitly: `app(ActionClass::class)->__invoke(named: $args)` — never `$action()`

**Faking** — `Saloon::fake([...])` for HTTP client mocking with `MockResponse::fixture()` and `MockResponse::make()`

## Conventions

- All new tests must use **Pest syntax** (not PHPUnit class-based style)
- Use Australian English in test descriptions (e.g. "authorises" not "authorizes")
- Descriptions are lowercase present-tense: `'can create an individual'`, `'validates required fields'`
- Negatives use `'does not'`, `'will not'`, `'rejects'`, `'prevents'`
- Test file naming: `*Test.php`
