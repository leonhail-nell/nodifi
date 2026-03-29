<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Exceptions\UserException;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Actions\GetReferralHubs;
use App\User;
use Illuminate\Contracts\Pagination\Paginator;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(GetReferralHubs::class, function () {
    beforeEach(function () {
        ReferralHub::query()->delete();

        $this->user = User::factory()
            ->withDefaultGroup()
            ->create();
    });

    it('throws if no default group', function () {
        app(GetReferralHubs::class)->__invoke(
            User::factory()->create([
                'default_group_id' => null,
            ]),
        );
    })->throws(UserException::class);

    it('will show only available hubs', function () {
        ReferralHub::factory()
            ->closed()
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->createMany(3);

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(3);
    });

    it('will not show a hub with old terminated agreement', function () {
        $myClosedHub = ReferralHub::factory()
            ->closed()
            ->create();

        $group = $this->user->defaultGroup;

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
            ]);

        ReferralHubAgreement::factory()
            ->terminated($groupAppManager)
            ->create([
                'referral_hub_id' => $myClosedHub->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        ReferralHub::factory()
            ->open()
            ->createMany(3);

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(3);
    });

    it('will show only available hubs even if the closed one has an agreement already', function () {
        $closed = ReferralHub::factory()
            ->closed()
            ->createMany(3);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $closed->first()->id,
                'group_id' => $this->user->defaultGroup->id,
            ]);

        ReferralHub::factory()
            ->open()
            ->createMany(3);

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(3);
    });

    it('ensures it only checks the users group for the agreement', function () {
        $closed = ReferralHub::factory()
            ->closed()
            ->createMany(3);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $closed->first()->id,
                'group_id' => User::factory()->withDefaultGroup()->create()->defaultGroup->id,
            ]);

        ReferralHub::factory()
            ->open()
            ->createMany(3);

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(3);
    });

    it('get all if user has no enterprise id', function () {
        ReferralHub::factory()
            ->open()
            ->withEnterpriseIds('loanmarket')
            ->createMany(3);

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(3);
    });

    it('get by loan type', function () {
        ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::ConsumerAsset)
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::CommercialAsset)
            ->create();

        $referralHubs = collect(
            app(GetReferralHubs::class)->__invoke(
                user: $this->user,
                loanType: ReferralHubLoanType::CommercialAsset
            )->items()
        );

        expect($referralHubs)
            ->toHaveCount(1)
            ->and($referralHubs->first())
            ->loan_types
            ->toContain(ReferralHubLoanType::CommercialAsset);
    });

    it('can get by state', function () {
        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::SA]]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::VIC]]);

        expect(app(GetReferralHubs::class)->__invoke(
            user: $this->user,
            state: AuState::VIC
        ))->toHaveCount(1)
            ->first()
            ->states
            ->toContain(AuState::VIC);
    });

    it('can will scope by state on the user by default', function () {
        $this->user->update([
            'state' => AuState::VIC,
        ]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::SA]]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::VIC]]);

        expect(app(GetReferralHubs::class)->__invoke(
            user: $this->user,
            state: null
        ))->toHaveCount(1)
            ->first()
            ->states
            ->toContain(AuState::VIC);
    });

    it('can will scope by state on the default group if users is not set', function () {
        $this->user->update([
            'state' => null,
        ]);

        $this->user->defaultGroup->update([
            'state' => AuState::SA,
        ]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::SA]]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::VIC]]);

        expect(app(GetReferralHubs::class)->__invoke(
            user: $this->user,
            state: null
        ))->toHaveCount(1)
            ->first()
            ->states
            ->toContain(AuState::SA);
    });

    it('will return all hubs if state not passed', function () {
        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::SA]]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::VIC]]);

        expect(app(GetReferralHubs::class)->__invoke(
            user: $this->user,
            state: null
        ))->toHaveCount(2);
    });

    it('will only show referral hubs in the same strategic partner group as me', function () {
        ReferralHub::factory()
            ->open()
            ->create();

        ReferralHub::factory()
            ->withEnterpriseIds('my-new-market')
            ->onlyEnterpriseAccessible()
            ->open()
            ->create();

        $user = tap(User::factory()->withDefaultGroup()->create(),
            fn (User $user) => $user->defaultGroup->update([
                'enterprise_id' => 'my-new-market',
            ])
        );

        expect(app(GetReferralHubs::class)->__invoke(
            user: $user,
        ))->toHaveCount(1)
            ->first()->enterprise_ids->toContain('my-new-market');
    });

    it('will exclude a hub if user enterprise id is not set and the hub is only enterprise specific', function () {
        ReferralHub::factory()
            ->open()
            ->onlyEnterpriseAccessible()
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->create();

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1);
    });

    it('will order the hubs via their group name', function () {
        ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'Zebra Hub',
            ]);

        ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'Aardvark Hub',
            ]);

        ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'John Hub',
            ]);

        expect($list = app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(3)
            ->first()
            ->name->toBe('Aardvark Hub')
            ->and($list)
            ->last()
            ->name->toBe('Zebra Hub');
    });

    it('can filter hubs by an array of loan types', function () {
        ReferralHub::factory([
            'loan_types' => [
                ReferralHubLoanType::CommercialAsset,
                ReferralHubLoanType::ConsumerAsset,
            ],
        ])
            ->open()
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::CommercialAsset)
            ->create();

        $referralHubs = collect(
            app(GetReferralHubs::class)->__invoke(
                user: $this->user,
                loanTypes: [
                    ReferralHubLoanType::ConsumerAsset,
                    ReferralHubLoanType::CommercialAsset,
                ]
            )->items()
        );

        expect($referralHubs)
            ->toHaveCount(3)
            ->and($referralHubs->first())
            ->loan_types
            ->toMatchArray([
                ReferralHubLoanType::CommercialAsset,
                ReferralHubLoanType::ConsumerAsset,
            ]);
    });

    it('can filter hubs by name with search term provided', function () {
        ReferralHub::factory([
            'name' => 'Positive Hub',
        ])
            ->open()
            ->create();

        $referralHubs = collect(
            app(GetReferralHubs::class)->__invoke(
                user: $this->user,
                name: 'Positive'
            )->items()
        );

        expect($referralHubs)
            ->toHaveCount(1)
            ->and($referralHubs->first())
            ->name
            ->toBe('Positive Hub');
    });

    it('will filter hubs by whether they have an agreement', function () {
        $open = ReferralHub::factory()
            ->open()
            ->createMany(3);

        $group = $this->user->defaultGroup;

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $open->first()->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        expect(app(GetReferralHubs::class)->__invoke($this->user, hasAgreement: true))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->id->toBe($open->first()->id);
    });

    it('will exclude the hubs agreement filter is they are terminated', function () {
        $open = ReferralHub::factory()
            ->open()
            ->createMany(3);

        $group = $this->user->defaultGroup;

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
            ]);

        ReferralHubAgreement::factory()
            ->terminated($groupAppManager)
            ->create([
                'referral_hub_id' => $open->first()->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $open->last()->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        expect(app(GetReferralHubs::class)->__invoke($this->user, hasAgreement: true))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->id->not->toBe($open->first()->id);
    });

    it('will scope the hubs for only ones which support co-pilot leads', function () {
        ReferralHub::factory()
            ->open()
            ->createMany(3);

        $coPilot = ReferralHub::factory()
            ->open()
            ->supportsCoPilots()
            ->create();

        expect(app(GetReferralHubs::class)->__invoke($this->user, supportsCoPilot: true))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->id->toBe($coPilot->id);
    });

    it('will not show unavailable hubs in co-pilot results', function () {
        ReferralHub::factory()
            ->closed()
            ->supportsCoPilots()
            ->create();

        $available = ReferralHub::factory()
            ->open()
            ->supportsCoPilots()
            ->create();

        expect(app(GetReferralHubs::class)->__invoke($this->user, supportsCoPilot: true))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->id->toBe($available->id);
    });

    it('will exclude the hubs who support co-pilot leads', function () {
        ReferralHub::factory()
            ->open()
            ->createMany(3);

        $coPilot = ReferralHub::factory()
            ->open()
            ->supportsCoPilots()
            ->create();

        expect(app(GetReferralHubs::class)->__invoke($this->user, supportsCoPilot: false))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(3)
            ->each(fn ($hub) => $hub->id->not->toBe($coPilot->id));
    });

    it('will filter by multiple user states if operating for a group', function () {
        User::factory()
            ->hasAttached($this->user->defaultGroup)
            ->create([
                'state' => AuState::QLD,
                'default_group_id' => $this->user->defaultGroup->id,
            ]);

        User::factory()
            ->hasAttached($this->user->defaultGroup)
            ->create([
                'state' => AuState::SA,
                'default_group_id' => $this->user->defaultGroup->id,
            ]);

        User::factory()
            ->hasAttached($this->user->defaultGroup)
            ->create([
                'state' => AuState::SA,
                'default_group_id' => $this->user->defaultGroup->id,
            ]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::SA]]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::VIC]]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::QLD]]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::QLD, AuState::VIC]]);

        expect(app(GetReferralHubs::class)->__invoke(
            user: $this->user,
            state: null
        ))->toHaveCount(3);
    });

    it('will filter hubs by whether they have an active agreement only when the hub is available', function () {
        $open = ReferralHub::factory()
            ->open()
            ->createMany(3);

        $group = $this->user->defaultGroup;

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $open->first()->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        $closed = ReferralHub::factory()
            ->closed()
            ->create();

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $closed->first()->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        expect(app(GetReferralHubs::class)->__invoke($this->user, hasAgreement: true))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->id->toBe($open->first()->id);
    });

    it('will always return a co-pilot hub even if loan type provided differs', function () {
        ReferralHub::factory()
            ->open()
            ->createMany(3);

        $coPilot = ReferralHub::factory()
            ->open()
            ->supportsCoPilots()
            ->create();

        expect(app(GetReferralHubs::class)->__invoke($this->user, supportsCoPilot: true, loanType: ReferralHubLoanType::CommercialAsset))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->id->toBe($coPilot->id);
    });

    it('will not show hubs closed for new agreements', function () {
        ReferralHub::factory()
            ->open()
            ->closedForNewAgreements()
            ->createMany(3);

        ReferralHub::factory()
            ->open()
            ->createMany(2);

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(2);
    });

    it('will show hubs open for new agreements', function () {
        ReferralHub::factory()
            ->open()
            ->createMany(3);

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(3)
            ->each(fn ($hub) => $hub->open_for_new_agreements->toBeTrue());
    });

    it('will show closed-for-new-agreements hubs in default view when user has active agreement', function () {
        $closedHub = ReferralHub::factory()
            ->open()
            ->closedForNewAgreements()
            ->create();

        ReferralHub::factory()
            ->open()
            ->createMany(2);

        $group = $this->user->defaultGroup;

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $closedHub->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(3);
    });

    it('will hide closed-for-new-agreements hubs when user has only a terminated agreement', function () {
        $closedHub = ReferralHub::factory()
            ->open()
            ->closedForNewAgreements()
            ->create();

        ReferralHub::factory()
            ->open()
            ->createMany(2);

        $group = $this->user->defaultGroup;

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
            ]);

        ReferralHubAgreement::factory()
            ->terminated($groupAppManager)
            ->create([
                'referral_hub_id' => $closedHub->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(2);
    });

    it('will hide closed-for-new-agreements hubs when another group has the active agreement', function () {
        $closedHub = ReferralHub::factory()
            ->open()
            ->closedForNewAgreements()
            ->create();

        ReferralHub::factory()
            ->open()
            ->createMany(2);

        $otherUser = User::factory()->withDefaultGroup()->create();

        $otherGroupAppManager = User::factory()
            ->hasAttached($otherUser->defaultGroup)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $otherUser->defaultGroup->id,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $closedHub->id,
                'group_id' => $otherUser->defaultGroup->id,
                'executed_at' => now(),
                'executed_by_id' => $otherGroupAppManager->id,
                'created_by_id' => $otherUser->id,
            ]);

        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(2);
    });

    it('will still show hubs closed for new agreements when filtering by existing agreement', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->closedForNewAgreements()
            ->create();

        $group = $this->user->defaultGroup;

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $hub->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        expect(app(GetReferralHubs::class)->__invoke($this->user, hasAgreement: true))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->id->toBe($hub->id);
    });

    it('will show a hub outside the group operating states when it has an active agreement', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'OnBrand',
                'states' => [AuState::NSW, AuState::ACT],
            ]);

        $group = $this->user->defaultGroup;

        // Set the group and user to QLD only
        $group->update(['state' => AuState::QLD]);
        $this->user->update(['state' => AuState::QLD]);

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
                'state' => AuState::QLD,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $hub->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        // The hub serves NSW/ACT and the group operates in QLD — agreement trumps state filtering
        expect(app(GetReferralHubs::class)->__invoke($this->user, hasAgreement: true))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->id->toBe($hub->id);
    });

    it('will show a hub outside the group operating states in default view when it has an active agreement', function () {
        // Hub only serves NSW/ACT
        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'OnBrand',
                'states' => [AuState::NSW, AuState::ACT],
            ]);

        // Hub that matches the group's operating state
        $qldHub = ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::QLD]]);

        $group = $this->user->defaultGroup;

        // Set the group and user to QLD only
        $group->update(['state' => AuState::QLD]);
        $this->user->update(['state' => AuState::QLD]);

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
                'state' => AuState::QLD,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $hub->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        // Default marketplace view: shows QLD hub (state match) + OnBrand (active agreement, despite state mismatch)
        $results = app(GetReferralHubs::class)->__invoke($this->user);

        expect($results)
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(2)
            ->and(collect($results->items())->pluck('id')->toArray())
            ->toContain($hub->id, $qldHub->id);
    });

    it('will not show an active agreement hub when explicit state filter excludes it', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'states' => [AuState::NSW, AuState::ACT],
            ]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::QLD]]);

        $group = $this->user->defaultGroup;

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $hub->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        // Explicit state filter applies universally — agreement hub in NSW/ACT excluded when filtering by QLD
        expect(app(GetReferralHubs::class)->__invoke($this->user, state: AuState::QLD))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->states->toContain(AuState::QLD);
    });

    it('will not show a hub outside operating states in default view when agreement is terminated', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'states' => [AuState::NSW, AuState::ACT],
            ]);

        // Hub that matches the group's operating state
        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::QLD]]);

        $group = $this->user->defaultGroup;

        $group->update(['state' => AuState::QLD]);
        $this->user->update(['state' => AuState::QLD]);

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
                'state' => AuState::QLD,
            ]);

        ReferralHubAgreement::factory()
            ->terminated($groupAppManager)
            ->create([
                'referral_hub_id' => $hub->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        // Terminated agreement does not bypass state filtering — only the QLD hub should show
        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->states->toContain(AuState::QLD);
    });

    it('will show a closed-for-new-agreements hub outside operating states when it has an active agreement in default view', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->closedForNewAgreements()
            ->create([
                'states' => [AuState::NSW, AuState::ACT],
            ]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::QLD]]);

        $group = $this->user->defaultGroup;

        $group->update(['state' => AuState::QLD]);
        $this->user->update(['state' => AuState::QLD]);

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
                'state' => AuState::QLD,
            ]);

        ReferralHubAgreement::factory()
            ->create([
                'referral_hub_id' => $hub->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        // Active agreement bypasses both state and open_for_new_agreements in default view
        $results = app(GetReferralHubs::class)->__invoke($this->user);

        expect($results)
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(2)
            ->and(collect($results->items())->pluck('id')->toArray())
            ->toContain($hub->id);
    });

    it('will not show a closed-for-new-agreements hub outside operating states when agreement is terminated in default view', function () {
        ReferralHub::factory()
            ->open()
            ->closedForNewAgreements()
            ->create([
                'states' => [AuState::NSW, AuState::ACT],
            ]);

        ReferralHub::factory()
            ->open()
            ->create(['states' => [AuState::QLD]]);

        $group = $this->user->defaultGroup;

        $group->update(['state' => AuState::QLD]);
        $this->user->update(['state' => AuState::QLD]);

        $groupAppManager = User::factory()
            ->hasAttached($group)
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
                'state' => AuState::QLD,
            ]);

        ReferralHubAgreement::factory()
            ->terminated($groupAppManager)
            ->create([
                'referral_hub_id' => ReferralHub::query()->where('states', 'like', '%NSW%')->first()->id,
                'group_id' => $group->id,
                'executed_at' => now(),
                'executed_by_id' => $groupAppManager->id,
                'created_by_id' => $this->user->id,
            ]);

        // Terminated agreement + closed for new agreements + wrong state = hidden
        expect(app(GetReferralHubs::class)->__invoke($this->user))
            ->toBeInstanceOf(Paginator::class)
            ->toHaveCount(1)
            ->first()
            ->states->toContain(AuState::QLD);
    });

    it('orders hubs by priority order then name', function () {
        ReferralHub::factory()->open()->create(['name' => 'A']);
        ReferralHub::factory()->open()->create(['name' => 'B']);
        ReferralHub::factory()->open()->create(['name' => 'C']);
        ReferralHub::factory()->open()->create(['name' => 'D', 'priority' => 1]);
        ReferralHub::factory()->open()->create(['name' => 'E']);

        $hubs = (app(GetReferralHubs::class)->__invoke(
            user: $this->user,
            state: null
        ));

        expect($hubs)->toHaveCount(5)
            ->and(collect($hubs->items())->pluck('name')->toArray())->toBe(['D', 'A', 'B', 'C', 'E']);
    });
});
