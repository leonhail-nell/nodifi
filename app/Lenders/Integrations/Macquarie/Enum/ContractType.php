<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self standard()
 * @method static self creditLimit()
 * @method static self masterAgreement()
 * @method static self masterDrawdown()
 * @method static bool isStandard(int|string $value = null)
 * @method static bool isCreditlimit(int|string $value = null)
 * @method static bool isMasterAgreement(int|string $value = null)
 * @method static bool isMasterDrawdown(int|string $value = null)
 */
class ContractType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    protected static function values(): array
    {
        return [
            'standard' => 'STANDARD',
            'creditLimit' => 'CREDIT_LIMIT',
            'masterAgreement' => 'MASTER_AGREEMENT',
            'masterDrawdown' => 'MASTER_DRAWDOWN',
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }
}
