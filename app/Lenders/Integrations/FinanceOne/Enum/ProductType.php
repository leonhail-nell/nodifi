<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self conSEco()
 * @method static self conSBro()
 * @method static self conSSil()
 * @method static self conSGol()
 * @method static self conSPlat()
 * @method static self conSPrim()
 * @method static self comSSil()
 * @method static self comSGol()
 * @method static self comSPlat()
 * @method static bool isConSEco(int|string $value = null)
 * @method static bool isConSBro(int|string $value = null)
 * @method static bool isConSSil(int|string $value = null)
 * @method static bool isConSGol(int|string $value = null)
 * @method static bool isConSPlat(int|string $value = null)
 * @method static bool isConSPrim(int|string $value = null)
 * @method static bool isComSSil(int|string $value = null)
 * @method static bool isComSGol(int|string $value = null)
 * @method static bool isComSPlat(int|string $value = null)
 */
class ProductType extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return array_map('strval', static::values());
    }

    protected static function values(): array
    {
        return [
            'conSEco' => 'CON.S.ECO',
            'conSBro' => 'CON.S.BRO',
            'conSSil' => 'CON.S.SIL',
            'conSGol' => 'CON.S.GOL',
            'conSPlat' => 'CON.S.PLAT',
            'conSPrim' => 'CON.S.PRIM',
            'comSSil' => 'COM.S.SIL',
            'comSGol' => 'COM.S.GOL',
            'comSPlat' => 'COM.S.PLAT',
        ];
    }
}
