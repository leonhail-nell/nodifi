<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Money\Money;
use App\PartnerPortal\Referrals\Http\Controllers\ListReferralsController;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;

use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('PartnerPortals', 'ApplicationFiltering');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->referralHub = ReferralHub::factory()
        ->for($this->group = $this->actor->defaultGroup)
        ->create();

    $this->application1 = Application::factory([
        'created_at' => Date::now()->subDays(6),
    ])
        ->for($this->group)
        ->for($this->referralHub, 'referredTo')
        ->for($this->actor, 'referredBy')
        ->for($this->referralHubOwner = $this->group->referralAgreementExecutors()->first(), 'owner')
        ->create();

    $this->application1->leads()->save(
        $this->lead1 = Lead::factory()->tickNFlick()->make()
    );

    $this->otherUser = User::factory()->active()->create();
    $this->otherUser->defaultGroup()->associate($this->actor->defaultGroup)->save();

    $this->application2 = Application::factory()
        ->for($this->group)
        ->for($this->referralHub, 'referredTo')
        ->for($this->otherUser, 'referredBy')
        ->for($this->referralHubOwner, 'owner')
        ->create();

    $this->application2->leads()->save(
        Lead::factory()->tickNFlick()->make()
    );
});

describe(ListReferralsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.index'))
            ->assertUnauthorized();
    });

    it('will return an empty collection if user has no created referrals', function () {
        $otherUser = User::factory()
            ->active()
            ->for($this->group, 'defaultGroup')
            ->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.index'),
            headers: $this->authenticateAs($otherUser)
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toBeEmpty()
            );
    });

    it('allows a group app manager to view the list of referrals within the same group', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.index'),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(2)
                ->{0}->id->toBe($this->application2->id)
                ->{0}->submittedTo->id->toBe($this->referralHub->id)
                ->{0}->submittedBy->id->toBe($this->otherUser->id)
                ->{1}->id->toBe($this->application1->id)
                ->{1}->submittedTo->id->toBe($this->referralHub->id)
                ->{1}->submittedBy->id->toBe($this->actor->id)
            );
    });

    it('will not allow the group app manager to view the list of referrals not within the same group', function () {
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

        ReferralHub::factory()->for($group)->create();

        $application = Application::factory()
            ->for($group)
            ->for($user, 'referredBy')
            ->for($group->referralAgreementExecutors()->first(), 'owner')
            ->create();

        $application->leads()->save(
            Lead::factory()->tickNFlick()->make()
        );

        getJson(
            uri: route('api.v2.partner-portal.referrals.index'),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(2)
                ->{0}->id->toBe($this->application2->id)
                ->{0}->submittedTo->id->toBe($this->referralHub->id)
                ->{0}->submittedBy->id->toBe($this->otherUser->id)
                ->{1}->id->toBe($this->application1->id)
                ->{1}->submittedTo->id->toBe($this->referralHub->id)
                ->{1}->submittedBy->id->toBe($this->actor->id)
                ->and($application)
                ->group->id->not->toBe($this->resolveActor('group_app_manager')->groups[0]->id)
                ->and($this->resolveActor('group_app_manager')->groups)
                ->count()->toBe(1)
            );
    });

    it('allows a group app support to view the list of referrals within the same group', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.index'),
            headers: $this->authenticateAs($this->resolveActor('group_app_support'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(2)
                ->{0}->id->toBe($this->application2->id)
                ->{0}->submittedTo->id->toBe($this->referralHub->id)
                ->{0}->submittedBy->id->toBe($this->otherUser->id)
                ->{1}->id->toBe($this->application1->id)
                ->{1}->submittedTo->id->toBe($this->referralHub->id)
                ->{1}->submittedBy->id->toBe($this->actor->id)
            );
    });

    it('allows user to see their own referrals', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.index'),
            headers: $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(1)
                ->{0}->id->toBe($this->application1->id)
                ->{0}->submittedTo->id->toBe($this->referralHub->id)
                ->{0}->submittedBy->id->toBe($this->actor->id)
                ->{0}->client->fullName->toBe($this->lead1->leadName)
                ->{0}->proposedLoanAmount->currency->toBe(Money::make($this->lead1->purchase_1_purchase_price)->toDollars())
                ->{0}->status->toBe(ApplicationStatus::draft()->value)
                ->{0}->isForBusiness->toBeFalse()
                ->{0}->createdAt->toBe($this->application1->created_at->format(DATE_ATOM))
            );
    });

    it('can filter by user', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.index', [
                'user' => $this->actor->id,
            ]),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(1)
                ->{0}->id->toBe($this->application1->id)
                ->{0}->submittedTo->id->toBe($this->referralHub->id)
                ->{0}->submittedBy->id->toBe($this->actor->id)
                ->{0}->client->fullName->toBe($this->lead1->leadName)
                ->{0}->proposedLoanAmount->currency->toBe(Money::make($this->lead1->purchase_1_purchase_price)->toDollars())
                ->{0}->status->toBe(ApplicationStatus::draft()->value)
                ->{0}->isForBusiness->toBeFalse()
                ->{0}->createdAt->toBe($this->application1->created_at->format(DATE_ATOM))
            );
    });

    it('can filter by date range', function () {
        $user = User::firstWhere('username', 'testing.user');
        $user->defaultGroup()->associate($this->actor->defaultGroup)->save();

        $application1 = Application::factory([
            'created_at' => Date::now()->subDays(5),
        ])
            ->for($this->group)
            ->for($this->referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($this->group->referralAgreementExecutors()->first(), 'owner')
            ->create();

        $application1->leads()->save(
            Lead::factory()->tickNFlick()->make()
        );

        $application2 = Application::factory([
            'created_at' => Date::now()->subDays(2),
        ])
            ->for($this->group)
            ->for($this->referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($this->group->referralAgreementExecutors()->first(), 'owner')
            ->create();

        $application2->leads()->save(
            Lead::factory()->tickNFlick()->make()
        );

        $application3 = Application::factory([
            'created_at' => Date::now()->subDays(3),
        ])
            ->for($this->group)
            ->for($this->referralHub, 'referredTo')
            ->for($user, 'referredBy')
            ->for($this->group->referralAgreementExecutors()->first(), 'owner')
            ->create();

        $application3->leads()->save(
            Lead::factory()->tickNFlick()->make()
        );
        getJson(
            uri: route('api.v2.partner-portal.referrals.index', [
                'dateFrom' => Date::now()->subDays(3)->format('Y-m-d'),
                'dateTo' => Date::now()->format('Y-m-d'),
            ]),
            headers: $this->authenticateAs($user)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(2)
                ->{0}->id->toBe($application2->id)
                ->{1}->id->toBe($application3->id)
            );
    });

    it('can filter by status', function () {
        $this->application1->update(['status' => ApplicationStatus::review()->value]);
        $this->application2->update(['status' => ApplicationStatus::draft()->value]);

        getJson(
            uri: route('api.v2.partner-portal.referrals.index', [
                'statuses' => [ApplicationStatus::review()->value],
            ]),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(1)
                ->{0}->id->toBe($this->application1->id)
                ->{0}->status->toBe(ApplicationStatus::review()->value)
            );
    });

    it('defaults to active applications only', function () {
        Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($this->actor, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->for($this->referralHub->group)
            ->lost()
            ->withReferral()
            ->createMany(10);

        $this->travel(5)->days(function () {
            Application::factory()
                ->for($this->referralHub, 'referredTo')
                ->for($this->actor, 'referredBy')
                ->for($this->referralHubOwner, 'owner')
                ->for($this->referralHub->group)
                ->settled()
                ->withReferral()
                ->createMany(10);

            Application::factory()
                ->for($this->referralHub, 'referredTo')
                ->for($this->actor, 'referredBy')
                ->for($this->referralHubOwner, 'owner')
                ->for($this->referralHub->group)
                ->lost()
                ->withReferral()
                ->createMany(10);
        });

        getJson(
            uri: route('api.v2.partner-portal.referrals.index'),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(15)
            );
    });

    it('can filter by partner', function () {
        $referralHub = ReferralHub::factory()->create();

        $this->application2
            ->group()->associate($referralHub->group)
            ->referredTo()->associate($referralHub)
            ->save();

        getJson(
            uri: route('api.v2.partner-portal.referrals.index', [
                'referralHub' => $referralHub,
            ]),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(1)
                ->{0}->id->toBe($this->application2->id)
                ->{0}->submittedTo->id->toBe($referralHub->id)
                ->{0}->submittedTo->name->toBe($referralHub->name)
            );
    });

    it('can filter by name', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.index', [
                'filter' => $this->lead1->leadName,
            ]),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(1)
                ->{0}->id->toBe($this->application1->id)
                ->{0}->client->fullName->toBe($this->lead1->leadName)
            );
    });

    it('can filter by all', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.index', [
                'user' => $this->actor,
                'statuses' => [ApplicationStatus::draft()->value],
                'referralHub' => $this->referralHub->id,
                'dateFrom' => Date::now()->subDays(10)->format('Y-m-d'),
                'dateTo' => Date::now()->format('Y-m-d'),
                'filter' => $this->lead1->leadName,
            ]),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(1)
                ->{0}->id->toBe($this->application1->id)
                ->{0}->submittedTo->name->toBe($this->referralHub->name)
                ->{0}->submittedBy->name->toBe($this->actor->name)
                ->{0}->client->fullName->toBe($this->lead1->leadName)
                ->{0}->proposedLoanAmount->currency->toBe(Money::make($this->lead1->purchase_1_purchase_price)->toDollars())
                ->{0}->status->toBe(ApplicationStatus::draft()->value)
                ->{0}->isForBusiness->toBeFalse()
                ->{0}->createdAt->toBe($this->application1->created_at->format(DATE_ATOM))
            );
    });
});
