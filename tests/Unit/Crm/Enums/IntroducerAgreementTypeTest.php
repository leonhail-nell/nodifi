<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;

it('maps "Private - Paid" to PrivatePaid', function () {
    expect(IntroducerAgreementType::fromSalesforce('Private - Paid'))
        ->toBe(IntroducerAgreementType::PrivatePaid);
});

it('maps "Private - Unpaid" to PrivateUnpaid', function () {
    expect(IntroducerAgreementType::fromSalesforce('Private - Unpaid'))
        ->toBe(IntroducerAgreementType::PrivateUnpaid);
});

it('maps "LMG" to AFX', function () {
    expect(IntroducerAgreementType::fromSalesforce('LMG'))
        ->toBe(IntroducerAgreementType::AFX);
});

it('maps "None" to None', function () {
    expect(IntroducerAgreementType::fromSalesforce('None'))
        ->toBe(IntroducerAgreementType::None);
});

it('handles null gracefully', function () {
    expect(IntroducerAgreementType::fromSalesforce(null))
        ->toBeNull();
});

it('handles unknown values gracefully', function () {
    expect(IntroducerAgreementType::fromSalesforce('UnknownValue'))
        ->toBeNull();
});
