<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Nodifi\Enum\Values\Gender as NodifiGender;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Gender: string
{
    case Male = 'M';

    case Female = 'F';

    case Unknown = 'U';

    public static function fromNodifiGender(?NodifiGender $gender): self
    {
        return match (true) {
            $gender?->isMale() => self::Male,
            $gender?->isFemale() => self::Female,
            default => self::Unknown,
        };
    }

    public function toNodifiGender(): NodifiGender
    {
        return match ($this) {
            self::Male => NodifiGender::male(),
            self::Female => NodifiGender::female(),
            self::Unknown => NodifiGender::other(),
        };
    }
}
