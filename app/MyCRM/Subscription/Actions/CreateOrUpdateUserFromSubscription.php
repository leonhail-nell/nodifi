<?php

declare(strict_types=1);

namespace App\MyCRM\Subscription\Actions;

use App\Models\Application\Group;
use App\Models\Application\UserSetting;
use App\MyCRM\Subscription\Data\Subscription;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use RuntimeException;

final readonly class CreateOrUpdateUserFromSubscription
{
    public function __invoke(Subscription $subscription): int
    {
        $group = Group::firstWhere('mycrm_id', $subscription->business->inboundPartnerId);

        throw_unless($group, new RuntimeException("Nodifi Group with MyCRM ID {$subscription->business->inboundPartnerId} does not exist."));

        $user = $this->ensureUserExists($group, $subscription);

        $this->ensureUserHasNecessaryRoles($user, $group, $subscription);
        $this->ensureUserSettingsExist($user, $subscription);

        $user->save();

        return (int) $user->id;
    }

    private function ensureUserExists(Group $group, Subscription $subscription): User
    {
        $user = $subscription->user;

        $u = User::firstOrNew(['mycrm_id' => $subscription->user->partnerRefNumber]);

        $u->fill(collect([
            'first_name' => $user->firstName,
            'last_name' => $user->lastName,
            'email' => $user->email,
            'phone' => $user->phone,
            'contractor_abn' => $user->contractorAbn,
            'preferred_name' => $user->preferredName,
            'broker_manager' => $user->brokerManager,
            'birthday' => $user->birthDate,
            'active' => $user->active,
        ])->mergeUnless(filled($u->id), [
            'username' => $user->email,
        ])->toArray())
            ->save();

        $u->defaultGroup()->associate($group);

        return $u;
    }

    private function ensureUserHasNecessaryRoles(User $user, Group $group, Subscription $subscription): void
    {
        $roles = $user->roles->pluck('name')->merge(array_keys(array_filter([
            RoleName::Registered->value => true,
            RoleName::GroupAppManager->value => ($subscription->user->groupManager || $subscription->user->support),
        ])))->unique();

        $roleIds = Role::whereIn('name', $roles)->pluck('id');

        $user->groups()->sync($group);
        $user->roles()->sync($roleIds);
    }

    private function ensureUserSettingsExist(User $user, Subscription $subscription): void
    {
        $us = UserSetting::updateOrCreate(['settingable_id' => $user->id, 'settingable_type' => 'users'], [
            'b2b' => true,
            'assister' => false,
            'locked_rate' => $subscription->business->rateLock,
            'locked_discount' => $subscription->business->discountLock,
            'introducer' => $subscription->user->introducer,
            'introducer_support' => $subscription->user->support,
            'can_select_application' => true,
            'can_select_quote' => true,
            'can_select_tnf' => true,
            'can_select_scenario' => true,
            'can_select_app_consumer_asset' => true,
            'can_select_app_consumer_personal' => true,
            'can_select_app_commercial_asset' => true,
            'can_select_app_commercial_funding' => true,
            'can_select_app_inspector' => false,
            'can_select_credit_papers' => false,
            'can_use_application_forms' => true,
            'can_execute_referral_hub_agreement' => $subscription->user->groupManager,
        ]);

        if ($user->wasRecentlyCreated) {
            $us->forceFill([
                'bid' => $subscription->business->bidFlow,
                'asset_broker' => ! $subscription->business->bidFlow,
            ])->save();
        }
    }
}
