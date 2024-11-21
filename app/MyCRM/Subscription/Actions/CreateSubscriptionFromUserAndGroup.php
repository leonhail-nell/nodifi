<?php

declare(strict_types=1);

namespace App\MyCRM\Subscription\Actions;

use App\Exceptions\UserException;
use App\MyCRM\Subscription\Data\Address;
use App\MyCRM\Subscription\Data\Business;
use App\MyCRM\Subscription\Data\Subscription;
use App\MyCRM\Subscription\Data\User;
use App\Nodifi\Enum\RoleName;

final readonly class CreateSubscriptionFromUserAndGroup
{
    public function __invoke(\App\User $user): Subscription
    {
        throw_if(
            is_null($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        $group = $user->defaultGroup;

        return new Subscription(
            business: new Business(
                partnerRt: 'Nodifi Organisation',
                inboundPartnerId: $group->id,
                abn: $group->abn,
                partnerName: $group->name,
                legalBusinessName: $group->legal_name ?: $group->name,
                registeredName: $group->name,
                brandingColor: $group->settings->theme->primaryColour ?: '',
                logoUrl: $group->settings->theme->logoPath ?: '',
                bidFlow: (bool) $user->userSetting->bid,
                rateLock: (bool) $user->userSetting->locked_rate,
                discountLock: (int) $user->userSetting->locked_discount,
                loanMarket: $group->enterprise_id === 'loanmarket',
                enterpriseId: filled($group->enterprise_id) && $group->enterprise_id !== 'loanmarket' ? (int) $group->enterprise_id : null,
                phone: $group->phone,
                email: $group->email
            ),
            user: new User(
                firstName: $user->first_name,
                lastName: $user->last_name,
                email: $user->email,
                partnerRefNumber: $user->id,
                introducer: (bool) $user->userSetting->introducer ?: false,
                support: (bool) $user->userSetting->introducer_support ?: false,
                groupManager: $user->hasRole(RoleName::GroupAppManager),
                phone: $user->phone,
                contractorAbn: $user->contractor_abn,
                brokerManager: $user->broker_manager,
            ),
            address: new Address(
                suburb: $group->suburb,
                state: $group->state?->full(),
                postCode: $group->postcode,
            )
        );
    }
}
