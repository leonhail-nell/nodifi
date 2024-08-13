<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use Spatie\Enum\Enum;

/**
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self casual()
 * @method static self other()
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isCasual(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class Basis extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            EmploymentJobStatus::fullTime()->value => static::fullTime()->value,
            EmploymentJobStatus::partTime()->value => static::partTime()->value,
            EmploymentJobStatus::casual()->value => static::casual()->value,
            EmploymentJobStatus::otherIncome()->value => static::fullTime()->value,
            EmploymentJobStatus::contract()->value => static::fullTime()->value,
            EmploymentJobStatus::selfEmployedSoleTrader()->value => static::fullTime()->value,
            EmploymentJobStatus::selfEmployedCompany()->value => static::fullTime()->value,
            EmploymentJobStatus::selfEmployedOther()->value => static::fullTime()->value,
            EmploymentJobStatus::notGainFullyEmployed()->value => static::fullTime()->value,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'fullTime' => 'full_time',
            'partTime' => 'part_time',
        ];
    }

    public function nodifiEnum(): string
    {
        return EmploymentJobStatus::class;
    }
}
