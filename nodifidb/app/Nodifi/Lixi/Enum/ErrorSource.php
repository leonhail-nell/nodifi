<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self DTD()
 * @method static self parser()
 * @method static self proprietary()
 * @method static self schematron()
 * @method static self XSD()
 * @method static self XSLT()
 *
 * @method static self isdTD(int|string $value = null)
 * @method static self isParser(int|string $value = null)
 * @method static self isProprietary(int|string $value = null)
 * @method static self isSchematron(int|string $value = null)
 * @method static self isxSD(int|string $value = null)
 * @method static self isxSLT(int|string $value = null)
 */
class ErrorSource extends Enum
{
    protected static function values(): array
    {
        return [
            'DTD' => 'DTD',
            'parser' => 'Parser',
            'proprietary' => 'Proprietary',
            'schematron' => 'Schematron',
            'XSD' => 'XSD',
            'XSLT' => 'XSLT',
        ];
    }
}
