<?php

declare(strict_types=1);

namespace Tests\Feature\Ultimo;

use App\Enums\Crm;
use App\Jobs\Ultimo\SyncApplicationToUltimo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Facades\Bus;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class,
)
    ->group('SalesforceUltimo');

it('syncs application information to an opportunity', function () {
    $this->mockForrest(function ($mock) {
        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/25')->andReturn([
            'Id' => '7385783',
        ])->once();

        $mock->shouldReceive('sobjects')->with('Opportunity/7385783', [
            'method' => 'PATCH',
            'body' => [
                'Lender__c' => 'ANZ',
                'Amount' => 5673.23,
                'NetAmountFinanced__c' => 36113.0,
                'StageName' => 'Draft',
                'SubStage__c' => 'Active',
            ],
        ])->once();
    });

    $lender = Lender::firstWhere('slug', 'anz');

    $application = Application::factory()->consumerIndividual()->create([
        'id' => 25,
        'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
    ]);

    $application->loan->forceFill([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_lender_id' => $lender->id,
    ])->save();

    $application->group->forceFill([
        'crm' => Crm::Ultimo,
    ])->save();

    $application->group->forceFill(['crm' => Crm::Ultimo])->save();

    SyncApplicationToUltimo::dispatch($application);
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

    $sync ? Bus::assertDispatched(SyncApplicationToUltimo::class) : Bus::assertNotDispatched(SyncApplicationToUltimo::class);
})->with(function () {
    yield [
        'crm' => Crm::MyCRM,
        'sync' => false,
    ];

    yield [
        'crm' => Crm::Ultimo,
        'sync' => true,
    ];
});
