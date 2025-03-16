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
use Mockery\MockInterface;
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
            'trigger_assister_submission' => false,
        ]);

    $this->owner = $this->coPilotHub->group->groupAppManagers()->first();
    $this->owner->update(['first_name' => 'Hub', 'last_name' => 'Owner']);

    config([
        'bits.epoch' => test()->now(),
        'services.salesforce_nodificrm.record_types.finance_opportunity' => 'finance-opportunity-id',
    ]);

    $this->withWorker(1)->withSequence(1)->mockSnowflakes();
});

describe(SyncReferredByApplication::class, function () {
    it('should skip sync if referrer does not use NodifiCRM', function () {
        Log::shouldReceive('info')->with('Referrer does not use NodifiCRM, skipping sync')->once();

        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldNotHaveBeenCalled();
        });

        $application = Application::factory()
            ->coPilotApplication()
            ->createQuietly();

        SyncReferredByApplication::dispatchSync($application);
    });

    it('should skip sync if application is not a Co-Pilot application', function () {
        Log::shouldReceive('info')->with('Only a Co-Pilot can be synced to NodifiCRM, skipping sync')->once();

        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldNotHaveBeenCalled();
        });

        $application = Application::factory()
            ->withTickNFlick()
            ->for(User::factory()
                ->withDefaultGroup([
                    'crm' => Crm::NodifiCRM,
                ])
                ->groupAppManager()
                ->referralAgreementExecutor()
                ->create(),
                'referredBy'
            )->createQuietly();

        SyncReferredByApplication::dispatchSync($application);
    });

    it('should skip sync if existing referrer opportunity not found', function () {
        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/885042140821524480')->andReturnNull();
        });

        $application = Application::factory()
            ->coPilotApplication()
            ->createQuietly([
                'id' => '885042140821524480',
            ]);

        $application->referredBy->defaultGroup->forceFill([
            'crm' => Crm::NodifiCRM,
        ])->save();

        Log::shouldReceive('info')->with('Existing referrer opportunity not found', ['application' => $application->id])->once();

        SyncReferredByApplication::dispatchSync($application);
    });

    it('will update the existing application with referrer application data show it shows as a co-pilot in NodifiCRM', function () {
        $this->mockNodifiCrm(function (MockInterface $mock) {
            $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/885042140821524480')->andReturn([
                'Id' => '0059200000B4ZbxBAT',
            ]);

            $mock->shouldReceive('sobjects')->with('Opportunity/0059200000B4ZbxBAT', [
                'method' => 'PATCH',
                'body' => [
                    'CoPilotActive__c' => true,
                    'ReferralHubOwner__c' => 'Hub Owner',
                    'ReferralHubName__c' => 'LMGAF Co-Pilot',
                    'BrokerGroupID__c' => '135170',
                    'StageName' => 'Submitted',
                    'EnquiryNumber__c' => '',
                    'Lender__c' => null,
                    'Amount' => 2_644,
                    'NetAmountFinanced__c' => 39_000,
                    'SettlementDate__c' => null,
                    'LoanTerm__c' => 60,
                    'BalloonAmount__c' => 2_000,
                    'ApprovalDate__c' => null,
                ],
            ]);
        });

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
