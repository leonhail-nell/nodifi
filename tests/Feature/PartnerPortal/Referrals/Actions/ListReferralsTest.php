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

describe(ListReferrals::class, function () {
    beforeEach(function () {
        $this->action = app(ListReferrals::class);
        $this->actor = $this->resolveActor('group_app_manager');

        $this->referralHub = ReferralHub::factory()
            ->for($this->group = $this->actor->defaultGroup)
            ->create();

        $this->principal = User::factory()
            ->withDefaultGroup()
            ->groupAppManager()
            ->create();

        $this->referralHub2 = ReferralHub::factory()
            ->for($this->group2 = $this->principal->defaultGroup)
            ->create();

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user = $this->resolveActor('user'), 'referredBy')
            ->for($this->group)
            ->for($this->group->principals()->first(), 'owner')
            ->withReferral()
            ->createMany(10);

        Application::factory()
            ->for($this->referralHub2, 'referredTo')
            ->for($this->user2 = User::factory()->active()->for($this->group, 'defaultGroup')->hasAttached($this->group)->create(), 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->for($this->group)
            ->withReferral()
            ->createMany(35);

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user3 = User::factory()->active()->for($this->group, 'defaultGroup')->hasAttached($this->group)->create(), 'referredBy')
            ->for($this->principal, 'owner')
            ->for($this->group2)
            ->withReferral()
            ->createMany(5);
    });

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
            ->ray()
            ->items()->{0}->group->id->toBe($this->referralHub->group->id)
            ->total()->toBe(45)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(5);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            referralHub: $this->referralHub2,
        );

        expect($referrals)
            ->items()->{0}->group->id->toBe($this->referralHub2->group->id)
            ->total()->toBe(5)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);
    });

    it('will filter the referrals by application status', function () {
        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            status: ApplicationStatus::draft(),
        );

        expect($referrals)
            ->items()->{0}->status->toBe(ApplicationStatus::draft())
            ->total()->toBe(50)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(5);

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->for($this->group)
            ->approved()
            ->withReferral()
            ->createMany(10);

        $referrals = $this->action->__invoke(
            user: $this->actor,
            page: 1,
            perPage: 10,
            status: ApplicationStatus::approved(),
        );

        expect($referrals)
            ->items()->{0}->status->toBe(ApplicationStatus::approved())
            ->total()->toBe(10)
            ->currentPage()->toBe(1)
            ->lastPage()->toBe(1);
    });

    it('will filter after a specific date provided', function () {
        $this->travelTo('2020-01-01 00:00:00');

        Application::factory()
            ->for($this->user, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->for($this->group)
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
            ->for($this->group->principals()->first(), 'owner')
            ->for($this->group)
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
            ->for($this->group->principals()->first(), 'owner')
            ->for($this->group)
            ->withReferral()
            ->createMany(5);

        $this->travelTo('2020-01-02 00:00:00');

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->for($this->group)
            ->withReferral()
            ->createMany(5);

        $this->travelTo('2020-01-03 00:00:00');

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->for($this->group)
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
            ->for($this->group->principals()->first(), 'owner')
            ->for($this->group)
            ->withReferral([
                'person_1_first_name' => 'John',
                'person_1_last_name' => 'Doe',
            ])
            ->createMany(5);

        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->user, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->for($this->group)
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
