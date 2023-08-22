<?php

namespace App\Nodifi\Enum\Values\Lookups\Wisr;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use Spatie\Enum\Enum;

/**
 * @method static self casual()
 * @method static self contract()
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self selfEmployed()
 * @method static self unemployed()
 * @method static bool isCasual(int|string $value = null)
 * @method static bool isContract(int|string $value = null)
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isSelfEmployed(int|string $value = null)
 * @method static bool isUnemployed(int|string $value = null)
 */
class EmploymentStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function lenderDefault(): ?Enum
    {
        return static::unemployed();
    }

    public static function map(): array
    {
        return [
            EmploymentJobStatus::casual()->value => static::casual()->value,
            EmploymentJobStatus::contract()->value => static::contract()->value,
            EmploymentJobStatus::fullTime()->value => static::fullTime()->value,
            EmploymentJobStatus::partTime()->value => static::partTime()->value,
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
            'fullTime' => 'full-time',
            'partTime' => 'part-time',
            'selfEmployed' => 'self-employed',
        ];
    }
}
