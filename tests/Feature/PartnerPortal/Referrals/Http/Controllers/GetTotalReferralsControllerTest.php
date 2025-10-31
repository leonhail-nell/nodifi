<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\PartnerPortal\Referrals\Enums\Interval;
use App\PartnerPortal\Referrals\Http\Controllers\GetTotalReferralsController;

use App\User;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('PartnerPortals');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->referralHub = ReferralHub::factory()
        ->create();

    $this->referralHubOwner = User::factory()
        ->groupAppManager()->active()
        ->create([
            'default_group_id' => $this->referralHub->group_id,
        ]);

    Application::factory()
        ->submitted()
        ->withReferral()
        ->for($this->referralHub, 'referredTo')
        ->for($this->referralHub->group)
        ->for($this->actor, 'referredBy')
        ->for($this->referralHubOwner, 'owner')
        ->create();

    $this->otherUser = User::factory()
        ->active()
        ->hasAttached($this->actor->defaultGroup)
        ->create([
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

    $this->application2 = Application::factory()
        ->draft()
        ->withReferral()
        ->for($this->referralHub, 'referredTo')
        ->for($this->otherUser->defaultGroup)
        ->for($this->otherUser, 'referredBy')
        ->for($this->otherUser, 'owner')
        ->create();
});

describe(GetTotalReferralsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.total'))
            ->assertUnauthorized();
    });

    it('will return zero if user has no created referrals', function () {
        $this->anotherNewUser = User::factory()
            ->active()
            ->create([
                'default_group_id' => $this->actor->defaultGroup->id,
            ]);

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
            ]),
            headers: $this->authenticateAs($this->anotherNewUser)
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(0)
                ->active->toBe(0)
                ->settled->toBe(0)
            );
    });

    it('allows a group app manager to view the number of referrals within the same group', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
            ]),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(2)
                ->active->toBe(2)
                ->settled->toBe(0)
            );
    });

    it('will not allow the group app manager to view the number of referrals not within the same group', function () {
        $user = User::factory()
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->active()
            ->withDefaultGroup()
            ->create();

        Application::factory()
            ->settled()
            ->withReferral()
            ->for($this->referralHub->group)
            ->for($this->referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
            ]),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(2)
                ->active->toBe(2)
                ->settled->toBe(0)
            );
    });

    it('allows a group app support to view the number of referrals within the same group', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
            ]),
            headers: $this->authenticateAs($this->resolveActor('group_app_support'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(2)
                ->active->toBe(2)
                ->settled->toBe(0)
            );
    });

    it('allows user to see their own number of referrals', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
            ]),
            headers: $this->authenticateAs($this->otherUser)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(1)
                ->active->toBe(1)
                ->settled->toBe(0)
            );
    });

    it('allows a group app manager to filter their own user', function () {
        $groupAppManager = $this->resolveActor('group_app_manager');

        Application::factory()
            ->submitted()
            ->withReferral()
            ->for($this->referralHub, 'referredTo')
            ->for($groupAppManager, 'referredBy')
            ->for($this->referralHub->group)
            ->for($this->referralHubOwner, 'owner')
            ->createMany(5);

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
                'showOwnReferrals' => true,
            ]),
            headers: $this->authenticateAs($groupAppManager)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(5)
                ->active->toBe(5)
                ->settled->toBe(0)
            );
    });

    it('can filter by referral hub', function () {
        $referralHub = ReferralHub::factory()
            ->create();

        $referralHubOwner = User::factory()
            ->groupAppManager()->active()
            ->create([
                'default_group_id' => $this->referralHub->group_id,
            ]);

        Application::factory()
            ->submitted()
            ->withReferral()
            ->for($referralHub, 'referredTo')
            ->for($this->actor, 'referredBy')
            ->for($referralHubOwner, 'owner')
            ->for($referralHub->group)
            ->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
                'referralHub' => $referralHub,
            ]),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(1)
                ->active->toBe(1)
                ->settled->toBe(0)
            );
    });

    it('returns this financial year number of referrals by default', function () {
        $group = Group::factory()->create();

        $user = User::factory()
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->active()
            ->create([
                'default_group_id' => $group->id,
            ]);

        $group->users()->saveMany([
            $user,
            ...User::factory(3)->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        $referralHub = ReferralHub::factory()->for($group)->create();

        Application::factory([
            'created_at' => Date::now()->subYears(2),
        ])
            ->settled()
            ->withReferral()
            ->for($group)
            ->for($referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($group->referralAgreementExecutors()->first(), 'owner')
            ->create();

        Application::factory([
            'created_at' => Date::now(),
        ])
            ->settled()
            ->withReferral()
            ->for($group)
            ->for($referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($group->referralAgreementExecutors()->first(), 'owner')
            ->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
            ]),
            headers: $this->authenticateAs($user)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(1)
                ->active->toBe(0)
                ->settled->toBe(1)
            );
    });

    it('returns number of referrals last financial year', function () {
        $group = Group::factory()->create();

        $user = User::factory()
            ->referralAgreementExecutor()
            ->groupAppManager()->active()
            ->active()
            ->create([
                'default_group_id' => $group->id,
            ]);

        $group->users()->saveMany([
            $user,
            ...User::factory(3)->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        $referralHub = ReferralHub::factory()->for($group)->create();

        Application::factory([
            'created_at' => Date::now()->subYears(1),
        ])
            ->settled()
            ->withReferral()
            ->for($group)
            ->for($referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($group->referralAgreementExecutors()->first(), 'owner')
            ->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::LastFinancialYear->value,
            ]),
            headers: $this->authenticateAs($user)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(1)
                ->active->toBe(0)
                ->settled->toBe(1)
            );
    });

    it('returns number of referrals for this month', function () {
        $group = Group::factory()->create();

        $user = User::factory()
            ->referralAgreementExecutor()
            ->groupAppManager()->active()
            ->active()
            ->create([
                'default_group_id' => $group->id,
            ]);

        $group->users()->saveMany([
            $user,
            ...User::factory(3)->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        $referralHub = ReferralHub::factory()->for($group)->create();

        Application::factory([
            'created_at' => Date::now(),
        ])
            ->withReferral()
            ->draft()
            ->for($group)
            ->for($referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($group->referralAgreementExecutors()->first(), 'owner')
            ->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisMonth->value,
            ]),
            headers: $this->authenticateAs($user)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(1)
                ->active->toBe(1)
                ->settled->toBe(0)
            );
    });
});
