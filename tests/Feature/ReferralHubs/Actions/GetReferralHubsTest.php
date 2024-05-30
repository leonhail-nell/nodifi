<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Actions\GetReferralHubs;
use App\User;
use Illuminate\Contracts\Pagination\Paginator;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(GetReferralHubs::class, function () {
    it('get all', function () {
        ReferralHub::factory()->open()->createMany(3);

        expect(app(GetReferralHubs::class)->__invoke(User::factory()->withDefaultGroup()->create()))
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
            app(GetReferralHubs::class)->__invoke(
                user: User::factory()->withDefaultGroup()->create(),
                loanType: ReferralHubLoanType::CommercialAsset
            )->items()
        );

        expect($referralHubs)
            ->toHaveCount(1)
            ->and($referralHubs->first())
            ->loan_types
            ->toContain(ReferralHubLoanType::CommercialAsset);
    });

    it('can get by state', function () {
        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::SA]]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::VIC]]);

        expect(app(GetReferralHubs::class)->__invoke(
            user: User::factory()->withDefaultGroup()->create(),
            state: AuState::VIC
        ))->toHaveCount(1)
            ->first()
            ->states
            ->toContain(AuState::VIC);
    });

    it('will return all hubs if state not passed', function () {
        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::SA]]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::VIC]]);

        expect(app(GetReferralHubs::class)->__invoke(
            user: User::factory()->withDefaultGroup()->create(),
            state: null
        ))->toHaveCount(2);
    });
});
