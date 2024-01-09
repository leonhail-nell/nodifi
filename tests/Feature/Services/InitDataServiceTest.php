<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Commitment;
use App\Models\Application\Loan;
use App\Models\Application\Term;
use App\Models\Flex\Flow;
use App\Models\Flex\Layout;
use App\Models\Flex\Step;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Config;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksGuzzle::class,
)->group('Services');

it('will return the default flow slug', function (string $lenderSlug, string $flowConfigSlug) {
    $application = Application::factory()->consumerIndividual()->create();
    prepFlowConfig($application, $flowConfigSlug);

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => $lenderSlug,
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($response->json('data.0.output.flow.data.attributes.slug'))->toBe($flowConfigSlug);
})->with('defaultFlowProvider');

it('will return the correct flow slug if the loan type is asset', function (string $lenderSlug, string $flowConfigSlug) {
    $application = Application::factory()->consumerIndividual()->create();
    prepFlowConfig($application, $flowConfigSlug);

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => $lenderSlug,
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($response->json('data.0.output.flow.data.attributes.slug'))->toBe($flowConfigSlug);
})->with('defaultFlowProvider');

it('will return the correct flow slug if the tenant is medezi', function (string $lenderSlug, string $flowConfigSlug) {
    $originalDomains = tenant()->domains;

    tenant()->clearDomains()->addDomains('medezi.localhost');

    $this->app->make('url')->forceRootUrl('http://medezi.localhost');

    $application = Application::factory()->consumerIndividual()->create();
    prepFlowConfig($application, $flowConfigSlug);

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => $lenderSlug,
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($response->json('data.0.output.flow.data.attributes.slug'))->toBe($flowConfigSlug);

    tenant()->clearDomains()->addDomains($originalDomains->pluck('domain')->toArray());
})->with('medeziFlowProvider');

it('will return the correct config', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $flow = prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-consumer-personal',
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($response->json('data.0.output.flow.data.attributes.config'))->toEqualCanonicalizing(data_get($flow, 'config'));
});

it('will return the correct term group', function (string $selectedLenderQuoteAlgorithmSlug, string $termGroupSlug, string $loanType) {
    $application = Application::factory()->consumerIndividual()->create();

    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::firstWhere('application_id', $application->id);
    $loan->update([
        'selected_lender_quote_algorithm_slug' => $selectedLenderQuoteAlgorithmSlug,
        'loan_type' => $loanType,
    ]);
    prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-consumer-personal',
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($response->json('data.0.output.term-group'))->toBe($termGroupSlug);
})->with('termGroupProvider');

it('will return 404 status when application is invalid', function () {
    $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => 'i-do-not-exist',
                        'slug' => 'i-do-not-exist',
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(404);
});

it('should create flow step and status with entity type in the payload', function () {
    $application = Application::factory()->consumerIndividual()->create();
    prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-consumer-personal',
                        'entity-type' => 'people',
                        'entity-id' => 1,
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($response->json('data.0.output.application.included.2'))->not->toBeNull();
    expect($response->json('data.0.output.application.included.4'))->not->toBeNull();
});

it('should create flow step and status without entity type in the payload', function () {
    $application = Application::factory()->consumerIndividual()->create();
    prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-consumer-personal',
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($response->json('data.0.output.application.included.2'))->not->toBeNull();
    expect($response->json('data.0.output.application.included.4'))->not->toBeNull();
});

it('should return the same loan data with the application loan data', function () {
    $application = Application::factory()->consumerIndividual()->create();
    prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-consumer-personal',
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($response->json('data.0.output.application.data.relationships.loan.data'))->toEqualCanonicalizing([
        'type' => 'loans',
        'id' => (string) $application->loan->id,
    ]);
});

it('should return empty loan data if there is no loan data in application', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $application->loan()->delete();

    prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-consumer-personal',
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($response->json('data.0.output.application.data.relationships.loan'))->toHaveKey('data');
    expect($response->json('data.0.output.application.data.relationships.loan.data'))->toBeEmpty();
});

it('will check the commitment records should not be null if it has a term group', function (string $selectedLenderQuoteAlgorithmSlug, string $termSlug) {
    $this->seed(TermSeeder::class);

    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $this->resolveActor('admin')->id,
    ]);

    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::firstWhere('application_id', $application->id);
    $loan->update(['selected_lender_quote_algorithm_slug' => $selectedLenderQuoteAlgorithmSlug]);

    /** @var \App\Models\Application\Term $term */
    $term = Term::firstWhere('slug', $termSlug);

    /** @var \App\Models\Application\Commitment $commitment */
    $commitment = $application->commitments()->save(
        Commitment::factory()->make([
            'committer_user_id' => $application->owner_user_id,
            'application_id' => $application->id,
        ])
    );

    $commitment->terms()->sync([$term->getKey()]);

    prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

    $data = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-consumer-personal',
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect(data_get($data, 'data.0.output.commitment'))->not->toBeNull();
})->with('termAndTermGroupProvider');

it('should return a null term group and commitment if there is no term group in application', function () {
    $application = Application::factory()->consumerIndividual()->create();
    prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-consumer-personal',
                        'entity-type' => 'people',
                        'entity-id' => 1,
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($response->json('data.0.output'))->toHaveKey('term-group');
    expect($response->json('data.0.output'))->toHaveKey('commitment');

    expect($response->json('data.0.output.term-group'))->toBeNull();
    expect($response->json('data.0.output.commitment'))->toBeNull();
});

it('will check if box job run if the application has no box data', function () {
    Bus::fake();

    $application = Application::factory()->consumerIndividual()->create();
    $application->box()->delete();

    prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

    Config::set(['services.box.enabled' => true]);

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-consumer-personal',
                        'entity-type' => 'people',
                        'entity-id' => 1,
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($response->json('data.0.output.application.data.relationships.box'))->toEqualCanonicalizing([
        'folder-status' => 'new',
        'data' => [],
    ]);

    Bus::assertDispatched(CreateFoldersForApplication::class);
});

it('will check if the init data response is same with the application box data', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $box = $application->box;

    prepFlowConfig($application, config('nodifi-api-service-init-data.flow_group.b2b-consumer-personal.default'));

    $response = $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-consumer-personal',
                        'entity-type' => 'people',
                        'entity-id' => 1,
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($response->json('data.0.output.application.data.relationships.box.data.id'))->toEqual($box->id);
});

it('will return 422 when flow slug is not in config', function () {
    $application = Application::factory()->consumerIndividual()->create();
    prepFlowConfig($application);

    $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'i-do-not-exist',
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422)
        ->assertSee('i-do-not-exist flow is not found in the init data config.');
});

it('will return 422 when flow slug is in config but the flow is not seeded', function () {
    $application = Application::factory()->consumerIndividual()->create();

    expect(data_get(config('nodifi-api-service-init-data'), 'flow_group.b2b-view-commercial-individual-asset.default'))->toEqual('b2b-view-commercial-individual-asset');

    $this
        ->postJson(route('run-service', 'init-data'), [
            'data' => [
                [
                    'type' => 'init-flow',
                    'input' => [
                        'guid' => $application->guid,
                        'slug' => 'b2b-view-commercial-individual-asset',
                        'entity-type' => 'people',
                        'entity-id' => 1,
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422)
        ->assertSee('Flow record not found for b2b-view-commercial-individual-asset');
});

dataset('defaultFlowProvider', function () {
    yield 'Now Finance' => ['lender-submission-now-finance', 'lender-submission-now-finance-4'];
    yield 'Plenti' => ['lender-submission-plenti', 'lender-submission-plenti-3'];
    yield 'Society One' => ['lender-submission-society-one', 'lender-submission-society-one-3'];
    yield 'Wisr' => ['lender-submission-wisr', 'lender-submission-wisr-1'];
    yield 'Money 3' => ['lender-submission-money-3', 'lender-submission-money-3-1'];
});

dataset('medeziFlowProvider', function () {
    yield 'Now Finance' => ['lender-submission-now-finance', 'lender-submission-now-finance-2'];
    yield 'Plenti' => ['lender-submission-plenti', 'lender-submission-plenti-2'];
    yield 'Society One' => ['lender-submission-society-one', 'lender-submission-society-one-2'];
    yield 'Wisr' => ['lender-submission-wisr', 'lender-submission-wisr-1'];
    yield 'Money 3' => ['lender-submission-money-3', 'lender-submission-money-3-1'];
});

dataset('termGroupProvider', function () {
    yield 'Now Finance' => ['api-personal-now-finance', 'now-pl-submission-individual', 'Unsecured'];
    yield 'Society One' => ['api-personal-society-one', 'society-pl-submission', 'Unsecured'];
    yield 'Plenti Unsecured' => ['api-personal-plenti', 'plenti-personal-submission', 'Unsecured'];
    yield 'Plenti Secured' => ['nod-asset-plenti', 'plenti-asset-submission', 'Asset Finance'];
    yield 'Wisr Secured' => ['nod-asset-wisr-auto', 'wisr-asset-submission', 'Asset Finance'];
    yield 'Wisr Unsecured' => ['nod-personal-wisr', 'wisr-personal-submission', 'Unsecured'];
});

dataset('termAndTermGroupProvider', function () {
    yield 'Now Finance' => ['api-personal-now-finance', 'now-accuracy-001'];
    yield 'Society One' => ['api-personal-society-one', 'society-credit-check-001'];
    yield 'Plenti' => ['api-personal-plenti', 'plenti-privacy-001'];
    yield 'Wisr' => ['nod-personal-wisr', 'wisr-meets-eligibility-001'];
});

function prepFlowConfig($application, $flowConfigSlug = 'test-flow-slug')
{
    $flow = Flow::factory()->create(['slug' => $flowConfigSlug]);
    $status = $application->flowStatuses()->create();
    $status->flow()->associate($flow)->save();

    $layout = Layout::factory()->create();
    collect(['First', 'Second', 'Third', 'Fourth', 'Fifth'])
        ->map(fn ($name, $key): Step => Step::make([
            'name' => $name,
            'index' => $key + 1,
        ]))
        ->each(function (Step $step) use ($layout, $flow) {
            $step->flow()->associate($flow);
            $step->layout()->associate($layout);
            $step->save();
        });
    $flow->update([
        'config' => Flow::configuration($flow->id),
    ]);

    return $flow;
}
