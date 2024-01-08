<?php

namespace Tests\Unit\Models;

use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

class UserTest extends TenantedTestCase
{
    use MocksSnowflakes;

    /** @test */
    public function it_fetches_the_next_id(): void
    {
        $this->freezeTime();

        // Get the current maximum ID value
        $latest = User::make()->nextId();

        // Make sure that the nextId is the current latest + 1 (because we mock the Snowflake generation)
        $this->assertSame($latest + 1, User::make()->nextId());
    }

    /** @test */
    public function it_identifies_b2b_users(): void
    {
        tap(User::factory()->b2b()->create(), function (User $user) {
            $this->assertTrue($user->isB2b());
        });

        tap(User::factory()->create(), function (User $user) {
            $this->assertFalse($user->isB2b());
        });
    }

    /** @test */
    public function it_identifies_b2c_users(): void
    {
        tap(User::factory()->b2c()->create(), function (User $user) {
            $this->assertTrue($user->isB2c());
        });
    }

    /** @test */
    public function it_identifies_active_users(): void
    {
        User::factory()->active()->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $this->assertTrue(User::active()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertTrue(User::inactive()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
    }

    /** @test */
    public function it_identifies_inactive_users(): void
    {
        User::factory()->inactive()->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $this->assertTrue(User::inactive()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertTrue(User::active()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
    }

    /** @test */
    public function a_user_has_many_connectors(): void
    {
        /** @var \App\User $user */
        $user = User::factory()->create();
        $user->ownedConnectors()->save(
            Connector::factory()->make()->forceFill([
                'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
                'settings' => NowFinance::make([
                    'token-key' => 'the token key',
                ]),
            ])
        );

        $this->assertSame(1, $user->ownedConnectors->count());

        tap($user->ownedConnectors->first(), function (Connector $connector) use ($user) {
            $this->assertEqualsCanonicalizing([
                'token_key' => 'the token key',
            ], $connector->settings->toArray());

            $this->assertSame('connector-submission-now-finance', $connector->type->slug);
            $this->assertSame('Now Finance Submission', $connector->type->name);
            $this->assertSame('Submit a Now Finance finance application.', $connector->type->description);

            $this->assertTrue($connector->owner->is($user));
        });
    }

    /** @test */
    public function it_determines_user_has_single_role()
    {
        /** @var \App\User */
        $user = User::factory()->admin()->create();

        $this->assertTrue($user->hasRole(RoleName::Admin->value));
        $this->assertTrue($user->hasRole([
            RoleName::Admin->value,
        ]));

        $this->assertFalse($user->hasRole(RoleName::GroupAppManager->value));
        $this->assertFalse($user->hasRole([
            RoleName::GroupAppManager->value,
        ]));

        $this->assertTrue($user->hasRole(RoleName::Admin));
        $this->assertTrue($user->hasRole([
            RoleName::Admin,
        ]));

        $this->assertFalse($user->hasRole(RoleName::GroupAppManager));
        $this->assertFalse($user->hasRole([
            RoleName::GroupAppManager,
        ]));
    }

    /** @test */
    public function it_ignores_inactive_roles()
    {
        $user = User::factory()->create();
        $user->roles()->save(
            Role::factory()->inactive()->make([
                'name' => 'inactive',
            ])
        );

        $this->assertFalse($user->hasRole('inactive'));
    }

    /**
     * @test
     *
     * @dataProvider usernameDataProvider
     * */
    public function it_correctly_returns_a_users(
        ?string $preferred,
        ?string $first,
        ?string $last,
        string $expected
    ) {
        $user = User::factory()->make([
            'preferred_name' => $preferred,
            'first_name' => $first,
            'last_name' => $last,
            'username' => 'michael.scott',
        ]);

        $this->assertSame($expected, $user->name);
    }

    public static function usernameDataProvider(): iterable
    {
        yield 'All null' => [null, null, null, 'michael.scott'];
        yield 'All empty' => ['', '', '', 'michael.scott'];
        yield 'Null preferred, empty parts' => [null, '', '', 'michael.scott'];
        yield 'Null preferred, empty-ish parts' => [null, ' ', ' ', 'michael.scott'];
        yield 'Preferred set' => ['Michael Scott', null, null, 'Michael Scott'];
        yield 'Null preferred, first name set, last name null' => [null, 'Michael', null, 'Michael'];
        yield 'Null preferred, first name null, last name set' => [null, null, 'Scott', 'Scott'];
    }
}
