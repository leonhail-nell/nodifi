<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\Nodifi\Enum\Values\State;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Options;
use InvalidArgumentException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AuState: string
{
    use Options;
    use TriesFromNull;

    case ACT = 'ACT';

    case NSW = 'NSW';

    case NT = 'NT';

    case QLD = 'QLD';

    case SA = 'SA';

    case TAS = 'TAS';

    case VIC = 'VIC';

    case WA = 'WA';

    public static function fromName(?string $name): ?self
    {
        if (is_null($name)) {
            return null;
        }

        return match (strtolower($name)) {
            'australian capital territory' => self::ACT,
            'new south wales' => self::NSW,
            'northern territory' => self::NT,
            'queensland' => self::QLD,
            'south australia' => self::SA,
            'tasmania' => self::TAS,
            'victoria' => self::VIC,
            'western australia' => self::WA,
            default => throw new InvalidArgumentException("Unable to parse `{$name}` into an Australia state"),
        };
    }

    public function full(): string
    {
        return match ($this) {
            self::ACT => 'Australian Capital Territory',
            self::NSW => 'New South Wales',
            self::NT => 'Northern Territory',
            self::QLD => 'Queensland',
            self::SA => 'South Australia',
            self::TAS => 'Tasmania',
            self::VIC => 'Victoria',
            self::WA => 'Western Australia',
        };
    }

    public function toState(): State
    {
        return match ($this) {
            self::ACT => State::australianCapitalTerritory(),
            self::NSW => State::newSouthWales(),
            self::NT => State::northernTerritory(),
            self::QLD => State::queensland(),
            self::SA => State::southAustralia(),
            self::TAS => State::tasmania(),
            self::VIC => State::victoria(),
            self::WA => State::westernAustralia(),
        };
    }

    public function toPostcode(): string
    {
        return match ($this) {
            self::ACT => '2600',
            self::NSW => '2000',
            self::NT => '0800',
            self::QLD => '4000',
            self::SA => '5000',
            self::TAS => '7000',
            self::VIC => '3000',
            self::WA => '6000',
        };
    }
}
