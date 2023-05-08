<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Laravel\Passport\Passport;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Tests\TenantedTestCase;

class LenderApiConnectorServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutExceptionHandling();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_creates_lender_api_connector(): void
    {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $this
            ->postJson(route('connectors.store'), [
                'connector-type' => 'connector-submission-asset-plenti',
                'settings' => [
                    'partner-id' => 'test_id',
                    'broker-email' => 'test@nodifi.com.au',
                ],
                'users' => [$this->resolveActor('admin')->id],
            ])
            ->assertCreated()
            ->assertJsonSchema('schemas/services/lender-api-connector.json');
    }

    /**
     * @test
     *
     * @dataProvider connectorTypeProvider
     */
    public function it_sets_valid_connector_type_values(string $connectorType): void
    {
        Connector::factory()->active()->create([
            'connector_type_id' => ConnectorType::where('slug', $connectorType)->value('id'),
            'owner_user_id' => ($user = $this->resolveActor('admin'))->id,
        ]);

        $this
            ->getJson(route('connectors.index', [
                'users' => [$user->id],
            ]))
            ->assertJsonSchema('schemas/connector.index.json');
    }

    /** @test */
    public function it_returns_the_paginated_list_of_lender_api_connectors(): void
    {
        Connector::factory()
            ->nowFinanceUnsecured()
            ->active()
            ->create([
                'owner_user_id' => $this->resolveActor('admin')->id,
            ]);

        $this
            ->getJson(route('connectors.index', [
                'users' => [$this->resolveActor('admin')->id],
            ]))
            ->assertOk()
            ->assertJsonSchema('schemas/connector.index.json');
    }

    public function connectorTypeProvider(): iterable
    {
        yield 'Now Finance - Unsecured' => ['connector-submission-personal-now-finance'];
        yield 'Plenti - Secured' => ['connector-submission-asset-plenti'];
        yield 'Plenti - Unsecured' => ['connector-submission-personal-plenti'];
        yield 'Society One - Unsecured' => ['connector-submission-personal-society-one'];
        yield 'Pepper - Secured' => ['connector-submission-asset-pepper'];
        yield 'Morris - Secured' => ['connector-submission-asset-morris'];
    }
}
