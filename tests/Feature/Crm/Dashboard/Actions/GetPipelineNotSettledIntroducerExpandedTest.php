<?php

declare(strict_types=1);

use App\Crm\Dashboard\Actions\GetPipelineNotSettledIntroducerExpanded;
use App\Crm\Dashboard\Data\Responses\PipelineIntroducerExpandedDealData;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->user = User::factory()
        ->newcrm()
        ->create();

    $this->user->defaultGroup()->associate($this->brokerGroup)->save();

    $this->action = app(GetPipelineNotSettledIntroducerExpanded::class);

    Date::setTestNow('2026-03-15');
});

describe('private introducer', function () {
    it('returns deal data for each not settled application from a private introducer', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create(['name' => 'Finance Co']);

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => null,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::PrivateIntroducer,
            introducerGroups: collect([$introducerGroup]),
        );

        $firstResult = $results->first();

        expect($results)->toHaveCount(1)
            ->and($firstResult)
            ->toBeInstanceOf(PipelineIntroducerExpandedDealData::class)
            ->introducerId->toBe($introducerGroup->id)
            ->introducerName->toBe('Finance Co')
            ->partnerSplit->toBeNull()
            ->netCommission->toBeNull();
    });

    it('returns multiple deal rows for the same private introducer', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->count(3)
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => null,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::PrivateIntroducer,
            introducerGroups: collect([$introducerGroup]),
        );

        expect($results)->toHaveCount(3);
    });

    it('excludes private introducers not in the provided introducer groups', function () {
        $includedGroup = Group::factory()
            ->introducer()
            ->create();

        $includedUser = User::factory()
            ->active()
            ->create(['default_group_id' => $includedGroup->id]);

        $excludedGroup = Group::factory()
            ->introducer()
            ->create();

        $excludedUser = User::factory()
            ->active()
            ->create(['default_group_id' => $excludedGroup->id]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $includedUser->id,
                'referred_to_id' => null,
            ]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $excludedUser->id,
                'referred_to_id' => null,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::PrivateIntroducer,
            introducerGroups: collect([$includedGroup]),
        );

        expect($results)->toHaveCount(1)
            ->and($results->first())->introducerId->toBe($includedGroup->id);
    });

    it('excludes closed won applications', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->won()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => null,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::PrivateIntroducer,
            introducerGroups: collect([$introducerGroup]),
        );

        expect($results)->toHaveCount(0);
    });

    it('excludes closed lost applications', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->lost()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => null,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::PrivateIntroducer,
            introducerGroups: collect([$introducerGroup]),
        );

        expect($results)->toHaveCount(0);
    });

    it('returns last month not settled applications', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-02-15'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => null,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::PrivateIntroducer,
            introducerGroups: collect([$introducerGroup]),
            lastMonth: true,
        );

        expect($results)->toHaveCount(1)
            ->and($results->first())->introducerId->toBe($introducerGroup->id);
    });

    it('restricts non group app manager to their own deals for private introducers', function () {
        $otherBroker = User::factory()
            ->newcrm()
            ->create(['default_group_id' => $this->brokerGroup->id]);

        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->count(2)
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => null,
            ]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->count(3)
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $otherBroker->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => null,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::PrivateIntroducer,
            introducerGroups: collect([$introducerGroup]),
            user: $this->user,
        );

        expect($results)->toHaveCount(2);
    });
});

describe('AFX', function () {
    it('returns deal data for each not settled AFX application with partner split', function () {
        $referralHub = ReferralHub::factory()->create();

        $afxGroup = Group::factory()
            ->afx()
            ->create(['name' => 'AFX Finance']);

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $afxGroup->id,
        ]);

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $afxGroup->id]);

        Application::factory()
            ->approved()
            ->withLoan([
                'estimated_settlement' => '2026-03-20',
                'actual_broker_commission_inc_gst' => 1000,
                'actual_broker_fee' => 500,
                'actual_lender_rebate' => 250,
                'actual_partner_split' => 175,
            ])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => $referralHub->id,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::Afx,
            introducerGroups: collect([$afxGroup]),
        );

        $firstResult = $results->first();

        expect($results)->toHaveCount(1)
            ->and($firstResult)
            ->toBeInstanceOf(PipelineIntroducerExpandedDealData::class)
            ->introducerId->toBe($afxGroup->id)
            ->introducerName->toBe('AFX Finance')
            ->and($firstResult->partnerSplit)->not->toBeNull()
            ->and($firstResult->netCommission)->not->toBeNull();
    });

    it('returns multiple deal rows for the same AFX introducer', function () {
        $referralHub = ReferralHub::factory()->create();

        $afxGroup = Group::factory()
            ->afx()
            ->create();

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $afxGroup->id,
        ]);

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $afxGroup->id]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->count(3)
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => $referralHub->id,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::Afx,
            introducerGroups: collect([$afxGroup]),
        );

        expect($results)->toHaveCount(3);
    });

    it('returns last month not settled applications', function () {
        $referralHub = ReferralHub::factory()->create();

        $afxGroup = Group::factory()
            ->afx()
            ->create();

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $afxGroup->id,
        ]);

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $afxGroup->id]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-02-15'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => $referralHub->id,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::Afx,
            introducerGroups: collect([$afxGroup]),
            lastMonth: true,
        );

        expect($results)->toHaveCount(1)
            ->and($results->first())->introducerId->toBe($afxGroup->id);
    });

    it('restricts non group app manager to their own deals for AFX introducers', function () {
        $otherBroker = User::factory()
            ->newcrm()
            ->create(['default_group_id' => $this->brokerGroup->id]);

        $referralHub = ReferralHub::factory()->create();

        $afxGroup = Group::factory()
            ->afx()
            ->create();

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $afxGroup->id,
        ]);

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $afxGroup->id]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->count(2)
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => $referralHub->id,
            ]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->count(3)
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $otherBroker->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => $referralHub->id,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::Afx,
            introducerGroups: collect([$afxGroup]),
            user: $this->user,
        );

        expect($results)->toHaveCount(2);
    });
});

describe('both (AFX and private introducer)', function () {
    it('returns both AFX and private introducer deal results', function () {
        $privateGroup = Group::factory()
            ->introducer()
            ->create(['name' => 'Private Co']);

        $privateUser = User::factory()
            ->active()
            ->create(['default_group_id' => $privateGroup->id]);

        $referralHub = ReferralHub::factory()->create();

        $afxGroup = Group::factory()
            ->afx()
            ->create(['name' => 'AFX Co']);

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $afxGroup->id,
        ]);

        $afxUser = User::factory()
            ->active()
            ->create(['default_group_id' => $afxGroup->id]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $privateUser->id,
                'referred_to_id' => null,
            ]);

        Application::factory()
            ->approved()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $afxUser->id,
                'referred_to_id' => $referralHub->id,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::Both,
            introducerGroups: collect([$privateGroup, $afxGroup]),
        );

        expect($results)->toHaveCount(2)
            ->and($results->pluck('introducerName'))
            ->toContain('Private Co')
            ->toContain('AFX Co');
    });
});
