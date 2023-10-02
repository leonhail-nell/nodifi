<?php

namespace Tests\Feature\Services;

use App\Enums\LenderSlug;
use App\Events\Services\TriggeredService;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Loan;
use App\Nodifi\CalculationEngine;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

/**
 * @group Services
 * @group LenderConnectors
 */
class LenderFlowServiceTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider lenderFlowProvider
     */
    public function it_resolves_the_application_lender_flow_when_credentials_exist(
        string $credentialClass,
        array $settings,
        string $lender,
        string $connectorType,
        string $flow
    ): void {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->targetLender()->consumerIndividual()->create();

        $this->updateToPersonalLoanAndLender($application, $lender);

        tap($application->owner->ownedConnectors()->create([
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
    public function it_handles_inactive_credentials(): void
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->targetLender()->consumerIndividual()->create();

        $this->updateToPersonalLoanAndLender($application, 'api-personal-now-finance');

        tap($application->owner->ownedConnectors()->forceCreate([
            'settings' => NowFinance::make(['token-key' => 'the user token key']),
            'deleted_at' => Date::now(),
        ]), function (Connector $connector) {
            $connector->type()->associate(
                ConnectorType::firstWhere('slug', ConnectorType::NOW_FINANCE)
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
    public function it_requires_an_application(): void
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
    public function it_handles_missing_credentials(): void
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->targetLender()->consumerIndividual()->create();

        $this->updateToPersonalLoanAndLender($application, 'api-personal-now-finance');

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
    public function it_handles_no_selected_lender_quote_algorithm(): void
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->targetLender()->consumerIndividual()->create();

        $this->updateToPersonalLoanAndLender($application, null);

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertStatus(422)
            ->assertJson([
                'message' => CredentialsException::noLenderSelected()->getMessage(),
            ]);

        Event::assertDispatched(
            TriggeredService::class,
            fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
        );
    }

    /** @test */
    public function it_handles_no_associated_connector_type(): void
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->targetLender()->consumerIndividual()->create();

        LenderQuoteAlgorithm::factory()->create([
            'slug' => 'definitely-exists-without-connector-type',
        ]);

        $this->updateToPersonalLoanAndLender($application, 'definitely-exists-without-connector-type');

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
    public function it_handles_disallowed_access(): void
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->targetLender()->create();

        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertForbidden();

        Event::assertNotDispatched(TriggeredService::class);
    }

    /** @test */
    public function it_handles_pepper_consumer()
    {
        Passport::actingAs($actor = $this->resolveActor('admin'));

        $application = Application::factory()
            ->targetAssister()
            ->withCreditOfficer()
            ->has(Loan::factory([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper->value)->value('id'),
            ])->consumer())
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        CalculationEngine::calculateValuesInApplication($application);

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertOk()
            ->assertJsonFragment([
                'flow' => 'lender-submission-pepper',
            ]);
    }

    /** @test */
    public function it_handles_pepper_commercial()
    {
        Passport::actingAs($actor = $this->resolveActor('admin'));

        $application = Application::factory()
            ->targetAssister()
            ->withCreditOfficer()
            ->has(Loan::factory([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper->value)->value('id'),
            ])->commercial())
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        CalculationEngine::calculateValuesInApplication($application);

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertOk()
            ->assertJsonFragment([
                'flow' => 'lender-submission-pepper-commercial',
            ]);
    }

    /** @test */
    public function it_resolves_the_application_lender_flow_even_null_value_for_lender_submission_connector_type_id(): void
    {
        Passport::actingAs($actor = $this->resolveActor('admin'));

        $application = Application::factory()
            ->consumerIndividual()
            ->withLoanSelectedLenderPlentiAsset()
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        Connector::factory()->active()->plentiSecured()->create([
            'owner_user_id' => $actor->id,
        ]);

        $application->loan->forceFill([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
        ])->save();

        $application->selectionLenderQuoteAlgorithm()->forceFill([
            'lender_submission_connector_type_id' => null,
        ])->save();

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertOk()
            ->assertJsonFragment([
                'flow' => 'lender-submission-plenti',
            ]);
    }

    /** @test */
    public function it_handles_no_actual_lender_selected(): void
    {
        Event::fake(TriggeredService::class);

        Passport::actingAs($actor = $this->resolveActor('admin'));

        $application = Application::factory()
            ->consumerIndividual()
            ->withLoanSelectedLenderPlentiAsset()
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        Connector::factory()->active()->plentiSecured()->create([
            'owner_user_id' => $actor->id,
        ]);

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertStatus(422)
            ->assertJson([
                'message' => CredentialsException::noLenderSelected()->getMessage(),
            ]);

        Event::assertDispatched(
            TriggeredService::class,
            fn (TriggeredService $event) => $event->eventName === 'run.lenderFlow'
        );
    }

    /** @test */
    public function it_handles_restriction_on_plenti_app_type()
    {
        Passport::actingAs($actor = $this->resolveActor('admin'));

        $application = Application::factory()
            ->targetAssister()
            ->withCreditOfficer()
            ->has(Loan::factory([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
            ])->commercial())
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        CalculationEngine::calculateValuesInApplication($application);

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertStatus(422)
            ->assertJson([
                'message' => 'The selected lender does not support this application type.',
            ]);
    }

    /**
     * @test
     */
    public function it_handles_assister_application_with_no_lender(): void
    {
        Event::fake(TriggeredService::class);

        Passport::actingAs($actor = $this->resolveActor('admin'));

        $application = Application::factory()
            ->consumerIndividual()
            ->targetAssister()
            ->withLoanSelectedLenderPlentiAsset()
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        Connector::factory()->active()->plentiSecured()->create([
            'owner_user_id' => $actor->id,
        ]);

        $this
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertStatus(422)
            ->assertJson([
                'message' => CredentialsException::noLenderSelected()->getMessage(),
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

    public function lenderFlowProvider(): iterable
    {
        yield 'Now Finance' => [
            NowFinance::class,
            ['token-key' => 'connector token key'],
            'api-personal-now-finance',
            'connector-submission-now-finance',
            'lender-submission-now-finance',
        ];

        yield 'Plenti - Unsecured' => [
            PlentiUnsecured::class,
            ['partner-id' => 'connector partner personal id', 'broker-email' => 'plenti.personal@nodifi.test'],
            'api-personal-plenti',
            'connector-submission-plenti-unsecured',
            'lender-submission-plenti',
        ];

        yield 'Society One' => [
            SocietyOne::class,
            ['aggregator-id' => 'connector aggregator id', 'broker-id' => 'connector broker id', 'api-key' => 'connector api key'],
            'api-personal-society-one',
            'connector-submission-society-one',
            'lender-submission-society-one',
        ];
    }

    private function updateToPersonalLoanAndLender(Application $application, ?string $lender): void
    {
        $application->loan->update([
            'loan_type' => 'Unsecured',
            'selected_lender_quote_algorithm_slug' => $lender,
        ]);

        CalculationEngine::calculateValuesInApplication($application);
    }
}
