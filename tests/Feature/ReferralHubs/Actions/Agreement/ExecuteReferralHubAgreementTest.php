<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubsAgreements;
use App\Models\Application\ReferralHubsAgreementTerms;
use App\ReferralHubs\Actions\Agreement\ExecuteReferralHubAgreement;
use App\User;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $group = Group::factory()->create();

    $group->users()->saveMany([
        $this->user = User::factory()->groupAppManager()->create([
            'default_group_id' => $group->id,
        ]),
    ]);

    $this->hub = ReferralHub::factory()->open()->create();
});

describe(ExecuteReferralHubAgreement::class, function () {
    it('fails authorization when not a principal', function () {
        ReferralHub::factory()->create();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke(User::factory()->create(), $this->hub));
    })->throws(AuthorizationException::class);

    it('throws if no default group', function () {
        app(ExecuteReferralHubAgreement::class)->__invoke(
            User::factory()->groupAppManager()->create([
                'default_group_id' => null,
            ]),
            $this->hub,
        );
    })->throws(UserException::class);

    it('throws if an agreement already exists', function () {
        ReferralHubsAgreementTerms::factory()->available()->create();

        $this->hub->agreements()->create([
            'group_id' => $this->user->defaultGroup->id,
            'referral_hub_agreement_terms_id' => ReferralHubsAgreementTerms::mostRecent()->firstOrFail()->id,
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
        $terms = ReferralHubsAgreementTerms::factory()->available()->create();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubsAgreements::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);
    });
});
