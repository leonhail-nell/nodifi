<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Lodata\Models\FinancialLog as OdataFinancialLog;
use App\Models\Application\Kind;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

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
