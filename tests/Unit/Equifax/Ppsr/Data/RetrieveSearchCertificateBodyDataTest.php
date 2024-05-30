<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\RetrieveSearchCertificateBodyData;
use App\Equifax\Ppsr\Data\RetrieveSearchCertificateData;
use App\Equifax\Ppsr\Data\RetrieveSearchCertificateRequestTypeData;
use App\Models\Application\PpsrDetail;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps retrieve search certificate body array correctly', function () {
    $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create()->first();
    $ppsrDetail->equifaxReport->update([
        'id' => '917307117410582528',
    ]);

    expect($dto = RetrieveSearchCertificateBodyData::fromPpsrDetailModel($ppsrDetail))
        ->toArray()
        ->toMatchSnapshot();
});

it('maps retrieve search certificate body objects correctly', function () {
    $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create()->first();
    $ppsrDetail->equifaxReport->update([
        'id' => '917307117410582528',
    ]);

    expect($dto = RetrieveSearchCertificateBodyData::fromPpsrDetailModel($ppsrDetail))
        ->toBeInstanceOf(RetrieveSearchCertificateBodyData::class)
        ->retrieveSearchCertificateRequest->toBeInstanceOf(RetrieveSearchCertificateData::class)
        ->and($dto->retrieveSearchCertificateRequest->retrieveSearchCertificateRequestType)
        ->toBeInstanceOf(RetrieveSearchCertificateRequestTypeData::class)
        ->customersRequestMessageId->toBe($ppsrDetail->equifaxReport->id)
        ->customersUserDefinedFields->toBeEmpty()
        ->searchCertificateNumber->toBe('0000123456');
});
