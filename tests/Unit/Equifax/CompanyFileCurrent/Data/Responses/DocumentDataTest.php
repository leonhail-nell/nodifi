<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\AdditionalDocumentData;
use App\Equifax\CompanyFileCurrent\Data\Responses\DocumentData;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');
beforeEach(function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soap:Body'];
    $this->company = $result['ns5:company-file-current-response']['ns5:company-file'];
});

it('maps documents correctly', function () {
    $documents = Arr::get(
        $this->company,
        'ns5:asic-organisation-extract.ns7:document-list.ns7:document',
        []
    );

    expect(
        $document = DocumentData::collection(collect($documents)->map(
            fn ($document) => DocumentData::fromArray($document)
        ))
    )->toHaveCount(2)
        ->and($document[0])
        ->toBeInstanceOf(DocumentData::class)
        ->number->toBe('326166131')
        ->receivedDate->toDateString()->toBe('2022-10-14')
        ->formCode->toBe('6010')
        ->processedDate->toDateString()->toBe('2022-10-14')
        ->effectiveDate->toDateString()->toBe('2022-10-14')
        ->and($additional = $document[0]->additionalDocuments)
        ->toHaveCount(2)
        ->and($additional[0])
        ->toBeInstanceOf(AdditionalDocumentData::class)
        ->subFormCode->toBe('6010')
        ->description->toBe('APPLICATION FOR VOLUNTARY DEREGISTRATION OF A COMPANY')
        ->and($additional[1])
        ->toBeInstanceOf(AdditionalDocumentData::class)
        ->subFormCode->toBe('7010')
        ->description->toBe('APPLICATION FOR SAMPLE DATA')
        ->and($additional = $document[1]->additionalDocuments)
        ->toHaveCount(1)
        ->and($additional[0])
        ->toBeInstanceOf(AdditionalDocumentData::class)
        ->subFormCode->toBe('201C')
        ->description->toBe('APPLICATION FOR REGISTRATION AS A PROPRIETARY COMPANY');
});

it('maps pre-asic documents correctly', function () {
    $documents = Arr::get(
        $this->company,
        'ns5:asic-organisation-extract.ns7:pre-asic-document-list.ns7:pre-asic-document',
        []
    );

    if ((array_keys($documents)[0] ?? null) !== 0) {
        $documents = [$documents];
    }

    expect(
        $document = DocumentData::collection(collect($documents)->map(
            fn ($document) => DocumentData::fromArray($document)
        ))
    )->toHaveCount(1)
        ->and($document[0])
        ->toBeInstanceOf(DocumentData::class)
        ->number->toBe('326166131')
        ->receivedDate->toDateString()->toBe('2022-10-14')
        ->formCode->toBe('6010')
        ->additionalDocuments->toHaveCount(0)
        ->state->toBe(State::Queensland)
        ->status->toBe('Active');
});

it('maps external admin documents correctly', function () {
    $documents = Arr::get(
        $this->company,
        'ns5:asic-organisation-extract.ns7:external-administration-documents.ns7:external-administration-document-detail',
        []
    );

    expect(
        $document = DocumentData::collection(collect($documents)->map(
            fn ($document) => DocumentData::fromArray($document)
        ))
    )->toHaveCount(2)
        ->and($document[0])
        ->toBeInstanceOf(DocumentData::class)
        ->number->toBe('326166131')
        ->receivedDate->toDateString()->toBe('2022-10-14')
        ->formCode->toBe('6010')
        ->processedDate->toDateString()->toBe('2022-10-14')
        ->effectiveDate->toDateString()->toBe('2022-10-14')
        ->and($additional = $document[0]->additionalDocuments)
        ->toHaveCount(2)
        ->and($additional[0])
        ->toBeInstanceOf(AdditionalDocumentData::class)
        ->subFormCode->toBe('6010')
        ->description->toBe('APPLICATION FOR VOLUNTARY DEREGISTRATION OF A COMPANY')
        ->and($additional[1])
        ->toBeInstanceOf(AdditionalDocumentData::class)
        ->subFormCode->toBe('7010')
        ->description->toBe('APPLICATION FOR SAMPLE DATA')
        ->and($additional = $document[1]->additionalDocuments)
        ->toHaveCount(1)
        ->and($additional[0])
        ->toBeInstanceOf(AdditionalDocumentData::class)
        ->subFormCode->toBe('201C')
        ->description->toBe('APPLICATION FOR REGISTRATION AS A PROPRIETARY COMPANY');
});
