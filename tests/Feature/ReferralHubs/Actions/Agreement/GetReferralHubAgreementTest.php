<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\ReferralHubs\Actions\Agreement\GetReferralHubAgreement;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->user = User::factory()->groupAppManager()->active()->create([
        'default_group_id' => Group::factory()->create()->id,
    ]);

    $this->hub = ReferralHub::factory()->open()->create();
});

describe(GetReferralHubAgreement::class, function () {
    it('throws if no default group', function () {
        app(GetReferralHubAgreement::class)->__invoke(
            User::factory()->groupAppManager()->active()->create([
                'default_group_id' => null,
            ]),
            $this->hub,
        );
    })->throws(UserException::class);

    it('returns null when no agreement exists', function () {
        expect(app(GetReferralHubAgreement::class)->__invoke(
            $this->user,
            $this->hub
        ))->toBeNull();
    });

    it('returns an agreement', function () {
        ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory()->businessFunding()->percentage(), 'fees')
            ->has(ReferralHubAgreementFee::factory()->commercialAsset()->flatFee(), 'fees')
            ->has(ReferralHubAgreementFee::factory()->consumerAsset()->flatFee(), 'fees')
            ->has(ReferralHubAgreementFee::factory()->novatedLease()->flatFee(), 'fees')
            ->has(ReferralHubAgreementFee::factory()->personalLoan()->percentage(), 'fees')
            ->for($this->user->defaultGroup)
            ->for($this->hub)
            ->create();

        expect(app(GetReferralHubAgreement::class)->__invoke(
            $this->user,
            $this->hub
        ))
            ->toBeInstanceOf(ReferralHubAgreement::class)
            ->fees->toHaveCount(5);
    });
});
