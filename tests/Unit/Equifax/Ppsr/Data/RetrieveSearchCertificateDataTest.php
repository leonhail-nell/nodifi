<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\RetrieveSearchCertificateData;
use App\Equifax\Ppsr\Data\RetrieveSearchCertificateRequestTypeData;
use App\Models\Application\PpsrDetail;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps retrieve search certificate array correctly', function () {
    expect($dto = RetrieveSearchCertificateData::fromPpsrDetailModel(
        $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create()->first()
    ))
        ->toArray()
        ->toMatchArray([
            'data:RetrieveSearchCertificateRequestType' => [
                'data:CustomersRequestMessageId' => "{$ppsrDetail->equifaxReport->id}",
                'data:CustomersUserDefinedFields' => [],
                'data:SearchCertificateNumber' => '0000123456',
            ]]);
});

it('maps retrieve search certificate object correctly', function () {
    expect($dto = RetrieveSearchCertificateData::fromPpsrDetailModel(
        $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create()->first()
    ))
        ->toBeInstanceOf(RetrieveSearchCertificateData::class)
        ->and($dto->retrieveSearchCertificateRequestType)
        ->toBeInstanceOf(RetrieveSearchCertificateRequestTypeData::class)
        ->customersRequestMessageId->toBe($ppsrDetail->equifaxReport->id)
        ->customersUserDefinedFields->toBeEmpty()
        ->searchCertificateNumber->toBe('0000123456');
});
