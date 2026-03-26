<?php

declare(strict_types=1);

use App\Actions\Applications\GenerateBidPdf;
use App\Events\Bid\GeneratedPdf;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Group;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\MyCRM\Requests\Brokers\GetBrokerTopLendersRequest;
use Illuminate\Support\Facades\Event;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('fires GeneratedPdf event after generating the PDF', function () {
    Event::fake([GeneratedPdf::class]);

    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
    ]);

    $actor = $this->resolveActor('user');

    $actor->update([
        'first_name' => 'John',
        'last_name' => 'Doe',
        'mycrm_id' => '123456',
    ]);

    $group = tap(Group::factory()->create([
        'abn' => '22233445566',
        'email' => 'bobs@finance.com',
        'address' => '12 Lightsview',
        'suburb' => 'Lightsview',
        'state' => 'SA',
        'postcode' => '5070',
    ]), fn (Group $group) => $group->users()->attach($actor));

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($actor)
        ->create(['group_id' => $group->id]);

    $application->loan_writer->userSetting->update([
        'can_use_document_data_via_mycrm' => false,
    ]);

    $bid = $application->bid()->save(
        Bid::factory()->make()->forceFill([
            'application_id' => $application->id,
        ])
    );

    $bid->bidLenders()->save(BidLender::factory()->make([
        'lender_name' => 'Plenti',
    ]));

    $bid->bidLenders()->save(BidLender::factory()->alternative()->make([
        'lender_name' => 'Macquarie',
    ]));

    app(GenerateBidPdf::class)->__invoke($application->refresh());

    Event::assertDispatched(fn (GeneratedPdf $event) => expect($event)->application->is($application)->toBeTrue());
});
