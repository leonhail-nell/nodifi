<?php

declare(strict_types=1);

use App\Models\Application\ReferralHub;
use App\ReferralHubs\Actions\ToggleOwnedReferralHubAvailability;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(ToggleOwnedReferralHubAvailability::class, function () {
    it('fails authorization when not a principal', function () {
        ReferralHub::factory()->create();

        expect(app(ToggleOwnedReferralHubAvailability::class)
            ->__invoke(User::factory()->create()));
    })->throws(AuthorizationException::class);

    it('can toggle the availability of the referral hub', function () {
        $hub = ReferralHub::factory()->open()->create();

        $user = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $hub->group_id,
        ]);

        expect(app(ToggleOwnedReferralHubAvailability::class)
            ->__invoke($user))->toBeInstanceOf(ReferralHub::class)
            ->group_id->toBe((int) $user->default_group_id)
            ->available->toBeFalse();
    });
});
