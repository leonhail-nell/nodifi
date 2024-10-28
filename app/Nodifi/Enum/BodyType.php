<?php

declare(strict_types=1);

namespace App\Nodifi\Enum;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum BodyType: string
{
    use TriesFromNull, Values;

    case Coupe = 'Coupe';

    case FourWD = '4WD';

    case Hatch = 'Hatch';

    case Sedan = 'Sedan';

    case StationWagon = 'Station Wagon';

    case Utility = 'Utility';
}
