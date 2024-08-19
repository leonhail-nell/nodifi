<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\Models\Application\ReferralHubFee;
use App\ReferralHubs\Actions\Agreement\ExecuteReferralHubAgreement;
use App\User;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $group = Group::factory()->create([
        'enterprise_id' => 'loanmarket',
    ]);

    $group->users()->saveMany([
        $this->user = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $group->id,
        ]),
    ]);

    $this->hub = ReferralHub::factory()
        ->has(ReferralHubFee::factory()->businessFunding()->percentage(), 'fees')
        ->has(ReferralHubFee::factory()->commercialAsset()->flatFee(), 'fees')
        ->open()->create([
            'enterprise_ids' => ['loanmarket'],
        ]);
});

describe(ExecuteReferralHubAgreement::class, function () {
    it('fails authorization when not able to execute agreements', function () {
        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke(User::factory()->create(), $this->hub));
    })->throws(AuthorizationException::class);

    it('throws if no default group', function () {
        app(ExecuteReferralHubAgreement::class)->__invoke(
            User::factory()->referralAgreementExecutor()->create([
                'default_group_id' => null,
            ]),
            $this->hub,
        );
    })->throws(UserException::class);

    it('throws if an agreement already exists', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        $this->hub->agreements()->create([
            'group_id' => $this->user->defaultGroup->id,
            'referral_hub_agreement_terms_id' => ReferralHubAgreementTerms::mostRecent()->firstOrFail()->id,
            'created_by_id' => $this->user->id,
            'executed_by_id' => $this->user->id,
            'executed_at' => Date::now(),
        ]);

        app(ExecuteReferralHubAgreement::class)->__invoke(
            $this->user,
            $this->hub,
        );
    })->throws(RuntimeException::class, 'A referral hub agreement already exists between these two parties');

    it('will create and execute the agreement', function () {
        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);
    });

    it('will create agreement fees', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        $referralHubAgreement = app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub);

        expect($referralHubAgreement->fees)->toHaveCount(2);
    });

    it('will not create agreement fees if referral hub has no fees', function () {
        ReferralHubAgreementTerms::factory()->available()->create();
        $this->hub->fees()->delete();

        $referralHubAgreement = app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub);

        expect($referralHubAgreement->fees)->toBeEmpty();
    });

    it('will save a copy of the agreement', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->rendered_terms->not->toBeNull();
    });
});
