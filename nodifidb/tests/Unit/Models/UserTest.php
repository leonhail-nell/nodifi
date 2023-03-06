<?php

namespace Tests\Unit\Models;

use App\Http\Helpers\JsonApi\Resources;
use App\Lenders\Integrations\NowFinance\Credentials\Unsecured as NowFinanceUnsecured;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\User;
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
        tap(User::factory()->b2b()->create(), function (User $user) {
            $this->assertTrue($user->isB2b());
        });

        tap(User::factory()->create(), function (User $user) {
            $this->assertFalse($user->isB2b());
        });
    }

    /** @test */
    public function it_identifies_b2c_users()
    {
        tap(User::factory()->b2c()->create(), function (User $user) {
            $this->assertTrue($user->isB2c());
        });
    }

    /** @test */
    public function it_identifies_active_users()
    {
        User::factory()->active()->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $this->assertTrue(User::active()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertTrue(User::inactive()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
    }

    /** @test */
    public function it_identifies_inactive_users()
    {
        User::factory()->inactive()->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $this->assertTrue(User::inactive()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertTrue(User::active()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
    }

    /** @test */
    public function a_user_has_many_connectors()
    {
        /** @var \App\User $user */
        $user = User::factory()->create();
        $user->ownedConnectors()->save(
            Connector::factory()->make()->forceFill([
                'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE_UNSECURED)->value('id'),
                'active' => true,
                'settings' => NowFinanceUnsecured::make([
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
