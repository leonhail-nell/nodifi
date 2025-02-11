<?php

declare(strict_types=1);

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    $this->withoutExceptionHandling();

    Passport::actingAs($this->resolveActor('admin'));
});

it('creates lender api connector', function () {
    Saloon::fake([
        MockResponse::make([], 200),
    ]);

    $this
        ->postJson(route('connectors.store'), [
            'connector-type' => 'connector-submission-plenti-secured',
            'settings' => [
                'partner-id' => 'test_id',
                'broker-email' => 'test@nodifi.com.au',
            ],
            'users' => [$this->resolveActor('admin')->id],
        ])
        ->assertCreated()
        ->assertJsonSchema('schemas/services/lender-api-connector.json');
});

it('sets valid connector type values', function (string $connectorType) {
    Connector::factory()->active()->create([
        'connector_type_id' => ConnectorType::where('slug', $connectorType)->value('id'),
        'owner_user_id' => ($user = $this->resolveActor('admin'))->id,
    ]);

    $this
        ->getJson(route('connectors.index', [
            'users' => [$user->id],
        ]))
        ->assertJsonSchema('schemas/connector.index.json');
})->with('connectorTypeProvider');

it('returns the paginated list of lender api connectors', function () {
    Connector::factory()
        ->nowFinance()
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
});

dataset('connectorTypeProvider', function () {
    yield 'Now Finance' => ['connector-submission-now-finance'];

    yield 'Plenti - Secured' => ['connector-submission-plenti-secured'];

    yield 'Plenti - Unsecured' => ['connector-submission-plenti-unsecured'];

    yield 'Society One' => ['connector-submission-society-one'];

    yield 'Pepper' => ['connector-submission-pepper'];

    yield 'Morris' => ['connector-submission-morris'];
});
