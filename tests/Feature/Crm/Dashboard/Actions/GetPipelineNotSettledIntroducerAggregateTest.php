<?php

declare(strict_types=1);

use App\Crm\Dashboard\Actions\GetPipelineNotSettledIntroducerAggregate;
use App\Crm\Dashboard\Data\PipelineIntroducerAggregateResult;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Nodifi\Enum\Values\ApplicationStatus;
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

    $this->action = app(GetPipelineNotSettledIntroducerAggregate::class);

    Date::setTestNow('2026-03-15');
});

describe('private introducer', function () {
    it('returns an aggregate result for each private introducer with not-settled applications this month', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create(['name' => 'Finance Co']);

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->submitted()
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
            ->toBeInstanceOf(PipelineIntroducerAggregateResult::class)
            ->introducerId->toBe($introducerGroup->id)
            ->introducerName->toBe('Finance Co')
            ->records->toBe(1)
            ->partnerSplits->toBeNull()
            ->netCommission->toBeNull();
    });

    it('counts multiple applications per private introducer in a single aggregate row', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->submitted()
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

        $firstResult = $results->first();

        expect($results)->toHaveCount(1)
            ->and($firstResult)->records->toBe(3);
    });

    it('returns a separate aggregate row for each private introducer', function () {
        $groupA = Group::factory()
            ->introducer()
            ->create();

        $userA = User::factory()
            ->active()
            ->create(['default_group_id' => $groupA->id]);

        $groupB = Group::factory()
            ->introducer()
            ->create();

        $userB = User::factory()
            ->active()
            ->create(['default_group_id' => $groupB->id]);

        Application::factory()
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $userA->id,
                'referred_to_id' => null,
            ]);

        Application::factory()
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $userB->id,
                'referred_to_id' => null,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::PrivateIntroducer,
            introducerGroups: collect([$groupA, $groupB]),
        );

        expect($results)->toHaveCount(2)
            ->and($results->pluck('introducerId'))
            ->toContain($groupA->id)
            ->toContain($groupB->id);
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
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $includedUser->id,
                'referred_to_id' => null,
            ]);

        Application::factory()
            ->submitted()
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

        $firstResult = $results->first();

        expect($results)->toHaveCount(1)
            ->and($firstResult)->introducerId->toBe($includedGroup->id);
    });

    it('excludes applications that are closed won', function () {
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

        expect($results)->toBeEmpty();
    });

    it('excludes applications that are closed lost', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        $application = Application::factory()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => null,
            ]);

        $application->update(['status' => ApplicationStatus::closedLost()]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::PrivateIntroducer,
            introducerGroups: collect([$introducerGroup]),
        );

        expect($results)->toBeEmpty();
    });

    it('excludes applications with estimated settlement outside the current month', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-02-10'])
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

        expect($results)->toBeEmpty();
    });

    it('returns last month not-settled when lastMonth is true', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->submitted()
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

        $firstResult = $results->first();

        expect($results)->toHaveCount(1)
            ->and($firstResult)->introducerId->toBe($introducerGroup->id);
    });

    it('sums commission amounts across all loan fields', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->submitted()
            ->withLoan([
                'actual_broker_commission_inc_gst' => 1000,
                'actual_broker_fee' => 500,
                'actual_lender_rebate' => 250,
                'estimated_settlement' => '2026-03-20',
            ])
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

        expect($firstResult->totalCommission->toFloat())->toBe(1750.0);
    });

    it('returns an empty collection when introducerGroups is empty', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->active()
            ->create(['default_group_id' => $introducerGroup->id]);

        Application::factory()
            ->submitted()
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
            introducerGroups: collect(),
        );

        expect($results)->toBeEmpty();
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
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->count(2)
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => null,
            ]);

        Application::factory()
            ->submitted()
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

        expect($results)->toHaveCount(1)
            ->and($results->first())->records->toBe(2);
    });
});

describe('AFX', function () {
    it('returns an aggregate result for each AFX introducer with not-settled applications this month', function () {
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
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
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
            ->toBeInstanceOf(PipelineIntroducerAggregateResult::class)
            ->introducerId->toBe($afxGroup->id)
            ->introducerName->toBe('AFX Finance')
            ->records->toBe(1);
    });

    it('counts multiple applications per AFX introducer in a single aggregate row', function () {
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
            ->submitted()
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

        $firstResult = $results->first();

        expect($results)->toHaveCount(1)
            ->and($firstResult)->records->toBe(3);
    });

    it('returns a separate aggregate row for each AFX introducer group', function () {
        $referralHub = ReferralHub::factory()->create();

        $afxGroupA = Group::factory()
            ->afx()
            ->create();

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $afxGroupA->id,
        ]);

        $userA = User::factory()
            ->active()
            ->create(['default_group_id' => $afxGroupA->id]);

        $afxGroupB = Group::factory()
            ->afx()
            ->create();

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $afxGroupB->id,
        ]);

        $userB = User::factory()
            ->active()
            ->create(['default_group_id' => $afxGroupB->id]);

        Application::factory()
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $userA->id,
                'referred_to_id' => $referralHub->id,
            ]);

        Application::factory()
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $userB->id,
                'referred_to_id' => $referralHub->id,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::Afx,
            introducerGroups: collect([$afxGroupA, $afxGroupB]),
        );

        expect($results)->toHaveCount(2)
            ->and($results->pluck('introducerId'))
            ->toContain($afxGroupA->id)
            ->toContain($afxGroupB->id);
    });

    it('excludes AFX introducers not in the provided introducer groups', function () {
        $referralHub = ReferralHub::factory()->create();

        $includedGroup = Group::factory()
            ->afx()
            ->create();

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $includedGroup->id,
        ]);

        $includedUser = User::factory()
            ->active()
            ->create(['default_group_id' => $includedGroup->id]);

        $excludedGroup = Group::factory()
            ->afx()
            ->create();

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $excludedGroup->id,
        ]);

        $excludedUser = User::factory()
            ->active()
            ->create(['default_group_id' => $excludedGroup->id]);

        Application::factory()
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $includedUser->id,
                'referred_to_id' => $referralHub->id,
            ]);

        Application::factory()
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $excludedUser->id,
                'referred_to_id' => $referralHub->id,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::Afx,
            introducerGroups: collect([$includedGroup]),
        );

        $firstResult = $results->first();

        expect($results)->toHaveCount(1)
            ->and($firstResult)->introducerId->toBe($includedGroup->id);
    });

    it('excludes applications without a referred_to (non-AFX applications)', function () {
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
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => null,
            ]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::Afx,
            introducerGroups: collect([$afxGroup]),
        );

        expect($results)->toBeEmpty();
    });

    it('excludes applications that are closed won', function () {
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
            ->won()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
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

        expect($results)->toBeEmpty();
    });

    it('excludes applications that are closed lost', function () {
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

        $application = Application::factory()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => $referralHub->id,
            ]);

        $application->update(['status' => ApplicationStatus::closedLost()]);

        $results = $this->action->__invoke(
            inBrokerGroup: $this->brokerGroup,
            filterType: IntroducerFilterType::Afx,
            introducerGroups: collect([$afxGroup]),
        );

        expect($results)->toBeEmpty();
    });

    it('excludes applications with estimated settlement outside the current month', function () {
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
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-02-10'])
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

        expect($results)->toBeEmpty();
    });

    it('returns last month not-settled when lastMonth is true', function () {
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
            ->submitted()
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

        $firstResult = $results->first();

        expect($results)->toHaveCount(1)
            ->and($firstResult)->introducerId->toBe($afxGroup->id);
    });

    it('calculates total commission, partner splits, and net commission from loan values', function () {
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
            ->submitted()
            ->withLoan([
                'actual_broker_commission_inc_gst' => 1000,
                'actual_broker_fee' => 500,
                'actual_lender_rebate' => 250,
                'actual_partner_split' => 175,
                'estimated_settlement' => '2026-03-20',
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

        // totalCommission = 1000 + 500 + 250 = 1750
        // partnerSplits   = stored actual_partner_split = 175
        // netCommission   = 1750 - 175 = 1575
        expect($firstResult->totalCommission->toFloat())->toBe(1750.0);
        expect($firstResult->partnerSplits->toFloat())->toBe(175.0);
        expect($firstResult->netCommission->toFloat())->toBe(1575.0);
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
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->count(2)
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $introducerUser->id,
                'referred_to_id' => $referralHub->id,
            ]);

        Application::factory()
            ->submitted()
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

        expect($results)->toHaveCount(1)
            ->and($results->first())->records->toBe(2);
    });
});

describe('both (AFX and private introducer)', function () {
    it('concatenates AFX and private introducer results', function () {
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
            ->submitted()
            ->withLoan(['estimated_settlement' => '2026-03-20'])
            ->create([
                'group_id' => $this->brokerGroup->id,
                'owner_user_id' => $this->user->id,
                'referred_by_id' => $privateUser->id,
                'referred_to_id' => null,
            ]);

        Application::factory()
            ->submitted()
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
