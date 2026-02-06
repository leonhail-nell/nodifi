<?php

declare(strict_types=1);

namespace App\Crm\Enums;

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

    public static function fromUser(User $user): self
    {
        return match (true) {
            $user->defaultGroup?->usesAfx() => self::AFX,
            ! $user->active && is_null($user->password) => self::Unprovisioned,
            is_null($user->password) => self::Created,
            ! $user->active => self::Disabled,
            default => self::Enabled,
        };
    }
}
