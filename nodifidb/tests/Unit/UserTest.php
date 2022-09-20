<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Lenders\Credentials\NowFinance\Personal;
use App\User;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class UserTest extends TenantedTestCase
{
    /** @test */
    public function it_fetches_the_next_id()
    {
        // Get the current maximum ID value
        $latest = Resources::getModel('users')->max('id');

        // Make sure that the nextId is the current latest + 1
        $this->assertSame($latest + 1, Resources::getModel('users')->nextId());
    }

    /** @test */
    public function it_identifies_b2b_users()
    {
        tap(FactoryHelpers::factory('users')->state('b2b')->create(), function (User $user) {
            $this->assertTrue($user->isB2b());
        });

        tap(FactoryHelpers::factory('users')->create(), function (User $user) {
            $this->assertFalse($user->isB2b());
        });
    }

    /** @test */
    public function it_identifies_b2c_users()
    {
        tap(FactoryHelpers::factory('users')->state('b2c')->create(), function (User $user) {
            $this->assertTrue($user->isB2c());
        });
    }

    /** @test */
    public function it_identifies_active_users()
    {
        FactoryHelpers::factory('users')->state('active')->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $this->assertTrue(User::active()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertTrue(User::inactive()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
    }

    /** @test */
    public function it_identifies_inactive_users()
    {
        FactoryHelpers::factory('users')->state('inactive')->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $this->assertTrue(User::inactive()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertTrue(User::active()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
    }

    /** @test */
    public function a_user_has_many_connectors()
    {
        /** @var \App\User $user */
        $user = FactoryHelpers::factory('users')->create();
        $user->ownedConnectors()->save(
            factory(Connector::class)->make()->forceFill([
                'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE_PERSONAL)->value('id'),
                'active' => true,
                'settings' => Personal::make([
                    'token-key' => 'the token key',
                ]),
            ])
        );

        $this->assertSame(1, $user->ownedConnectors->count());

        tap($user->ownedConnectors->first(), function (Connector $connector) use ($user) {
            $this->assertEqualsCanonicalizing([
                'token_key' => 'the token key',
            ], $connector->settings->toArray());

            $this->assertSame('connector-submission-personal-now-finance', $connector->type->slug);
            $this->assertSame('Now Finance Submission - Personal', $connector->type->name);
            $this->assertSame('Submit a Now Finance personal finance application', $connector->type->description);

            $this->assertTrue($connector->owner->is($user));
        });
    }
}
