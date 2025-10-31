<?php

declare(strict_types=1);

use App\Models\Application\ReferralHub;
use App\ReferralHubs\Actions\UpdateReferralHub;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(UpdateReferralHub::class, function () {
    it('will not authorize a non-principal user', function () {
        expect(app(UpdateReferralHub::class)
            ->__invoke(
                referralHub: ReferralHub::factory()->create(),
                user: User::factory()->create(),
                description: 'This is test description',
                phone: '0400000000',
                email: 'referrahub@test.com',
                available: true,
            ));
    })->throws(AuthorizationException::class);

    it('can update existing referral hub', function () {
        $referralHub = ReferralHub::factory()->closed()->create();

        $user = User::factory()
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $referralHub->group_id,
            ]);

        expect(app(UpdateReferralHub::class)
            ->__invoke(
                referralHub: $referralHub,
                user: $user,
                description: 'This is test description',
                phone: '0400000000',
                email: 'referrahub@test.com',
                available: true,
            ))->toBeInstanceOf(ReferralHub::class)
            ->id->toEqual($referralHub->id)
            ->description->toBe('This is test description')
            ->phone->toBe('0400000000')
            ->email->toBe('referrahub@test.com')
            ->available->toBeTrue();
    });

    it('can update existing referral hub with null values', function () {
        $referralHub = ReferralHub::factory()->create();

        $user = User::factory()
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $referralHub->group_id,
            ]);

        expect(app(UpdateReferralHub::class)
            ->__invoke(
                referralHub: $referralHub,
                user: $user,
                description: null,
                phone: null,
                email: null,
                available: true
            ))->toBeInstanceOf(ReferralHub::class)
            ->id->toEqual($referralHub->id)
            ->description->toBeEmpty()
            ->phone->toBeNull()
            ->email->toBeNull();
    });
});
