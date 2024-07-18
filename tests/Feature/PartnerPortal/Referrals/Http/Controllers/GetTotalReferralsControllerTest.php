<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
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
        ->for($this->group = $this->actor->defaultGroup)
        ->create();

    $application = Application::factory()
        ->submitted()
        ->for($this->group)
        ->for($this->referralHub, 'referredTo')
        ->for($this->actor, 'referredBy')
        ->for($this->group->principals()->first(), 'owner')
        ->create();

    $application->leads()->save(
        Lead::factory()->tickNFlick()->make()
    );

    $otherUser = User::factory()->active()->create();
    $otherUser->defaultGroup()->associate($this->actor->defaultGroup)->save();

    $this->application2 = Application::factory()
        ->draft()
        ->for($this->referralHub, 'referredTo')
        ->for($this->group)
        ->for($otherUser, 'referredBy')
        ->for($this->group->principals()->first(), 'owner')
        ->create();

    $this->application2->leads()->save(
        Lead::factory()->tickNFlick()->make()
    );
});

describe(GetTotalReferralsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.total'))
            ->assertUnauthorized();
    });

    it('will return zero if user has no created referrals', function () {
        $otherUser = User::factory()
            ->active()
            ->for($this->group, 'defaultGroup')
            ->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
            ]),
            headers: $this->authenticateAs($otherUser)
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
            ->groupAppManager()
            ->principal()
            ->active()
            ->create();

        $group = Group::factory()->create();

        $group->users()->saveMany([
            $user,
            ...User::factory(3)->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        ReferralHub::factory()->for($group)->create();

        $application = Application::factory()
            ->settled()
            ->for($group)
            ->for($user, 'referredBy')
            ->for($group->principals()->first(), 'owner')
            ->create();

        $application->leads()->save(
            Lead::factory()->tickNFlick()->make()
        );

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
        $application = Application::factory()
            ->submitted()
            ->for($this->referralHub, 'referredTo')
            ->for($this->group)
            ->for($this->actor, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->create();

        $application->leads()->save(
            Lead::factory()->tickNFlick()->make()
        );

        $application2 = Application::factory()
            ->settled()
            ->for($this->referralHub, 'referredTo')
            ->for($this->group)
            ->for($this->actor, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->create();

        $application2->leads()->save(
            Lead::factory()->tickNFlick()->make()
        );

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
            ]),
            headers: $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(3)
                ->active->toBe(2)
                ->settled->toBe(1)
            );
    });

    it('allows a group app manager to filter their own user', function () {
        $groupAppManager = $this->resolveActor('group_app_manager');

        Application::factory()
            ->submitted()
            ->for($this->group)
            ->for($this->referralHub, 'referredTo')
            ->for($groupAppManager, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->createMany(3);

        Application::factory()
            ->settled()
            ->for($this->group)
            ->for($this->referralHub, 'referredTo')
            ->for($groupAppManager, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->createMany(5);

        Application::factory()
            ->withLoan()
            ->draft()
            ->for($this->group)
            ->for($this->referralHub, 'referredTo')
            ->for($groupAppManager, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->createMany(6);

        Application::factory()
            ->withLoan()
            ->draft()
            ->for($this->group)
            ->for($this->referralHub, 'referredTo')
            ->for($this->actor, 'referredBy')
            ->for($this->group->principals()->first(), 'owner')
            ->createMany(2);

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
                'showOwnReferrals' => true,
            ]),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->submitted->toBe(14)
                ->active->toBe(9)
                ->settled->toBe(5)
            );
    });

    it('can filter by referral hub', function () {
        $this->application2->group()->associate($group = Group::factory()->create())->save();
        $referralHubId = ReferralHub::factory()->for($group)->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.total', [
                'interval' => Interval::ThisFinancialYear->value,
                'referralHub' => $referralHubId,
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
        $user = User::factory()
            ->groupAppManager()
            ->principal()
            ->active()
            ->create();

        $group = Group::factory()->create();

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
            ->for($group)
            ->for($referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($group->principals()->first(), 'owner')
            ->create();

        Application::factory([
            'created_at' => Date::now(),
        ])
            ->settled()
            ->for($group)
            ->for($referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($group->principals()->first(), 'owner')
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
        $user = User::factory()
            ->principal()
            ->groupAppManager()
            ->active()
            ->create();

        $group = Group::factory()->create();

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
            ->for($group)
            ->for($referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($group->principals()->first(), 'owner')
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
        $user = User::factory()
            ->principal()
            ->groupAppManager()
            ->active()
            ->create();

        $group = Group::factory()->create();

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
            ->withLoan()
            ->draft()
            ->for($group)
            ->for($referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($group->principals()->first(), 'owner')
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
