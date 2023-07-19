<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self individualPayg()
 * @method static self individualSoleTrader()
 * @method static bool isIndividualPayg(int|string $value = null)
 * @method static bool isIndividualSoleTrader(int|string $value = null)
 */
class FinancialStatementApplication extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }

    protected static function values(): array
    {
        return [
            'individualPayg' => 'INDIVIDUAL PAYG',
            'individualSoleTrader' => 'INDIVIDUALSOLE TRADER',
        ];
    }
}
