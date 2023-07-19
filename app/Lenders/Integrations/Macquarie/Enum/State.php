<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\State as NodifiState;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self newSouthWales()
 * @method static self victoria()
 * @method static self queensland()
 * @method static self southAustralia()
 * @method static self westernAustralia()
 * @method static self tasmania()
 * @method static self australianCapitalTerritory()
 * @method static self northernTerritory()
 * @method static self overseas()
 * @method static bool isNewsouthWales(int|string $value = null)
 * @method static bool isVictoria(int|string $value = null)
 * @method static bool isQueensland(int|string $value = null)
 * @method static bool isSouthAustralia(int|string $value = null)
 * @method static bool isWesternAustralia(int|string $value = null)
 * @method static bool isTasmania(int|string $value = null)
 * @method static bool isAustralianCapitalTerritory(int|string $value = null)
 * @method static bool isNorthernTerritory(int|string $value = null)
 * @method static bool isOverseas(int|string $value = null)
 */
class State extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiState::australianCapitalTerritory()->value => static::australianCapitalTerritory()->value,
            NodifiState::newSouthWales()->value => static::newSouthWales()->value,
            NodifiState::northernTerritory()->value => static::northernTerritory()->value,
            NodifiState::queensland()->value => static::queensland()->value,
            NodifiState::southAustralia()->value => static::southAustralia()->value,
            NodifiState::tasmania()->value => static::tasmania()->value,
            NodifiState::victoria()->value => static::victoria()->value,
            NodifiState::westernAustralia()->value => static::westernAustralia()->value,
            NodifiState::outsideAustralia()->value => static::overseas()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiState::class;
    }

    protected static function values(): array
    {
        return [
            'newSouthWales' => 'NEW_SOUTH_WALES',
            'victoria' => 'VICTORIA',
            'queensland' => 'QUEENSLAND',
            'southAustralia' => 'SOUTH_AUSTRALIA',
            'westernAustralia' => 'WESTERN_AUSTRALIA',
            'tasmania' => 'TASMANIA',
            'australianCapitalTerritory' => 'AUSTRALIAN_CAPITAL_TERRITORY',
            'northernTerritory' => 'NORTHERN_TERRITORY',
            'overseas' => 'OVERSEAS',
        ];
    }
}
