<?php

declare(strict_types=1);

namespace Tests\Unit\Enum;

use App\Nodifi\Enum\Values\ApplicationType;
use Tests\TestCase;

uses(TestCase::class);

describe('Application Type enum', function () {
    /**
     * @param (callable(): \App\Nodifi\Enum\Values\ApplicationType)
     */
    it('correctly identifies lead application type', function (
        callable $type,
        bool $isCommercial,
        bool $isConsumer,
    ) {
        expect($type())
            ->isCommercial()->toBe($isCommercial)
            ->isConsumer()->toBe($isConsumer);
    })->with([
        'Commercial - Company' => [
            fn () => ApplicationType::commercialCompany(),
            true,
            false,
        ],

        'Commercial - Partnership' => [
            fn () => ApplicationType::commercialPartnership(),
            true,
            false,
        ],

        'Commercial - PAYG Chattel Mortgage' => [
            fn () => ApplicationType::commercialPAYGChattelMortgage(),
            true,
            false,
        ],

        'Commercial - Sole Trader' => [
            fn () => ApplicationType::commercialSoleTrader(),
            true,
            false,
        ],

        'Commercial - Trust - Individual Trustee' => [
            fn () => ApplicationType::commercialTrustIndividualTrustee(),
            true,
            false,
        ],

        'Commercial - Trust - Company Trustee' => [
            fn () => ApplicationType::commercialTrustCompanyTrustee(),
            true,
            false,
        ],

        'Consumer - Individual' => [
            fn () => ApplicationType::consumerIndividual(),
            false,
            true,
        ],

        'Commercial - Non-Borrowing Spouse' => [
            fn () => ApplicationType::consumerIndividualNonBorrowingSpouse(),
            false,
            true,
        ],

        'Commercial - Joint' => [
            fn () => ApplicationType::consumerJoint(),
            false,
            true,
        ],

        'Commercial - Lending' => [
            fn () => ApplicationType::commercialLending(),
            true,
            false,
        ],
    ]);
});
