<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\State as NodifiState;
use Spatie\Enum\Enum;

/**
 * @method static self wa()
 * @method static self sa()
 * @method static self nsw()
 * @method static self tas()
 * @method static self nt()
 * @method static self qld()
 * @method static self act()
 * @method static self vic()
 * @method static bool isWA(int|string $value = null)
 * @method static bool isSA(int|string $value = null)
 * @method static bool isNsw(int|string $value = null)
 * @method static bool isTas(int|string $value = null)
 * @method static bool isNT(int|string $value = null)
 * @method static bool isQld(int|string $value = null)
 * @method static bool isAct(int|string $value = null)
 * @method static bool isVic(int|string $value = null)
 */
class State extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiState::australianCapitalTerritory()->value => static::act()->value,
            NodifiState::newSouthWales()->value => static::nsw()->value,
            NodifiState::northernTerritory()->value => static::nt()->value,
            NodifiState::queensland()->value => static::qld()->value,
            NodifiState::southAustralia()->value => static::sa()->value,
            NodifiState::tasmania()->value => static::tas()->value,
            NodifiState::victoria()->value => static::vic()->value,
            NodifiState::westernAustralia()->value => static::wa()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiState::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'wa' => 'W.A',
            'sa' => 'S.A',
            'nsw' => 'NSW',
            'tas' => 'TAS',
            'nt' => 'N.T',
            'qld' => 'QLD',
            'act' => 'ACT',
            'vic' => 'VIC',
        ];
    }
}
