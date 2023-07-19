<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self casualFullTime()
 * @method static self casualPartTime()
 * @method static self permanentFullTime()
 * @method static self permanentPartTime()
 * @method static self selfEmployedContractor()
 * @method static self pensioner()
 * @method static self selfFundedRetiree()
 * @method static self other()
 * @method static bool isCasualFullTime(int|string $value = null)
 * @method static bool isCasualPartTime(int|string $value = null)
 * @method static bool isPermanentFullTime(int|string $value = null)
 * @method static bool isPermanentPartTime(int|string $value = null)
 * @method static bool isSelfEmployedContractor(int|string $value = null)
 * @method static bool isPensioner(int|string $value = null)
 * @method static bool isSelfFundedRetiree(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class EmploymentType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            EmploymentJobStatus::fullTime()->value => static::permanentFullTime()->value,
            EmploymentJobStatus::partTime()->value => static::permanentPartTime()->value,
            EmploymentJobStatus::casual()->value => static::casualFullTime()->value,
            EmploymentJobStatus::contract()->value => static::casualFullTime()->value,
            EmploymentJobStatus::otherIncome()->value => static::other()->value,
            EmploymentJobStatus::selfEmployedCompany()->value => static::selfEmployedContractor()->value,
            EmploymentJobStatus::selfEmployedOther()->value => static::selfEmployedContractor()->value,
            EmploymentJobStatus::selfEmployedSoleTrader()->value => static::selfEmployedContractor()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return EmploymentJobStatus::class;
    }

    protected static function values(): array
    {
        return [
            'casualFullTime' => 'CASUAL_FULL_TIME',
            'casualPartTime' => 'CASUAL_PART_TIME',
            'permanentFullTime' => 'PERMANENT_FULL_TIME',
            'permanentPartTime' => 'PERMANENT_PART_TIME',
            'selfEmployedContractor' => 'SELF_EMPLOYED_CONTRACTOR',
            'pensioner' => 'PENSIONER',
            'selfFundedRetiree' => 'SELF_FUNDED_RETIREE',
            'other' => 'OTHER',
        ];
    }
}
