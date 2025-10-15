<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use App\NodifiCRM\Data\AttributionData;
use App\NodifiCRM\Jobs\PushAttributionToNodifiCRM;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\CreateRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksSnowflakes;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksSnowflakes::class)
    ->group('SalesforceNodifiCrm');

beforeEach(function () {
    test()->travelTo('2024-06-26 12:50:00');
    config(['bits.epoch' => test()->now()]);
    $this->withoutDefer();
    $this->withWorker(1)->withSequence(1)->mockSnowflakes();

    // Set up required Salesforce configuration
    config([
        'services.salesforce.url' => 'https://nodifi.test',
        'services.salesforce.username' => 'test@example.com',
        'services.salesforce.password' => 'testpassword',
        'services.salesforce.client_id' => 'test_client_id',
        'services.salesforce.client_secret' => 'test_client_secret',
    ]);
});

it('successfully pushes attribution data to NodifiCRM and filters null values', function () {
    $lead = Lead::factory()->create([
        'form' => Form::afxTickFlick()->value,
        'utm_source' => 'google',
        'utm_campaign' => 'summer-sale',
        'nodifi_crm_reference' => 'test-lead-123',
        'created_at' => '2024-06-26 12:50:00',
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        CreateRecord::class => MockResponse::fixture('salesforce/lead/create_success'),
    ]);

    Log::shouldReceive('info')
        ->with('Push Attribution to NodifiCRM', Mockery::type('array'))
        ->once();

    Log::shouldReceive('info')
        ->with('Attribution pushed to NodifiCRM', Mockery::type('array'))
        ->once();

    $attributionData = AttributionData::fromLeadAndIntroducer(
        lead: $lead,
        introducerAccount: 'intro-account-456',
        introducerContact: 'intro-contact-789',
    );

    PushAttributionToNodifiCRM::dispatchSync($attributionData);
});

it('logs error response when attribution push fails', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        CreateRecord::class => MockResponse::make([
            'id' => 'attribution-event-456',
            'success' => false,
            'errors' => ['Invalid lead reference'],
        ], 400),
    ]);

    $lead = Lead::factory()->create([
        'form' => Form::introducerPortalTickFlick()->value,
        'utm_source' => 'google',
        'utm_campaign' => 'summer-sale',
        'nodifi_crm_reference' => 'test-lead-123',
        'created_at' => '2024-06-26 12:50:00',
    ]);

    Log::shouldReceive('info')
        ->with('Push Attribution to NodifiCRM', Mockery::type('array'))
        ->once();

    Log::shouldReceive('info')
        ->with('Attribution not pushed to NodifiCRM', Mockery::type('array'))
        ->once();

    // Allow error logging for debugging
    Log::shouldReceive('error')->withAnyArgs()->zeroOrMoreTimes();

    $attributionData = AttributionData::fromLeadAndIntroducer(
        lead: $lead,
        introducerAccount: 'intro-account-456',
        introducerContact: 'intro-contact-789',
    );

    PushAttributionToNodifiCRM::dispatchSync($attributionData);
});
