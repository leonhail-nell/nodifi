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
    case Unprovisioned = 'Unprovisioned';

    case Created = 'Created';

    case Enabled = 'Enabled';

    case Disabled = 'Disabled';

    public static function fromUser(User $user): self
    {
        return match (true) {
            ! $user->active && is_null($user->password) => self::Unprovisioned,
            is_null($user->password) => self::Created,
            ! $user->active => self::Disabled,
            default => self::Enabled,
        };
    }
}
