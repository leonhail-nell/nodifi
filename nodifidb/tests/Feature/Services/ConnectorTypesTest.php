<?php

namespace Tests\Feature\Services;

use App\Models\Application\ConnectorType;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 */
class ConnectorTypesTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_returns_active_connector_types()
    {
        Passport::actingAs($this->resolveActor('admin'));

        factory(ConnectorType::class)->state('inactive')->times(3)->create();

        $this
            ->getJson(route('connector-types.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'description',
                        'slug',
                    ],
                ],
            ])
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('data.1', [
                'id' => '5',
                'name' => 'Pepper Submission - Asset',
                'description' => 'Submit a Pepper asset finance application',
                'slug' => 'connector-submission-asset-pepper',
            ]);
    }

    /** @test */
    public function it_fails_to_return_connector_types_for_unauthenticated_user()
    {
        factory(ConnectorType::class)->state('inactive')->times(3)->create();

        $this
            ->getJson(route('connector-types.index'))
            ->assertUnauthorized();
    }
}
