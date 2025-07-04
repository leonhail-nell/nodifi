<?php

declare(strict_types=1);

use App\Events\Application\Updated;
use App\Events\Bid\GeneratedPdf;
use App\Jobs\ApplicationBidToGoogleSheet;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\User;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksGuzzle::class,
)->group('Services');

it('can run the bid pdf service', function () {
    Event::fake([GeneratedPdf::class, Updated::class]);

    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
    ]);

    /** @var \App\User $user */
    Passport::actingAs($user = User::factory()->active()->create([
        'username' => 'testing.bidbroker.065099',
    ]));

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $user->id,
    ]);

    $bid = $application->bid()->save(
        Bid::factory()->make()->forceFill([
            'application_id' => $application->id,
        ])
    );
    $bid->bidLenders()->save(
        BidLender::factory()->make([
            'lender_name' => 'Plenti',
        ])
    );
    $bid->bidLenders()->save(
        BidLender::factory()->alternative()->make([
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
});

it('should dispatch application bid to google sheet job', function () {
    Event::fake([Updated::class]);

    Bus::fake();

    /** @var \App\User $user */
    Passport::actingAs($user = User::factory()->active()->create([
        'username' => 'testing.bidbroker.065099',
    ]));

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $user->id,
    ]);

    $bid = $application->bid()->save(
        Bid::factory()->make()->forceFill([
            'application_id' => $application->id,
        ])
    );
    $bid->bidLenders()->save(
        BidLender::factory()->make([
            'lender_name' => 'Plenti',
        ])
    );
    $bid->bidLenders()->save(
        BidLender::factory()->alternative()->make([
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
});
