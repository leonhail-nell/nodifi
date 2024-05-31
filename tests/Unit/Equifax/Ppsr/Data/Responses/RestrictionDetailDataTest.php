<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\Responses\PpsrAttachmentDetailData;
use Illuminate\Support\Arr;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('returns restriction access description for result details', function () {
    $result = XmlToArray::convert(
        $this->xmlFixture('equifax/ppsr-serial-number-with-restriction-detail')
    )['env:Envelope']['env:Body'] ?? [];
    $serialResponse = Arr::get($result, 'v:serialNumberSearchResponse.ns5:SearchBySerialNumberResponseType.ns5:SearchResult.ns5:ResultDetails');

    expect($dto = PpsrAttachmentDetailData::fromArray($serialResponse))
        ->toMatchSnapshot()
        ->and($dto)
        ->toBeInstanceOf(DataCollection::class)
        ->each(function ($detail) {
            expect($detail->value)
                ->toHaveKey('restrictionDetail')
                ->restrictionDetail->not->toBeNull();
        });
});

it('returns empty collection if result details is empty in response', function () {
    $result = XmlToArray::convert(
        $this->xmlFixture('equifax/ppsr-serial-number-with-certificate-response')
    )['env:Envelope']['env:Body'] ?? [];

    $serialResponse = Arr::get($result, 'v:serialNumberSearchResponse.ns5:SearchBySerialNumberResponseType.ns5:SearchResult.ns5:ResultDetails');

    expect($dto = PpsrAttachmentDetailData::fromArray($serialResponse))
        ->toBeInstanceOf(DataCollection::class)
        ->toBeEmpty();
});
