<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\ConsumerEnquiryData;
use App\Equifax\Data\EquifaxApply\EnquiryData;
use App\Equifax\Data\EquifaxApply\IndividualData;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps enquiry data correctly', function (
) {
    $enquiryData = EnquiryData::from(new FakeEquifaxApplyRequest);
    expect($enquiryData)
        ->individual->toBeInstanceOf(IndividualData::class)
        ->and($enquiryData->enquiry)
        ->toBeInstanceOf(ConsumerEnquiryData::class)
        ->accountTypeCode->toBe(ConsumerAccountTypeCode::BuyNowPayLaterFacility)
        ->enquiryAmount->enquiryAmount->toEqual(Money::make(1500))
        ->enquiryClientReference->toBe('SBehRef01');
});

it('maps enquiry data without file number', function () {
    $request = new FakeEquifaxApplyRequest();
    unset($request['fileNumber']);

    expect(EnquiryData::from($request))
        ->enquiry->enquiryClientReference->toBeInstanceOf(Optional::class);
});
