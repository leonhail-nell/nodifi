<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LenderFlowServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_resolves_the_application_lender_flow_when_credentials_exist()
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            'target-lender',
            'with-loan-selected-lender-now-finance',
        ])->create();

        tap($application->owner->ownedConnectors()->create([
            'active' => true,
            'settings' => ['token-key' => 'the user token key'],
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
            ->assertOk()
            ->assertJsonFragment([
                'flow' => 'lender-submission-now-finance',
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
            'settings' => ['token-key' => 'the user token key'],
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

    /**
     * @test
     * @dataProvider applicationTargetProvider
     */
    public function it_handles_application_targeting_something_other_than_lender(string $target)
    {
        Event::fake(TriggeredService::class);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'owned',
            $target,
        ])->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->withoutExceptionHandling()
            ->postJson(route('run-service', 'lender-flow'), [
                'application' => $application->guid,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('application');

        Event::assertNotDispatched(TriggeredService::class);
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
}
