<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Enums;

use Spatie\Enum\Enum;

/**
 * @method static self Company()
 * @method static self Individual()
 * @method static self ForeignEntity()
 * @method static self GovernmentBody()
 * @method static self Cooperative()
 * @method static self Association()
 * @method static self SoleTrader()
 * @method static self ExtensiveShareholding()
 * @method static self ExcessShares()
 * @method static self Unknown()
 * @method static self Trust()
 * @method static self Partnership()
 * @method static self UnknownEntity()
 */
class EntityType extends Enum
{
    protected static function values(): array
    {
        return [
            'Company' => 'Company',
            'Individual' => 'Individual',
            'ForeignEntity' => 'Foreign Entity',
            'GovernmentBody' => 'Government Body',
            'Cooperative' => 'Co-operative',
            'Association' => 'Association',
            'SoleTrader' => 'Sole Trader',
            'ExtensiveShareholding' => 'Extensive Shareholding',
            'ExcessShares' => 'Excess Shares',
            'Unknown' => 'Unknown',
            'Trust' => 'Trust',
            'Partnership' => 'Partnership',
            'UnknownEntity' => 'Unknown Entity',
        ];
    }
}
