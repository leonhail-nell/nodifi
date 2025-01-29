<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\ReferralHubs\Actions\GetOwnedReferralHubAgreements;
use App\User;
use Illuminate\Support\Facades\Date;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(GetOwnedReferralHubAgreements::class, function () {
    it('throws if no default group', function () {
        app(GetOwnedReferralHubAgreements::class)->__invoke(
            User::factory()->referralAgreementExecutor()->create([
                'default_group_id' => null,
            ])
        );
    })->throws(UserException::class);

    it('fails authorization when not apart of a referral hub group', function () {
        ReferralHub::factory()->create();

        expect(app(GetOwnedReferralHubAgreements::class)
            ->__invoke(User::factory()
                ->referralAgreementExecutor()
                ->withDefaultGroup()
                ->create()
            ));
    })->throws(NotFoundHttpException::class);

    it('can get a list of agreements for an owned hub', function () {
        $hubGroup = Group::factory()->create();
        $groupAppManager = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $hubGroup->id,
        ]);

        $hub = ReferralHub::factory()->create([
            'group_id' => $hubGroup->id,
        ]);

        $terms = ReferralHubAgreementTerms::factory()->create();

        $otherGroup = Group::factory()->create();
        $otherGroupPrincipal = User::factory()->create([
            'default_group_id' => $otherGroup->id,
        ]);

        ReferralHubAgreement::create([
            'referral_hub_id' => $hub->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'group_id' => $otherGroup->id,
            'created_by_id' => $otherGroupPrincipal->id,
            'created_at' => Date::now(),
            'executed_by_id' => $otherGroupPrincipal->id,
            'executed_at' => Date::now(),
        ]);

        expect(app(GetOwnedReferralHubAgreements::class)
            ->__invoke($groupAppManager))
            ->toHaveCount(1)
            ->first()
            ->referral_hub_id->toBe((int) $hub->id);
    });

    it('can filter the list of agreements by group name', function () {
        $hubGroup = Group::factory()->create();
        $groupAppManager = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $hubGroup->id,
        ]);

        $hub = ReferralHub::factory()->create([
            'group_id' => $hubGroup->id,
        ]);

        $terms = ReferralHubAgreementTerms::factory()->create();

        $otherGroup = Group::factory()->create();
        $otherGroupPrincipal = User::factory()->create([
            'default_group_id' => $otherGroup->id,
        ]);

        ReferralHubAgreement::create([
            'referral_hub_id' => $hub->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'group_id' => $otherGroup->id,
            'created_by_id' => $otherGroupPrincipal->id,
            'created_at' => Date::now(),
            'executed_by_id' => $otherGroupPrincipal->id,
            'executed_at' => Date::now(),
        ]);

        $missingGroup = Group::factory()->create();
        $missingGroupPrincipal = User::factory()->create([
            'default_group_id' => $otherGroup->id,
        ]);

        ReferralHubAgreement::create([
            'referral_hub_id' => $hub->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'group_id' => $missingGroup->id,
            'created_by_id' => $missingGroupPrincipal->id,
            'created_at' => Date::now(),
            'executed_by_id' => $missingGroupPrincipal->id,
            'executed_at' => Date::now(),
        ]);

        expect(app(GetOwnedReferralHubAgreements::class)
            ->__invoke($groupAppManager, filter: $otherGroup->name)
        )
            ->toHaveCount(1)
            ->first()
            ->group_id->toBe($otherGroup->id);
    });
});
