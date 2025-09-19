<?php

declare(strict_types=1);

namespace App\Enablement\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum IndividualDetailsStatus: string
{
    case NotSent = 'Not Sent';

    case Sent = 'Sent';

    case Signed = 'Signed';

    case ManuallySigned = 'Manually Signed';

    case NotSigned = 'Not Signed';

    case Active = 'Active';

    case Disabled = 'Disabled';

    case Expired = 'Expired';

    case Void = 'Void';

    public function isSigned(): bool
    {
        return in_array($this, [
            self::Signed,
            self::ManuallySigned,
        ]);
    }
}
