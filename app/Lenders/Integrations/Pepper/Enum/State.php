<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\State as NodifiState;
use Spatie\Enum\Enum;

/**
 * @method static self ACT()
 * @method static self INT()
 * @method static self NSW()
 * @method static self NT()
 * @method static self QLD()
 * @method static self SA()
 * @method static self TAS()
 * @method static self VIC()
 * @method static self WA()
 * @method static bool isACT(int|string $value = null)
 * @method static bool isINT(int|string $value = null)
 * @method static bool isNSW(int|string $value = null)
 * @method static bool isNT(int|string $value = null)
 * @method static bool isQLD(int|string $value = null)
 * @method static bool isSA(int|string $value = null)
 * @method static bool isTAS(int|string $value = null)
 * @method static bool isVIC(int|string $value = null)
 * @method static bool isWA(int|string $value = null)
 */
class State extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiState::australianCapitalTerritory()->value => static::ACT()->value,
            NodifiState::newSouthWales()->value => static::NSW()->value,
            NodifiState::northernTerritory()->value => static::NT()->value,
            NodifiState::queensland()->value => static::QLD()->value,
            NodifiState::southAustralia()->value => static::SA()->value,
            NodifiState::tasmania()->value => static::TAS()->value,
            NodifiState::victoria()->value => static::VIC()->value,
            NodifiState::westernAustralia()->value => static::WA()->value,
            NodifiState::outsideAustralia()->value => static::INT()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiState::class;
    }
}
