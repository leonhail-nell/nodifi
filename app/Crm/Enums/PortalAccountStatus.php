<?php

declare(strict_types=1);

namespace App\Crm\Enums;

use App\Models\Application\Group;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum PortalAccountStatus: string
{
    // Asset Finance Exchange users are unique, as their portal accounts are
    // not managed from the CRM.
    case AFX = 'AFX';

    case Unprovisioned = 'Unprovisioned';

    case Created = 'Created';

    case Enabled = 'Enabled';

    case Disabled = 'Disabled';

    public static function fromUser(User $introducerUser, Group $brokerGroup): self
    {
        $individual = $introducerUser->introducerIndividualForBrokerGroup($brokerGroup);

        return match (true) {
            $introducerUser->defaultGroup?->usesAfx() => self::AFX,
            ! $introducerUser->active && is_null($introducerUser->password) && is_null($individual?->pivot?->provisioned_at) => self::Unprovisioned,
            ! $introducerUser->active || ! $introducerUser->defaultGrouporFail()->active => self::Disabled,
            is_null($introducerUser->password) => self::Created,
            default => self::Enabled,
        };
    }
}
