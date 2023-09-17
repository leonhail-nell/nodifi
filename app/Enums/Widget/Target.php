<?php

declare(strict_types=1);

namespace App\Enums\Widget;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
enum Target: string
{
    case Invite = 'Invite Applicant';

    case Draft = 'Create Draft in MyApps';

    case Submit = 'Submit as Tick n Flick';

    case SubmitInvite = 'Submit as Tick n Flick then Invite';

    public static function fromValue(string $target): static
    {
        return self::tryFrom($target) ?: self::Submit;
    }
};
