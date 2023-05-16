<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\EmploymentJobStatus  as NodifiEmploymentJobStatus;
use Spatie\Enum\Enum;

/**
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self casualTemp()
 * @method static self contract()
 * @method static self selfEmployed()
 * @method static self homeDutiesPrimaryCarer()
 * @method static self student()
 * @method static self retired()
 * @method static self unemployed()
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isCasualTemp(int|string $value = null)
 * @method static bool isContract(int|string $value = null)
 * @method static bool isSelfEmployed(int|string $value = null)
 * @method static bool isHomeDutiesPrimaryCarer(int|string $value = null)
 * @method static bool isStudent(int|string $value = null)
 * @method static bool isRetired(int|string $value = null)
 * @method static bool isUnemployed(int|string $value = null)
 */
class Employment extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiEmploymentJobStatus::fullTime()->value => static::fullTime()->value,
            NodifiEmploymentJobStatus::partTime()->value => static::partTime()->value,
            NodifiEmploymentJobStatus::casual()->value => static::casualTemp()->value,
            NodifiEmploymentJobStatus::contract()->value => static::contract()->value,
            NodifiEmploymentJobStatus::selfEmployedSoleTrader()->value => static::selfEmployed()->value,
            NodifiEmploymentJobStatus::selfEmployedCompany()->value => static::selfEmployed()->value,
            NodifiEmploymentJobStatus::selfEmployedOther()->value => static::selfEmployed()->value,
            NodifiEmploymentJobStatus::notGainFullyEmployed()->value => static::unemployed()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiEmploymentJobStatus::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'fullTime' => 'full time',
            'partTime' => 'part time',
            'casualTemp' => 'casual/temp',
            'contract' => 'contract',
            'selfEmployed' => 'self employed',
            'homeDutiesPrimaryCarer' => 'home duties/primary carer',
            'student' => 'student',
            'retired' => 'retired',
            'unemployed' => 'unemployed',
        ];
    }
}
