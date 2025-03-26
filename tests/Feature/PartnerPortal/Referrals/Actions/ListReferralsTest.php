<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\PartnerPortal\Referrals\Actions\ListReferrals;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->action = app(ListReferrals::class);
    $this->actor = $this->resolveActor('group_app_manager');
    $this->group = $this->actor->defaultGroup;

    $this->referralHub = ReferralHub::factory()
        ->create();

    $this->referralHubOwner = User::factory()
        ->groupAppManager()
        ->create([
            'default_group_id' => $this->referralHub->group_id,
        ]);

    Application::factory()
        ->for($this->referralHub, 'referredTo')
        ->for($this->user = $this->resolveActor('user'), 'referredBy')
        ->for($this->referralHub->group)
        ->for($this->referralHubOwner, 'owner')
        ->withReferral()
        ->createMany(10);

    $this->user2 = User::factory()
        ->active()
        ->hasAttached($this->group)
        ->create([
            'default_group_id' => $this->group->id,
        ]);

    $this->referralHub2 = ReferralHub::factory()
        ->create();

    $this->referralHubOwner2 = User::factory()
        ->groupAppManager()
        ->create([
            'default_group_id' => $this->referralHub2->group_id,
        ]);

    Application::factory()
        ->for($this->referralHub2, 'referredTo')
        ->for($this->user2, 'referredBy')
        ->for($this->referralHubOwner2, 'owner')
        ->for($this->referralHub2->group)
        ->withReferral()
        ->createMany(35);

    $this->user3 = User::factory()
        ->active()
        ->hasAttached($this->group)
        ->create([
            'default_group_id' => $this->group->id,
        ]);

    Application::factory()
        ->for($this->referralHub, 'referredTo')
        ->for($this->user3, 'referredBy')
        ->for($this->user3, 'owner')
        ->for($this->group)
        ->withReferral()
        ->createMany(5);
});

describe(ListReferrals::class, function () {
    it('should return a paginator of referrals for all users within group', function () {
        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
        );

        expect($referrals)
            ->total()->toBe(50)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(5);
    });

    it('should return a scoped paginator of referrals for specific user without the group app manager role', function () {
        $referrals = $this->action->__invoke(
            user: $this->user,
            page: 1,
            perPage: 10,
        );

        expect($referrals)
            ->total()->toBe(10)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);
    });

    it('can handle pagination to different pages', function () {
        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 3,
            perPage: 10,
        );

        expect($referrals)
            ->total()->toBe(50)
            ->currentPage()->toBe(3)
            ->lastPage()->toBe(5);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 2,
            perPage: 10,
        );

        expect($referrals)
            ->total()->toBe(50)
            ->currentPage()->toBe(2)
            ->lastPage()->toBe(5);
    });

    it('can handle pagination when a different perPage is provided', function () {
        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
        );

        expect($referrals)
            ->total()->toBe(50)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(5);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 25,
        );

        expect($referrals)
            ->total()->toBe(50)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(2);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 50,
        );

        expect($referrals)
            ->total()->toBe(50)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);
    });

    it('will filter the referrals by referring userFilter when a group app manager', function () {
        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            userFilter: $this->user,
        );

        expect($referrals)
            ->items()->{0}->referredBy->id->toBe($this->user->id)
            ->total()->toBe(10)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            userFilter: $this->user2,
        );

        expect($referrals)
            ->items()->{0}->referredBy->id->toBe($this->user2->id)
            ->total()->toBe(35)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(4);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            userFilter: $this->user3,
        );

        expect($referrals)
            ->items()->{0}->referredBy->id->toBe($this->user3->id)
            ->total()->toBe(5)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);
    });

    it('will filter the referrals by receiving referral hub', function () {
        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            referralHub: $this->referralHub,
        );

        expect($referrals)
            ->items()->{0}->referred_to_id->toBe($this->referralHub->id)
            ->total()->toBe(15)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(2);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            referralHub: $this->referralHub2,
        );

        expect($referrals)
            ->items()->{0}->referred_to_id->toBe($this->referralHub2->id)
            ->total()->toBe(35)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(4);
    });

    it('will filter the referrals by a single application status', function () {
        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            statuses: [ApplicationStatus::draft()],
        );

        expect($referrals)
            ->items()->{0}->status->toBe(ApplicationStatus::draft())
            ->total()->toBe(50)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(5);

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->approved()
            ->withReferral()
            ->createMany(10);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            statuses: [ApplicationStatus::approved()],
        );

        expect($referrals)
            ->items()->{0}->status->toBe(ApplicationStatus::approved())
            ->total()->toBe(10)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);
    });

    it('will filter the referrals by multiple application statuses', function () {
        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->submitted()
            ->withReferral()
            ->createMany(5);

        $this->travel(5)->days(function () {
            Application::factory()
                ->for($this->referralHub, 'referredTo')
                ->for($this->user, 'referredBy')
                ->for($this->referralHubOwner, 'owner')
                ->for($this->referralHub->group)
                ->approved()
                ->withReferral()
                ->createMany(5);
        });

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            statuses: [ApplicationStatus::submitted(), ApplicationStatus::approved()],
        );

        expect($referrals)
            ->items()->{0}->status->toBe(ApplicationStatus::approved())
            ->items()->{6}->status->toBe(ApplicationStatus::submitted())
            ->total()->toBe(10)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);
    });

    it('will filter out the closed referrals by default', function () {
        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->lost()
            ->withReferral()
            ->createMany(10);

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->settled()
            ->withReferral()
            ->createMany(10);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
        );

        expect($referrals)
            ->items()->{0}->status->toBe(ApplicationStatus::draft())
            ->total()->toBe(50)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(5);
    });

    it('will filter after a specific date provided', function () {
        $this->travelTo('2020-01-01 00:00:00');

        Application::factory()
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->withReferral()
            ->createMany(5);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            dateFrom: Date::parse('2020-01-02'),
        );

        expect($referrals)
            ->total()->toBe(50)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(5);
    });

    it('will filter before a specific date provided', function () {
        $this->travelTo('2020-01-01 00:00:00');

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->withReferral()
            ->createMany(5);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            dateTo: Date::parse('2020-01-02'),
        );

        expect($referrals)
            ->total()->toBe(5)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);
    });

    it('will filter to a specific date range provided', function () {
        $this->travelTo('2020-01-01 00:00:00');

        Application::factory()
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->withReferral()
            ->createMany(5);

        $this->travelTo('2020-01-02 00:00:00');

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->withReferral()
            ->createMany(5);

        $this->travelTo('2020-01-03 00:00:00');

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->withReferral()
            ->createMany(5);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            dateTo: Date::parse('2020-01-02'),
            dateFrom: Date::parse('2020-01-02'),
        );

        expect($referrals)
            ->total()->toBe(5)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);
    });

    it('will filter to results to the leads full name if provided', function () {
        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->withReferral([
                'person_1_first_name' => 'John',
                'person_1_last_name' => 'Doe',
            ])
            ->createMany(5);

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->withReferral([
                'person_1_first_name' => 'Jane',
                'person_1_last_name' => 'Doe',
            ])
            ->createMany(5);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            name: 'John Doe',
        );

        expect($referrals)
            ->total()->toBe(5)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            name: 'Jane Doe',
        );

        expect($referrals)
            ->total()->toBe(5)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            name: 'Doe',
        );

        expect($referrals)
            ->total()->toBe(10)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);
    });
});

it('will also return any new co-pilot applications which no longer have a lead attached to them', function () {
    $soleTraderCoPilot = Application::factory()
        ->for($this->actor, 'referredBy')
        ->for(ReferralHub::factory()->supportsCoPilots()->create(), 'referredTo')
        ->commercialSoleTrader()
        ->create();

    $companyCoPilot = Application::factory()
        ->for($this->actor, 'referredBy')
        ->for(ReferralHub::factory()->supportsCoPilots()->create(), 'referredTo')
        ->commercialEntity()
        ->create();

    $referrals = $this->action->__invoke(
        user: $this->actor,
        page: 1,
        perPage: 10,
    );

    expect($companyCoPilot->lead)->toBeNull();
    expect($soleTraderCoPilot->lead)->toBeNull();

    expect($referrals)
        ->total()->toBe(52)
        ->currentPage()->toBe(1)
        ->lastPage()->toBe(6);
});
