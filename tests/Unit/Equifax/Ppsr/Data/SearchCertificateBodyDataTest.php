<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\ObtainSearchCertificateBodyData;
use App\Models\Application\PpsrDetail;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps search certificate body array correctly', function () {
    $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create()->first();
    $ppsrDetail->equifaxReport->update([
        'id' => '917307119547437056',
    ]);
    expect(ObtainSearchCertificateBodyData::fromPpsrDetailModel($ppsrDetail))
        ->toArray()
        ->toMatchSnapshot();
});
