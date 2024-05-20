<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubsAgreements;
use App\ReferralHubs\Actions\Agreement\GetReferralHubAgreement;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->user = User::factory()->groupAppManager()->create([
        'default_group_id' => Group::factory()->create()->id,
    ]);

    $this->hub = ReferralHub::factory()->open()->create();
});

describe(GetReferralHubAgreement::class, function () {
    it('throws if no default group', function () {
        app(GetReferralHubAgreement::class)->__invoke(
            User::factory()->groupAppManager()->create([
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
        ReferralHubsAgreements::factory()->create([
            'group_id' => $this->user->default_group_id,
            'referral_hub_id' => $this->hub->id,
        ]);

        expect(app(GetReferralHubAgreement::class)->__invoke(
            $this->user,
            $this->hub
        ))->toBeInstanceOf(ReferralHubsAgreements::class);
    });
});
