<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\ConsumerEnquiryData;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Nodifi\Money\Money;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps consumer enquiry data correctly', function () {
    $consumerEnquiryData = ConsumerEnquiryData::from(new FakeEquifaxApplyRequest());

    expect($consumerEnquiryData)
        ->toBeInstanceOf(ConsumerEnquiryData::class)
        ->accountTypeCode->toBe(ConsumerAccountTypeCode::BuyNowPayLaterFacility)
        ->enquiryAmount->enquiryAmount->toEqual(Money::make(1500))
        ->enquiryClientReference->toBe('SBehRef01');
});
