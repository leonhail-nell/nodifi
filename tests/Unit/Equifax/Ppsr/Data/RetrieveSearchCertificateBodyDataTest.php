<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\RetrieveSearchCertificateBodyData;
use App\Models\Application\PpsrDetail;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps retrieve search certificate body array correctly', function () {
    $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create()->first();
    $ppsrDetail->equifaxReport->update([
        'id' => '917307117410582528',
    ]);

    expect(RetrieveSearchCertificateBodyData::fromPpsrDetailModel($ppsrDetail))
        ->toArray()
        ->toMatchSnapshot();
});
