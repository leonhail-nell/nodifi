<?php

declare(strict_types=1);

use App\Models\Application\ReferralHub;
use App\ReferralHubs\Actions\GetOwnedReferralHub;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(GetOwnedReferralHub::class, function () {
    it('fails authorization when not a principal', function () {
        ReferralHub::factory()->create();

        expect(app(GetOwnedReferralHub::class)
            ->__invoke(User::factory()->create()));
    })->throws(AuthorizationException::class);

    it('can get the owned referral hub', function () {
        $hub = ReferralHub::factory()->create();

        $user = User::factory()->groupAppManager()->create([
            'default_group_id' => $hub->group_id,
        ]);

        expect(app(GetOwnedReferralHub::class)
            ->__invoke($user))->toBeInstanceOf(ReferralHub::class)
            ->group_id->toBe((int) $user->defaultGroup->id);
    });
});
