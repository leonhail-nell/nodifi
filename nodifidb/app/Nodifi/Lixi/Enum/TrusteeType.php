<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self company()
 * @method static self individual()
 * @method static self individualAndCompany()
 * @method static self mulitpleCompanies()
 * @method static self mulitpleIndividuals()
 * @method static self multipleCompanies()
 * @method static self multipleIndividuals()
 *
 * @method static bool isCompany(int|string $value = null)
 * @method static bool isIndividual(int|string $value = null)
 * @method static bool isIndividualAndCompany(int|string $value = null)
 * @method static bool isMulitpleCompanies(int|string $value = null)
 * @method static bool isMulitpleIndividuals(int|string $value = null)
 * @method static bool isMultipleCompanies(int|string $value = null)
 * @method static bool isMultipleIndividuals(int|string $value = null)
 */
class TrusteeType extends Enum
{
    protected static function values(): array
    {
        return [
            'company' => 'Company',
            'individual' => 'Individual',
            'individualAndCompany' => 'Individual and Company',
            'mulitpleCompanies' => 'Mulitple Companies',
            'mulitpleIndividuals' => 'Mulitple Individuals',
            'multipleCompanies' => 'Multiple Companies',
            'multipleIndividuals' => 'Multiple Individuals',
        ];
    }
}
