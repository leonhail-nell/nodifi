<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Actions\GetReferralHubGroups;
use App\User;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->action = app(GetReferralHubGroups::class);

    $this->actor = $this->resolveActor('user');
});

describe(GetReferralHubGroups::class, function () {
    it('throws if the user does not have a default group', function () {
        $user = User::factory()
            ->active()
            ->referralAgreementExecutor()
            ->create();

        expect($this->action->__invoke(User::factory()
            ->referralAgreementExecutor()
            ->create()
        ));
    })->throws(UserException::class);

    it('throws a not found error when not apart of a referral hub group', function () {
        ReferralHub::factory()->create();

        expect($this->action->__invoke(User::factory()
            ->referralAgreementExecutor()
            ->withDefaultGroup()
            ->create()
        ));
    })->throws(NotFoundHttpException::class);

    it('returns a referral hubs available referring partner groups', function () {
        $defaultGroup = $this->actor->defaultGroup;

        $referralHub = ReferralHub::factory()
            ->for($defaultGroup)
            ->open()
            ->create();

        $agreement1 = ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
        ])->create();

        $agreement2 = ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
        ])->create();

        $referralGroups = $this->action->__invoke(
            user: $this->actor,
        );

        expect($referralGroups)
            ->toHaveCount(2)
            ->first()->id->toBe($agreement1->group->id)
            ->last()->id->toBe($agreement2->group->id);
    });

    it('does not return groups who have not got an active agreement with the referral hub', function () {
        $defaultGroup = $this->actor->defaultGroup;

        $referralHub = ReferralHub::factory()
            ->for($defaultGroup)
            ->open()
            ->create();

        ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
        ])->createMany(20);

        ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
            'terminated_at' => now(),
        ])->createMany(10);

        ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
            'deleted_at' => now(),
        ])->createMany(10);

        ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
            'executed_at' => null,
        ])->createMany(10);

        $referralGroups = $this->action->__invoke(
            user: $this->actor,
        );

        expect($referralGroups)
            ->toHaveCount(20);
    });

    it('will return an empty collection if the hub has no active referrer agreements', function () {
        ReferralHub::factory()
            ->for($this->actor->defaultGroup)
            ->open()
            ->create();

        expect($this->action->__invoke(
            user: $this->actor,
        ))->toBeEmpty();
    });
});
