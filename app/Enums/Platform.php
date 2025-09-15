<?php

declare(strict_types=1);

namespace App\Enums;

use App\Models\Application as Models;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Options;
use InvalidArgumentException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Platform: string
{
    use Options;

    case Afx = 'Asset Finance Exchange';

    case IntroducerPortal = 'Introducer Portal';

    case CustomerPortal = 'Customer Portal';

    case Nodifi = 'Nodifi';

    private const string AFX_ID = '1052473020231610368';

    private const string NODIFI_ID = '1052472990867288064';

    private const string INTRODUCER_PORTAL_ID = '1052473021523456000';

    private const string CUSTOMER_PORTAL_ID = '1067684405925519360';

    public static function fromModel(Models\Platform $platform): static
    {
        return match (true) {
            $platform->id === self::AFX_ID => self::Afx,
            $platform->id === self::NODIFI_ID => self::Nodifi,
            $platform->id === self::INTRODUCER_PORTAL_ID => self::IntroducerPortal,
            $platform->id === self::CUSTOMER_PORTAL_ID => self::CustomerPortal,
            default => throw new InvalidArgumentException("Unhandled platform `{$platform->id}`")
        };
    }

    public function id(): string
    {
        return match ($this) {
            self::Afx => self::AFX_ID,
            self::IntroducerPortal => self::INTRODUCER_PORTAL_ID,
            self::Nodifi => self::NODIFI_ID,
            self::CustomerPortal => self::CUSTOMER_PORTAL_ID,
        };
    }
}
