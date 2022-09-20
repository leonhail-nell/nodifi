<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException;
use App\Nodifi\Lenders\Credentials\NowFinance\Personal as NowFinancePersonal;
use App\Nodifi\Lenders\Credentials\Plenti\Personal as PlentiPersonal;
use App\Nodifi\Lenders\Credentials\SocietyOne\Personal as SocietyOnePersonal;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 */
class LenderFlowServiceTest extends TenantedTestCase
{
    /**
     * @test
     * @dataProvider lenderFlowProvider
     */
    public function it_resolves_the_application_lender_flow_when_credentials_exist(
        string $credentialClass,
        array $settings,
        string $state,
        string $connectorType,
        string $flow
    ) {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'target-lender',
            $state,
        ])->create();

        tap($application->owner->ownedConnectors()->create([
            'active' => true,
            'settings' => call_user_func_array([$credentialClass, 'make'], [$settings]),
        ]), function (Connector $connector) use ($connectorType) {
            $connector->type()->associate(
                ConnectorType::firstWhere('slug', $connectorType)
            )->save();
        });

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertOk()
            ->assertJsonFragment([
                'flow' => $flow,
            ]);

        Event::assertDispatched(
            TriggeredService::class,
            fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
        );
    }

    /** @test */
    public function it_handles_inactive_credentials()
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'target-lender',
            'with-loan-selected-lender-now-finance',
        ])->create();

        tap($application->owner->ownedConnectors()->create([
            'active' => false,
            'settings' => NowFinancePersonal::make(['token-key' => 'the user token key']),
        ]), function (Connector $connector) {
            $connector->type()->associate(
                ConnectorType::firstWhere('slug', ConnectorType::NOW_FINANCE_PERSONAL)
            )->save();
        });

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertStatus(422)
            ->assertJson([
                'message' => CredentialsException::noActiveCredentials()->getMessage(),
            ]);

        Event::assertDispatched(
            TriggeredService::class,
            fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
        );
    }

    /** @test */
    public function it_requires_an_application()
    {
        Event::fake(TriggeredService::class);

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => '',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('application');

        Event::assertNotDispatched(TriggeredService::class);
    }

    /** @test */
    public function it_handles_missing_credentials()
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'target-lender',
            'with-loan-selected-lender-now-finance',
        ])->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertStatus(422)
            ->assertJson([
                'message' => CredentialsException::noActiveCredentials()->getMessage(),
            ]);

        Event::assertDispatched(
            TriggeredService::class,
            fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
        );
    }

    /** @test */
    public function it_handles_no_selected_lender_quote_algorithm()
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'target-lender',
        ])->create();

        $application->loan()->save(
            FactoryHelpers::factory('loans')->make([
                'selected_lender_quote_algorithm_slug' => null,
            ])
        );

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertStatus(422)
            ->assertJson([
                'message' => CredentialsException::noLenderQuoteAlgorithm()->getMessage(),
            ]);

        Event::assertDispatched(
            TriggeredService::class,
            fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
        );
    }

    /** @test */
    public function it_handles_no_associated_connector_type()
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'target-lender',
        ])->create();

        FactoryHelpers::factory('lender-quote-algorithms')->create([
            'slug' => 'definitely-exists-without-connector-type',
        ]);

        $application->loan()->save(
            FactoryHelpers::factory('loans')->make([
                'selected_lender_quote_algorithm_slug' => 'definitely-exists-without-connector-type',
            ])
        );

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertStatus(422)
            ->assertJson([
                'message' => CredentialsException::noAssociatedConnectorType()->getMessage(),
            ]);

        Event::assertDispatched(
            TriggeredService::class,
            fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
        );
    }

    public function applicationTargetProvider(): iterable
    {
        yield 'Assister' => ['target-assister'];
        yield 'Other' => ['target-other'];
        yield 'None' => ['target-none'];
    }

    /** @test */
    public function it_handles_disallowed_access()
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'target-lender',
        ])->create();

        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertForbidden();

        Event::assertNotDispatched(TriggeredService::class);
    }

    public function lenderFlowProvider(): iterable
    {
        yield 'Now Finance' => [
            NowFinancePersonal::class,
            ['token-key' => 'connector token key'],
            'with-loan-selected-lender-now-finance',
            'connector-submission-personal-now-finance',
            'lender-submission-now-finance',
        ];

        yield 'Plenti - Personal' => [
            PlentiPersonal::class,
            ['partner-id' => 'connector partner personal id'],
            'with-loan-selected-lender-plenti-personal',
            'connector-submission-personal-plenti',
            'lender-submission-plenti',
        ];

        yield 'Society One' => [
            SocietyOnePersonal::class,
            ['aggregator-id' => 'connector aggregator id', 'broker-id' => 'connector broker id', 'api-key' => 'connector api key'],
            'with-loan-selected-lender-society-one',
            'connector-submission-personal-society-one',
            'lender-submission-society-one',
        ];
    }
}
