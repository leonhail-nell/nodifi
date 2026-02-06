<?php

declare(strict_types=1);

namespace Tests\Feature\MyCRM\Subscription;

use App\Enums\AuState;
use App\Enums\BrokerType;
use App\Enums\Crm;
use App\Models\Application\Group;
use App\MyCRM\Subscription\Actions\CreateOrUpdateGroupFromSubscription;
use App\MyCRM\Subscription\Actions\CreateOrUpdateUserFromSubscription;
use App\MyCRM\Subscription\Data\Subscription;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
    MocksGuzzle::class
)->group('MyCRM');

beforeEach(function () {
    Queue::fake();
});

describe('it can process subscriptions from mycrm', function () {
    it('creates a group from a subscription', function () {
        $data = test()->fixture('mycrm/subscription/package');

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $groupId = app(CreateOrUpdateGroupFromSubscription::class)->__invoke($subscription);

        expect($group = Group::find($groupId))
            ->not()->toBeNull()
            ->mycrm_id->toBe('27523')
            ->name->toBe('One Ledger')
            ->legal_name->toBe('One Ledger Finance Pty Ltd')
            ->abn->toBe('55660252451')
            ->enterprise_id->toBeNull()
            ->crm->toBe(Crm::MyCRM)
            ->suburb->toBe('Port Melbourne')
            ->state->toBe(AuState::VIC)
            ->address->toBe('100 Collins Street')
            ->postcode->toBe('3207')
            ->service_plan_name->toBe('Member')
            ->service_plan_code->toBe('MEMB.001')
            ->broker_type->value->toBe(BrokerType::MortgageBroker->value);

        expect($group->settings)
            ->not()->toBeNull()
            ->theme->primaryColour->toBe('#02bbb9')
            ->theme->logoPath->toBe("groups/{$group->id}/logos/One_Ledger_400px_03-19-16-08208.jpg");
    });

    it('doesnt update the crm for an existing group', function () {
        $data = test()->fixture('mycrm/subscription/package');

        $group = Group::factory()->create(['mycrm_id' => '27523', 'crm' => Crm::NodifiCRM]);

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        app(CreateOrUpdateGroupFromSubscription::class)->__invoke($subscription);

        expect($group->refresh())->crm->toBe(Crm::NodifiCRM);
    });

    it('creates a user', function () {
        $group = Group::factory()->create(['mycrm_id' => '27523', 'crm' => Crm::NodifiCRM]);

        $data = test()->fixture('mycrm/subscription/package');

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $userId = app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);

        expect(User::find($userId))
            ->not()->toBeNull()
            ->groups->count()->toBe(1)
            ->default_group_id->toBe($group->id)
            ->active->toBe(1)
            ->hasRole(RoleName::Registered)->toBeTrue()
            ->hasRole(RoleName::GroupAppManager)->toBeTrue()
            ->userSetting->b2b->toBe(1)
            ->userSetting->bid->toBe(1)
            ->userSetting->asset_broker->toBe(0)
            ->userSetting->locked_discount->toBe(2.0);
    });

    it('creates support users with group app manager roles', function () {
        Group::factory()->create(['mycrm_id' => '27523', 'crm' => Crm::NodifiCRM]);

        $data = test()->fixture('mycrm/subscription/package-support');

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $userId = app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);

        expect(User::find($userId))
            ->mycrm_id->toBe('7018590')
            ->hasRole(RoleName::GroupAppManager)->toBeTrue()
            ->userSetting->introducer_support->toBeTruthy();
    });

    it('updates a user', function () {
        Group::factory()->create(['mycrm_id' => '27523', 'crm' => Crm::NodifiCRM]);
        User::factory()->create(['mycrm_id' => '7018590']);

        $data = test()->fixture('mycrm/subscription/package');

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);

        expect(User::where('mycrm_id', '7018590')->count())->toBe(1);
    });

    it('sets calculated user settings', function () {
        Group::factory()->create(['mycrm_id' => '27523', 'crm' => Crm::NodifiCRM]);
        $data = test()->fixture('mycrm/subscription/package');

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);

        expect(User::firstWhere('mycrm_id', '7018590')->userSetting->refresh())
            ->attach_to_users_on_applications_created->toBe(1)
            ->attach_to_users_on_applications_updated->toBe(1)
            ->can_submit_app_own->toBe(1)
            ->can_submit_app_others->toBe(1)
            ->can_select_app_owner_own->toBe(1)
            ->can_select_app_owner_others->toBe(1);
    });

    it('processes subscriptions in nodifi from the services endpoint', function () {
        $data = test()->fixture('mycrm/subscription/package');

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson('/api/v1/run/salesforce-account-provision', $data)
            ->assertOk();

        expect(User::firstWhere('mycrm_id', '7018590'))
            ->not()->toBeNull();

        expect(Group::firstWhere('mycrm_id', '27523'))
            ->not()->toBeNull();
    });

    it('processes subscriptions without abn and registered name', function () {
        $data = test()->fixture('mycrm/subscription/package-no-abn-no-registered-name');

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson('/api/v1/run/salesforce-account-provision', $data)
            ->assertOk();

        expect(User::firstWhere('mycrm_id', '7018590'))
            ->not()->toBeNull();

        expect(Group::firstWhere('mycrm_id', '27523'))
            ->not()->toBeNull();
    });

    it('creates a group from a subscription with no address state', function () {
        $data = test()->fixture('mycrm/subscription/package-no-address');

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $groupId = app(CreateOrUpdateGroupFromSubscription::class)->__invoke($subscription);

        expect($group = Group::find($groupId))
            ->not()->toBeNull()
            ->mycrm_id->toBe('27523')
            ->name->toBe('One Ledger')
            ->legal_name->toBe('One Ledger Finance Pty Ltd')
            ->abn->toBe('55660252451')
            ->enterprise_id->toBeNull()
            ->crm->toBe(Crm::MyCRM)
            ->suburb->toBe('Port Melbourne')
            ->state->toBeNull()
            ->address->toBe('100 Collins Street')
            ->postcode->toBe('3207');

        expect($group->settings)
            ->not()->toBeNull()
            ->theme->primaryColour->toBe('#02bbb9')
            ->theme->logoPath->toBe("groups/{$group->id}/logos/One_Ledger_400px_03-19-16-08208.jpg");
    });

    it('ensures a mycrm group defaults to support co-pilots submission', function () {
        $data = test()->fixture('mycrm/subscription/package');

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $groupId = app(CreateOrUpdateGroupFromSubscription::class)->__invoke($subscription);

        expect($group = Group::find($groupId))
            ->not()->toBeNull()
            ->mycrm_id->toBe('27523')
            ->name->toBe('One Ledger')
            ->legal_name->toBe('One Ledger Finance Pty Ltd')
            ->abn->toBe('55660252451')
            ->enterprise_id->toBeNull()
            ->crm->toBe(Crm::MyCRM)
            ->suburb->toBe('Port Melbourne')
            ->state->toBe(AuState::VIC)
            ->address->toBe('100 Collins Street')
            ->postcode->toBe('3207')
            ->service_plan_name->toBe('Member')
            ->service_plan_code->toBe('MEMB.001')
            ->broker_type->value->toBe(BrokerType::MortgageBroker->value);

        expect($group->settings)
            ->not()->toBeNull()
            ->theme->primaryColour->toBe('#02bbb9')
            ->theme->logoPath->toBe("groups/{$group->id}/logos/One_Ledger_400px_03-19-16-08208.jpg")
            ->canSubmitCoPilot->toBeTrue();
    });

    it('resubscriptions only adds role, never remove', function () {
        Group::factory()->create(['mycrm_id' => '27523', 'crm' => Crm::NodifiCRM]);

        $data = test()->fixture('mycrm/subscription/package');
        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $userId = app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);

        expect($user = User::find($userId))
            ->mycrm_id->toBe('7018590')
            ->hasRole(RoleName::GroupAppManager)->toBeTrue()
            ->hasRole(RoleName::TenantAppManager)->toBeFalsy()
            ->userSetting->introducer_support->toBeTruthy();

        $user->roles()->save(Role::firstWhere('name', RoleName::TenantAppManager));
        $user->refresh();

        expect($user->hasRole(RoleName::TenantAppManager))->toBeTruthy();

        app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);
        $user->refresh();

        expect($user->hasRole(RoleName::TenantAppManager))->toBeTruthy();
    });

    it('does not update the username on resubscription', function () {
        Group::factory()->create(['mycrm_id' => '27523', 'crm' => Crm::NodifiCRM]);
        $data = test()->fixture('mycrm/subscription/package');
        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $userId = app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);

        expect($user = User::find($userId))
            ->mycrm_id->toBe('7018590')
            ->username->toBe('aXXe@oXXXXXXXXXXXX.Xu');

        $user->update(['username' => 'APPS.1234']);

        app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);

        expect($user->fresh()->username)->toBe('APPS.1234');
    });

    it('handles a missing logo', function () {
        $data = test()->fixture('mycrm/subscription/package');

        data_set($data, 'data.attributes.input.business.logoUrl', 'https://lm-assets.mycrm.finance/BYOB/Traction%20Finance%20-%20#56104b%20%20#dd64d3_23-36-17-97151.jpg');

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $groupId = app(CreateOrUpdateGroupFromSubscription::class)->__invoke($subscription);

        expect($group = Group::find($groupId))
            ->mycrm_id->toBe('27523')
            ->not()->toBeNull()
            ->settings->theme->logoPath->toBeNull();
    });

    it('updates the active status of the user', function (
        bool $status,
        int $expected,
    ) {
        Group::factory()->create(['mycrm_id' => '27523', 'crm' => Crm::NodifiCRM]);
        User::factory()->create(['mycrm_id' => '7018590']);

        $data = test()->fixture('mycrm/subscription/package');

        Arr::set($data, 'data.attributes.input.user.active', $status);

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $userId = app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);

        expect(User::find($userId))
            ->mycrm_id->toBe('7018590')
            ->active->toEqual($expected);
    })->with([
        'Active User' => [true, 1],
        'Inactive User' => [false, 0],
    ]);

    it('maps the group street address correctly', function () {
        $data = test()->fixture('mycrm/subscription/package');

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $groupId = app(CreateOrUpdateGroupFromSubscription::class)->__invoke($subscription);

        expect(Group::find($groupId))
            ->mycrm_id->toBe('27523')
            ->not()->toBeNull()
            ->address->toBe('100 Collins Street');
    });

    it('maps and updates the active status of the group', function (bool $status, bool $expected) {
        $data = test()->fixture('mycrm/subscription/package');

        Arr::set($data, 'data.attributes.input.business.active', $status);

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        $groupId = app(CreateOrUpdateGroupFromSubscription::class)->__invoke($subscription);

        expect(Group::find($groupId))
            ->mycrm_id->toBe('27523')
            ->not()->toBeNull()
            ->active->toBe($expected);
    })->with([
        'Active group' => [true, true],
        'Inactive group' => [false, false],
    ]);

    it('does not update bid on subsequent subscriptions', function () {
        Group::factory()->create(['mycrm_id' => '27523', 'crm' => Crm::NodifiCRM]);
        User::factory()->create(['mycrm_id' => '7018590']);

        $data = test()->fixture('mycrm/subscription/package');

        Arr::set($data, 'data.attributes.input.business.bidFlow', true);
        Arr::set($data, 'data.attributes.input.user.partnerRefNumber', (string) snowflake_id());

        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));
        $userId = app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);

        $user = User::find($userId);

        expect($user->userSetting->bid)->toBeTruthy();

        $user->userSetting->update(['bid' => false]);
        expect($user->userSetting->fresh()->bid)->toBeFalsy();

        // subscribe again, bid in here will be true
        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));
        expect($user->userSetting->fresh()->bid)->toBeFalsy();
    });
});
