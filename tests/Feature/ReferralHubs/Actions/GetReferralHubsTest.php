<?php

declare(strict_types=1);

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Actions\GetReferralHubs;
use Illuminate\Contracts\Pagination\Paginator;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(GetReferralHubs::class, function () {
    it('get all', function () {
        ReferralHub::factory()->open()->createMany(3);

        expect(app(GetReferralHubs::class)->__invoke())
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(3);
    });

    it('get by loan type', function () {
        ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::ConsumerAsset)
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::CommercialAsset)
            ->create();

        $referralHubs = collect(
            app(GetReferralHubs::class)->__invoke(loanType: ReferralHubLoanType::CommercialAsset)->items()
        );

        expect($referralHubs)
            ->toHaveCount(1)
            ->and($referralHubs->first())
            ->loan_types
            ->toContain(ReferralHubLoanType::CommercialAsset);
    });
});
