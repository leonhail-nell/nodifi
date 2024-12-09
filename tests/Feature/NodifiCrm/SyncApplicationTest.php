<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Omniphx\Forrest\Exceptions\SalesforceException;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class,
)
    ->group('SalesforceNodifiCrm');

it('syncs application information to an opportunity', function () {
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/25')->andReturn([
            'Id' => '7385783',
        ])->once();

        $mock->shouldReceive('sobjects')->with('Opportunity/7385783', [
            'method' => 'PATCH',
            'body' => [
                'Lender__c' => 'ANZ',
                'Amount' => 6673.23,
                'NetAmountFinanced__c' => 66419.0,
                'StageName' => 'Draft',
                'SubStage__c' => 'Active',
                'SettlementDate__c' => '2024-02-28',
                'LoanTerm__c' => 72,
                'BalloonAmount__c' => 999.99,
                'ApprovalDate__c' => '2024-04-19',
                'PartnerSplit__c' => 39000.00,
            ],
        ])->once();
    });

    $lender = Lender::firstWhere('slug', 'anz');

    $application = Application::factory()->consumerIndividual()->create([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        'settlement_date' => Date::create('2024-02-28'),
        'approval_date' => Date::create('2024-04-19'),
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
        'actual_lender_id' => $lender->id,
        'actual_term_months' => 72,
        'actual_balloon' => 999.99,
    ])->save();

    $application->group->forceFill([
        'crm' => Crm::NodifiCRM,
    ])->save();

    $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

    SyncApplicationToNodifiCrm::dispatch($application);
});

it('only syncs to ultimo crm', function (Crm $crm, bool $sync) {
    Bus::fake();

    $lender = Lender::firstWhere('slug', 'anz');

    $application = Application::factory()->consumerIndividual()->create([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_lender_id' => $lender->id,
    ])->save();

    $application->group->crm = $crm;
    $application->group->save();

    $application->update(['status' => ApplicationStatus::approved()]);

    $sync ? Bus::assertDispatched(SyncApplicationToNodifiCrm::class) : Bus::assertNotDispatched(SyncApplicationToNodifiCrm::class);
})->with(function () {
    yield [
        'crm' => Crm::MyCRM,
        'sync' => false,
    ];

    yield [
        'crm' => Crm::NodifiCRM,
        'sync' => true,
    ];
});

it('syncs application information to an opportunity with no settlement date', function () {
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/25')->andReturn([
            'Id' => '7385783',
        ])->once();

        $mock->shouldReceive('sobjects')->with('Opportunity/7385783', [
            'method' => 'PATCH',
            'body' => [
                'Lender__c' => 'ANZ',
                'Amount' => 6673.23,
                'NetAmountFinanced__c' => 66419.0,
                'StageName' => 'Draft',
                'SubStage__c' => 'Active',
                'SettlementDate__c' => null,
                'LoanTerm__c' => 60,
                'BalloonAmount__c' => null,
                'ApprovalDate__c' => '2024-04-19',
                'PartnerSplit__c' => 39000.00,
            ],
        ])->once();
    });

    $lender = Lender::firstWhere('slug', 'anz');

    $application = Application::factory()->consumerIndividual()->create([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        'settlement_date' => null,
        'approval_date' => Date::create('2024-04-19'),
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
        'actual_lender_id' => $lender->id,
        'actual_term_months' => 60,
        'actual_balloon' => null,
    ])->save();

    $application->group->forceFill([
        'crm' => Crm::NodifiCRM,
    ])->save();

    $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

    SyncApplicationToNodifiCrm::dispatch($application);
});

it('handles salesforce exception error when opportunity is not found', function () {
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/25')->andThrow(new SalesforceException(
            message: 'Not Found',
            e: new ClientException(
                message: 'Not Found',
                request: new Request('GET', 'some-url'),
                response: new Response(404))
        )
        )->once();
    });

    $application = Application::factory()->consumerIndividual()->create([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        'settlement_date' => null,
        'approval_date' => Date::create('2024-04-19'),
    ]);

    $application->group->forceFill([
        'crm' => Crm::NodifiCRM,
    ])->save();

    $application->group->forceFill(['crm' => Crm::NodifiCRM])->save();

    SyncApplicationToNodifiCrm::dispatch($application);
});

it('maps a stage to valid substages', function () {
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/25')->andReturn([
            'Id' => '7385783',
        ])->once();

        $mock->shouldReceive('sobjects')->with('Opportunity/7385783', [
            'method' => 'PATCH',
            'body' => [
                'Lender__c' => 'ANZ',
                'Amount' => 6673.23,
                'NetAmountFinanced__c' => 39000.0,
                'StageName' => 'Closed - Won',
                'SubStage__c' => 'Closed Won',
                'SettlementDate__c' => null,
                'LoanTerm__c' => 72,
                'BalloonAmount__c' => 999.99,
                'ApprovalDate__c' => null,
                'PartnerSplit__c' => 39000.00,
            ],
        ])->once();
    });

    $lender = Lender::firstWhere('slug', 'anz');

    // Needs to be created quietly because otherwise, the Job will fire early.
    $application = Application::factory()->consumerIndividual()->createQuietly([
        'id' => 25,
        'group_id' => Group::factory()->nodifiCrm()->create(),
        'status' => ApplicationStatus::closedWon(),
        'stage' => ApplicationStage::won(),
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
        'actual_lender_id' => $lender->id,
        'actual_term_months' => 72,
        'actual_balloon' => 999.99,
    ])->saveQuietly();

    SyncApplicationToNodifiCrm::dispatch($application);
});
