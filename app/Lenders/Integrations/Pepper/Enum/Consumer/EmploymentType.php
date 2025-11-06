<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use App\Enums\Applications\NoIncomeReason;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use Spatie\Enum\Enum;

/**
 * @method static self casuallyEmployed()
 * @method static self contractor()
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self selfEmployed()
 * @method static self unemployed()
 * @method static self student()
 * @method static self pension()
 * @method static bool isCasuallyEmployed(int|string $value = null)
 * @method static bool isContractor(int|string $value = null)
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isSelfEmployed(int|string $value = null)
 * @method static bool isUnemployed(int|string $value = null)
 * @method static bool isStudent(int|string $value = null)
 * @method static bool isPension(int|string $value = null)
 */
class EmploymentType extends Enum
{
    public static function fromIncome(Income $income): ?self
    {
        $kind = $income->income_kind;

        $status = EmploymentJobStatus::tryFromNull($income->employment_job_status);

        $noIncomeReason = NoIncomeReason::tryFromNull($income->no_income_reason);

        return match (true) {
            $kind?->isPAYGEmployment() && $status?->isFullTime() => self::fullTime(),
            $kind?->isPAYGEmployment() && $status?->isPartTime() => self::partTime(),
            $kind?->isPAYGEmployment() && $status?->isCasual() => self::casuallyEmployed(),
            $kind?->isPAYGEmployment() && $status?->isContract() => self::contractor(),
            $kind?->isSelfEmployed() => self::selfEmployed(),
            $kind?->isNoIncome() && $noIncomeReason === NoIncomeReason::Student => self::student(),
            $income->isCentrelink() => self::pension(),
            default => null,
        };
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
            'student' => 'Student',
            'pension' => 'Pensioner',
        ];
    }
}
