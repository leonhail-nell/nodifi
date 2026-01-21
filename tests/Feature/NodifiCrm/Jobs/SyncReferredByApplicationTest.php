<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\NodifiCRM\Data\ReferredByData;
use App\NodifiCRM\Jobs\SyncReferredByApplication;
use App\User;
use Illuminate\Support\Facades\Log;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\UpdateRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksSnowflakes::class)
    ->group('SalesforceNodifiCrm');

beforeEach(function () {
    test()->travelTo('2024-06-26 12:50:00');

    $this->coPilotHub = ReferralHub::factory()
        ->open()
        ->supportsCoPilots()
        ->withLoanType(ReferralHubLoanType::CommercialAsset)
        ->withLoanType(ReferralHubLoanType::BusinessFunding)
        ->for(Group::factory()->nodifiCrm()->withGroupAppManager()->create(['id' => '196608000000135168']))
        ->create([
            'name' => 'LMGAF Co-Pilot',
        ]);

    $this->owner = $this->coPilotHub->group->groupAppManagers()->first();
    $this->owner->update(['first_name' => 'Hub', 'last_name' => 'Owner']);

    config([
        'bits.epoch' => test()->now(),
        'services.salesforce.instances.nodificrm.record_types.finance_opportunity' => 'finance-opportunity-id',
    ]);

    $this->withWorker(1)->withSequence(1)->mockSnowflakes();
});

describe(SyncReferredByApplication::class, function () {
    it('should skip sync if referrer does not use NodifiCRM', function () {
        Log::shouldReceive('info')->with('Referrer does not use NodifiCRM, skipping sync')->once();

        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_token',
                'instance_url' => 'https://fake.salesforce.com',
            ]),
        ]);

        $application = Application::factory()
            ->coPilotApplication()
            ->createQuietly();

        SyncReferredByApplication::dispatchSync($application);
    });

    it('should skip sync if application is not a Co-Pilot application', function () {
        Log::shouldReceive('info')->with('Only a Co-Pilot can be synced to NodifiCRM, skipping sync')->once();

        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_token',
                'instance_url' => 'https://fake.salesforce.com',
            ]),
        ]);

        $application = Application::factory()
            ->withTickNFlick()
            ->for(User::factory()
                ->withDefaultGroup([
                    'crm' => Crm::NodifiCRM,
                ])
                ->groupAppManager()->active()
                ->referralAgreementExecutor()
                ->create(),
                'referredBy'
            )->createQuietly();

        SyncReferredByApplication::dispatchSync($application);
    });

    it('should skip sync if existing referrer opportunity not found', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_token',
                'instance_url' => 'https://fake.salesforce.com',
            ]),
            ExecuteQuery::class => MockResponse::make([]),
        ]);

        $application = Application::factory()
            ->coPilotApplication()
            ->createQuietly([
                'id' => '885042140821524480',
            ]);

        $application->referredBy->defaultGroup->forceFill([
            'crm' => Crm::NodifiCRM,
        ])->save();

        Log::shouldReceive('info')->with('Existing referrer opportunity not found', ['application' => $application->id, 'opportunity' => null])->once();

        SyncReferredByApplication::dispatchSync($application);
    });

    it('should skip sync if existing referrer opportunity not returned with Id key set', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_token',
                'instance_url' => 'https://fake.salesforce.com',
            ]),
            ExecuteQuery::class => MockResponse::make([[]]),
        ]);

        $application = Application::factory()
            ->coPilotApplication()
            ->createQuietly([
                'id' => '885042140821524480',
            ]);

        $application->referredBy->defaultGroup->forceFill([
            'crm' => Crm::NodifiCRM,
        ])->save();

        Log::shouldReceive('info')->with('Existing referrer opportunity not found', ['application' => $application->id, 'opportunity' => []])->once();

        SyncReferredByApplication::dispatchSync($application);
    });

    it('will update the existing application with referrer application data show it shows as a co-pilot in NodifiCRM', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_token',
                'instance_url' => 'https://fake.salesforce.com',
            ]),
            ExecuteQuery::class => MockResponse::make([
                ['Id' => '0059200000B4ZbxBAT'],
            ]),
            UpdateRecord::class => MockResponse::make([]),
        ]);

        $application = Application::factory()
            ->coPilotApplication($this->coPilotHub)
            ->review()
            ->createQuietly([
                'id' => '885042140821524480',
            ]);

        $application->referredBy->defaultGroup->forceFill([
            'id' => '135170',
            'crm' => Crm::NodifiCRM,
        ])->save();

        Log::shouldReceive('info')
            ->with('Updated existing referrer opportunity', ['data' => ReferredByData::fromApplication($application)->toArray()])
            ->once();

        SyncReferredByApplication::dispatchSync($application);
    });
});
