<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Lodata\Models\FinancialLog as OdataFinancialLog;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Nodifi\Enum\Kinds\FinancialLog;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\Webhooks\Jobs\DispatchFinancialLogWebhook;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Queue;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        DispatchFinancialLogWebhook::class,
        SyncTRODataToNodifiCrm::class,
    ]);
});

it('correctly sets padding length for reference field', function () {
    expect(OdataFinancialLog::make())->reference->toHaveLength(8);
});

it('correctly sets padding format for reference field', function () {
    expect(OdataFinancialLog::make([
        'reference' => 1001,
    ]))->reference->toBe('00001001');
});

it('has relationship to kind', function () {
    expect(
        OdataFinancialLog::make()
            ->kind()->associate(Kind::find('61-2'))
    )->kind()->exists()->toBeTrue();
});

it('correctly sets kind name', function (string $kindId, string $expectedKind) {
    expect(
        OdataFinancialLog::make()
            ->kind()->associate(Kind::find($kindId))
    )->kind_name->toBe($expectedKind);
})->with([
    'Origination Fee' => [
        'kindId' => '61-2',
        'expectedKind' => 'Origination Fee',
    ],
    'Brokerage' => [
        'kindId' => '61-3',
        'expectedKind' => 'Brokerage',
    ],
    'Referral Fee' => [
        'kindId' => '61-8',
        'expectedKind' => 'Referral Fee',
    ],
    'Aggregator Commission' => [
        'kindId' => '61-4',
        'expectedKind' => 'Aggregator Commission',
    ],
]);

it('correctly sets gst', function ($amount, $gst): void {
    expect(
        OdataFinancialLog::make([
            'expected_value_ex_gst' => $amount,
        ])->gst
    )->toBe($gst);
})->with([
    '10000' => [10000, 1000.0],
    '4545.45' => [4545.45, 454.55],
    '7999.99' => [7999.99, 800.0],
]);

it('correctly sets expected total inc gst', function ($amount, $gst): void {
    expect(
        OdataFinancialLog::make([
            'expected_value_ex_gst' => $amount,
        ])->expected_total_inc_gst
    )->toBe($gst);
})->with([
    '10000' => [10000, 11000.0],
    '4545.45' => [4545.45, 5000.0],
    '7999.99' => [7999.99, 8799.99],
]);

it('correctly passes settlement date through', function (): void {
    $application = Application::factory()->create(['settlement_date' => '2022-01-01']);

    expect(
        OdataFinancialLog::make([
            'application_id' => $application->id,
        ])->date_settled
    )->toBeInstanceOf(CarbonInterface::class);
});

it('correctly passes settlement date through if null', function (): void {
    $application = Application::factory()->create(['settlement_date' => null]);

    expect(
        OdataFinancialLog::make([
            'application_id' => $application->id,
        ])->date_settled
    )->toBeNull();
});

it('correctly sets expected_value_ex_gst using POST method', function (
    mixed $expectedValueExGst,
    mixed $expectedGst,
): void {
    $application = Application::factory()->owned($user = $this->resolveActor('user'))->create();
    $this->actingAs($user);

    $reponse = postJson('/odata/FinancialLogs', [
        'application_id' => $application->id,
        'kind_id' => FinancialLog::brokerage(),
        'expected_value_ex_gst' => $expectedValueExGst,
    ])->assertCreated();

    ob_start();
    $reponse->sendContent();
    $content = ob_get_clean();

    expect(json_decode($content))
        ->expected_value_ex_gst->toBe($expectedGst);
})->with([
    'integer' => [450, 450],
    'float' => [123.25, 123.25],
    'zero float' => [0.50, .5],
    'zero' => [0, 0],
    'null' => [null, null],
]);

it('correctly sets gst using POST method', function (
    mixed $expectedValueExGst,
    mixed $expectedGst,
): void {
    $application = Application::factory()->owned($user = $this->resolveActor('user'))->create();
    $this->actingAs($user);

    $reponse = postJson('/odata/FinancialLogs', [
        'application_id' => $application->id,
        'kind_id' => FinancialLog::brokerage(),
        'expected_value_ex_gst' => $expectedValueExGst,
    ])->assertCreated();

    ob_start();
    $reponse->sendContent();
    $content = ob_get_clean();

    expect(json_decode($content))
        ->gst->toBe($expectedGst);
})->with([
    'integer' => [450, 45],
    'float' => [123.25, 12.33],
    'zero float' => [0.50, 0.05],
    'zero' => [0, 0],
    'null' => [null, 0],
]);

it('correctly sets expected total inc gst using POST method', function (
    mixed $expectedValueExGst,
    mixed $expectedGst,
): void {
    $application = Application::factory()->owned($user = $this->resolveActor('user'))->create();
    $this->actingAs($user);

    $reponse = postJson('/odata/FinancialLogs', [
        'application_id' => $application->id,
        'kind_id' => FinancialLog::brokerage(),
        'expected_value_ex_gst' => $expectedValueExGst,
    ])->assertCreated();

    ob_start();
    $reponse->sendContent();
    $content = ob_get_clean();

    expect(json_decode($content))
        ->expected_total_inc_gst->toBe($expectedGst);
})->with([
    'integer' => [450, 495],
    'float' => [123.25, 135.58],
    'zero float' => [0.50, 0.55],
    'zero' => [0, 0],
    'null' => [null, 0],
]);

it('correctly updates expected_value_ex_gst using PATCH method', function (): void {
    $application = Application::factory()->owned($user = $this->resolveActor('user'))->create();
    $this->actingAs($user);

    postJson('/odata/FinancialLogs', [
        'application_id' => $application->id,
        'kind_id' => FinancialLog::brokerage(),
        'expected_value_ex_gst' => 450,
    ])->assertCreated();

    $reponse = patchJson("/odata/FinancialLogs/{$application->financialLogs->first()->id}", [
        'expected_value_ex_gst' => 150.23,
    ])->assertOk();

    ob_start();
    $reponse->sendContent();
    $financialLog = json_decode(ob_get_clean());

    expect($financialLog)
        ->expected_value_ex_gst->toBe(150.23);
});

it('can have a pdf url set', function () {
    $application = Application::factory()->owned($user = $this->resolveActor('user'))->create();
    $this->actingAs($user);

    postJson('/odata/FinancialLogs', [
        'application_id' => $application->id,
        'kind_id' => FinancialLog::brokerage(),
        'expected_value_ex_gst' => 450,
        'pdf_url' => 'https://filestorage.test/document.pdf',
    ])->assertCreated();

    $this->assertDatabaseHas('financial_logs', [
        'application_id' => $application->id,
        'pdf_url' => 'https://filestorage.test/document.pdf',
    ]);
});
