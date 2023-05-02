<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use Spatie\Enum\Enum;

/**
 * @method static self casuallyEmployed()
 * @method static self contractor()
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self selfEmployed()
 * @method static self unemployed()
 * @method static bool isCasuallyEmployed(int|string $value = null)
 * @method static bool isContractor(int|string $value = null)
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isSelfEmployed(int|string $value = null)
 * @method static bool isUnemployed(int|string $value = null)
 */
class EmploymentType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            EmploymentJobStatus::fullTime()->value => static::fullTime()->value,
            EmploymentJobStatus::partTime()->value => static::partTime()->value,
            EmploymentJobStatus::casual()->value => static::casuallyEmployed()->value,
            EmploymentJobStatus::contract()->value => static::contractor()->value,
            EmploymentJobStatus::selfEmployedSoleTrader()->value => static::selfEmployed()->value,
            EmploymentJobStatus::selfEmployedCompany()->value => static::selfEmployed()->value,
            EmploymentJobStatus::selfEmployedOther()->value => static::selfEmployed()->value,
            EmploymentJobStatus::notGainFullyEmployed()->value => static::unemployed()->value,
            EmploymentJobStatus::otherIncome()->value => static::unemployed()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return EmploymentJobStatus::class;
    }

    protected static function values(): array
    {
        return [
            'casuallyEmployed' => 'Casually Employed',
            'contractor' => 'Contractor',
            'fullTime' => 'Full Time',
            'partTime' => 'Part Time',
            'selfEmployed' => 'Self Employed',
            'unemployed' => 'Unemployed',
        ];
    }
}
