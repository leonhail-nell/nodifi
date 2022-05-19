<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self DTD()
 * @method static self parser()
 * @method static self proprietary()
 * @method static self schematron()
 * @method static self XSD()
 * @method static self XSLT()
 *
 * @method static bool isDTD(int|string $value = null)
 * @method static bool isParser(int|string $value = null)
 * @method static bool isProprietary(int|string $value = null)
 * @method static bool isSchematron(int|string $value = null)
 * @method static bool isXSD(int|string $value = null)
 * @method static bool isXSLT(int|string $value = null)
 */
class ErrorSource extends Enum
{
    protected static function values(): array
    {
        return [
            'parser' => 'Parser',
            'proprietary' => 'Proprietary',
            'schematron' => 'Schematron',
        ];
    }
}
