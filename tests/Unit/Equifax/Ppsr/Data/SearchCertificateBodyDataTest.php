<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\ObtainSearchCertificateBodyData;
use App\Equifax\Ppsr\Data\RequestSearchCertificateData;
use App\Equifax\Ppsr\Data\SearchCertificateData;
use App\Models\Application\PpsrDetail;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps search certificate body array correctly', function () {
    $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create()->first();
    $ppsrDetail->equifaxReport->update([
        'id' => '917307119547437056',
    ]);
    expect($dto = ObtainSearchCertificateBodyData::fromPpsrDetailModel($ppsrDetail))
        ->toArray()
        ->toMatchSnapshot();
});

it('maps search certificate body objects correctly', function () {
    $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create()->first();
    $ppsrDetail->equifaxReport->update([
        'id' => '917307119547437056',
    ]);
    expect($dto = ObtainSearchCertificateBodyData::fromPpsrDetailModel($ppsrDetail))
        ->toBeInstanceOf(ObtainSearchCertificateBodyData::class)
        ->obtainSearchCertificateRequest->toBeInstanceOf(SearchCertificateData::class)
        ->and($dto->obtainSearchCertificateRequest->requestSearchCertificateRequestType)
        ->toBeInstanceOf(RequestSearchCertificateData::class)
        ->customersRequestMessageId->toBe($ppsrDetail->equifaxReport->id)
        ->customersUserDefinedFields->toBeEmpty()
        ->searchNumber->toBe('0000123456');
});
