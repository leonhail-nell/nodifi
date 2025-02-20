<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\AdditionalDocumentData;
use App\Equifax\CompanyFileCurrent\Data\Responses\BirthData;
use App\Equifax\CompanyFileCurrent\Data\Responses\ChargeData;
use App\Equifax\CompanyFileCurrent\Data\Responses\ChargeeData;
use App\Equifax\CompanyFileCurrent\Data\Responses\DocumentData;
use App\Equifax\CompanyFileCurrent\Enums\OfficerType;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps charge data correctly', function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soap:Body'];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'];

    expect($charge = ChargeData::fromArray(Arr::get(
        $company,
        'ns5:asic-organisation-extract.ns7:charges.ns7:charge',
    )))->toBeInstanceOf(ChargeData::class)
        ->number->toBe('123456')
        ->chargeStatus->toBe('Active')
        ->registeredDate->toDateString()->toBe('2023-02-01')
        ->chargeType->toBe('TICT')
        ->chargeTypeDescription->toBe('This is charge type')
        ->createdDate->toDateString()->toBe('2022-12-01')
        ->expiryDate->toDateString()->toBe('2025-02-01')
        ->preAsicChargeNumber->toBe('123456789012')
        ->chargees->toHaveCount(2)

        ->and($charge->chargees[0])
        ->toBeInstanceOf(ChargeeData::class)
        ->type->toBe(OfficerType::Individual)
        ->chargeeName->toBe('NORMA ZACHARIAH RATNASYN')
        ->birthDetails->toBeInstanceOf(BirthData::class)
        ->birthDetails->date->toDateString()->toBe('1978-03-31')
        ->birthDetails->locality->toBe('BAMAGA')
        ->birthDetails->state->toBe(State::Queensland)

        ->and($charge->chargees[1])
        ->toBeInstanceOf(ChargeeData::class)
        ->type->toBe(OfficerType::Organisation)
        ->chargeeName->toBe('Onic Inc')
        ->organisationNumber->toBe('800012')

        ->and($charge->documents)
        ->toHaveCount(1)
        ->and($charge->documents[0])
        ->toBeInstanceOf(DocumentData::class)
        ->formCode->toBe('ABCD')
        ->processedDate->toDateString()->toBe('2023-02-01')
        ->numberOfPages->toBe('12')
        ->lodgedDate->toDateString()->toBe('2023-02-01')
        ->additionalDocuments->toHaveCount(2)

        ->and($charge->documents[0]->additionalDocuments[0])
        ->toBeInstanceOf(AdditionalDocumentData::class)
        ->subFormCode->toBe('6010')
        ->description->toBe('APPLICATION FOR VOLUNTARY DEREGISTRATION OF A COMPANY')

        ->and($charge->documents[0]->additionalDocuments[1])
        ->toBeInstanceOf(AdditionalDocumentData::class)
        ->subFormCode->toBe('7010')
        ->description->toBe('APPLICATION FOR SAMPLE DATA');
});
