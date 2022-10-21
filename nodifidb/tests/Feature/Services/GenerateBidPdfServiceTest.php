<?php

namespace Tests\Feature\Services;

use App\Events\Application\Updated;
use App\Events\Bid\GeneratedPdf;
use App\Http\Controllers\SalesforceDataController;
use App\Jobs\ApplicationBidToGoogleSheet;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\MocksGuzzle;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class GenerateBidPdfServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MocksGuzzle;

    /** @test */
    public function it_can_run_the_bid_pdf_service()
    {
        Event::fake([GeneratedPdf::class, Updated::class]);

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        /* @var \App\User $user */
        Passport::actingAs($user = FactoryHelpers::factory('users')->states('active')->create([
            'username' => 'testing.bidbroker.065099',
        ]));

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create([
            'owner_user_id' => $user->id,
        ]);

        $bid = $application->bid()->save(
            FactoryHelpers::factory('bids')->make()->forceFill([
                'application_id' => $application->id,
            ])
        );
        $bid->bidLenders()->save(
            FactoryHelpers::factory('bid-lenders')->make([
                'lender_name' => 'Plenti',
            ])
        );
        $bid->bidLenders()->save(
            FactoryHelpers::factory('bid-lenders')->state('alternative')->make([
                'lender_name' => 'Macquarie',
            ])
        );

        $this
            ->patchJson(route('api:v1:applications.update', [$application->id, 'run-bid', 'include' => 'bid']), [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->id,
                ],
            ], $this->authenticateAs($user))
            ->assertOk();

        Event::assertDispatched(GeneratedPdf::class, function (GeneratedPdf $event) {
            return $event->eventName === 'run.bid';
        });
    }

    /** @test */
    public function it_should_dispatch_application_bid_to_google_sheet_job()
    {
        Event::fake([Updated::class]);

        Bus::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        /* @var \App\User $user */
        Passport::actingAs($user = FactoryHelpers::factory('users')->states('active')->create([
            'username' => 'testing.bidbroker.065099',
        ]));

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create([
            'owner_user_id' => $user->id,
        ]);

        $bid = $application->bid()->save(
            FactoryHelpers::factory('bids')->make()->forceFill([
                'application_id' => $application->id,
            ])
        );
        $bid->bidLenders()->save(
            FactoryHelpers::factory('bid-lenders')->make([
                'lender_name' => 'Plenti',
            ])
        );
        $bid->bidLenders()->save(
            FactoryHelpers::factory('bid-lenders')->state('alternative')->make([
                'lender_name' => 'Macquarie',
            ])
        );

        $this
            ->patchJson(route('api:v1:applications.update', [$application->id, 'run-bid', 'include' => 'bid']), [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->id,
                ],
            ], $this->authenticateAs($user))
            ->assertOk();

        Bus::assertDispatched(ApplicationBidToGoogleSheet::class, function (ApplicationBidToGoogleSheet $job) use ($application) {
            return $job->application->is($application);
        });
    }
}
