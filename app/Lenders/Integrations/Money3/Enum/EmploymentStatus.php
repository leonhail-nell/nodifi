<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use Spatie\Enum\Enum;

/**
 * @method static self benefits()
 * @method static self fullTime()
 * @method static self casualMoreThan20Hrs()
 * @method static self casualLessThan20Hrs()
 * @method static self partTime()
 * @method static self contractor()
 * @method static self selfEmployed()
 * @method static self agedPensioner()
 * @method static bool isBenefits(int|string $value = null)
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isCasualMoreThan20Hrs(int|string $value = null)
 * @method static bool isCasualLessThan20Hrs(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isContractor(int|string $value = null)
 * @method static bool isSelfEmployed(int|string $value = null)
 * @method static bool isAgedPensioner(int|string $value = null)
 */
class EmploymentStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            EmploymentJobStatus::fullTime()->value => static::fullTime()->value,
            EmploymentJobStatus::partTime()->value => static::partTime()->value,
            EmploymentJobStatus::casual()->value => static::casualMoreThan20Hrs()->value,
            EmploymentJobStatus::contract()->value => static::contractor()->value,
            EmploymentJobStatus::selfEmployedSoleTrader()->value => static::selfEmployed()->value,
            EmploymentJobStatus::selfEmployedCompany()->value => static::selfEmployed()->value,
            EmploymentJobStatus::selfEmployedOther()->value => static::selfEmployed()->value,
            EmploymentJobStatus::notGainFullyEmployed()->value => static::benefits()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return EmploymentJobStatus::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'benefits' => 'Benefits',
            'fullTime' => 'Full Time',
            'casualMoreThan20Hrs' => 'Casual More Than 20hrs',
            'casualLessThan20Hrs' => 'Casual Less Than 20hrs',
            'partTime' => 'Part Time',
            'contractor' => 'Contractor',
            'selfEmployed' => 'Self-Employed',
            'agedPensioner' => 'Aged Pensioner',
        ];
    }
}
