<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\Nodifi\Enum\Values as Nodifi;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\From;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum State: string
{
    use From;
    use TriesFromNull;

    case AustralianCapitalTerritory = 'ACT';

    case NewSouthWales = 'NSW';

    case NorthernTerritory = 'NT';

    case NewZealand = 'NZ';

    case Other = 'OTH';

    case Overseas = 'OS';

    case Queensland = 'QLD';

    case SouthAustralia = 'SA';

    case Tasmania = 'TAS';

    case Victoria = 'VIC';

    case WesternAustralia = 'WA';

    public function toNodifi(): Nodifi\State
    {
        return match ($this) {
            self::AustralianCapitalTerritory => Nodifi\State::australianCapitalTerritory(),
            self::NewSouthWales => Nodifi\State::newSouthWales(),
            self::NorthernTerritory => Nodifi\State::northernTerritory(),
            self::NewZealand, self::Overseas, self::Other => Nodifi\State::outsideAustralia(),
            self::Queensland => Nodifi\State::queensland(),
            self::SouthAustralia => Nodifi\State::southAustralia(),
            self::Tasmania => Nodifi\State::tasmania(),
            self::Victoria => Nodifi\State::victoria(),
            self::WesternAustralia => Nodifi\State::westernAustralia(),
        };
    }
}
