<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self rateEstimatePending()
 * @method static self rateEstimateSuccessful()
 * @method static self rateEstimateReduced()
 * @method static self rateEstimateDeclined()
 * @method static self rateEstimateExpired()
 * @method static self rateEstimateNoRecord()
 * @method static self rateEstimateInValid()
 * @method static self rateEstimateError()
 * @method static self rateEstimateValidationError()
 * @method static self rateEstimateAccountSuspended()
 * @method static bool isRateEstimatePending(int|string $value = null)
 * @method static bool isRateEstimateSuccessful(int|string $value = null)
 * @method static bool isRateEstimateReduced(int|string $value = null)
 * @method static bool isRateEstimateDeclined(int|string $value = null)
 * @method static bool isRateEstimateExpired(int|string $value = null)
 * @method static bool isRateEstimateNoRecord(int|string $value = null)
 * @method static bool isRateEstimateInValid(int|string $value = null)
 * @method static bool isRateEstimateError(int|string $value = null)
 * @method static bool isRateEstimateValidationError(int|string $value = null)
 * @method static bool isRateEstimateAccountSuspended(int|string $value = null)
 */
class RateEstimateStatus extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'rateEstimatePending' => 'RateEstimatePending',
            'rateEstimateSuccessful' => 'RateEstimateSuccessful',
            'rateEstimateReduced' => 'RateEstimateReduced',
            'rateEstimateDeclined' => 'RateEstimateDeclined',
            'rateEstimateExpired' => 'RateEstimateExpired',
            'rateEstimateNoRecord' => 'RateEstimateNoRecord',
            'rateEstimateInValid' => 'RateEstimateInValid',
            'rateEstimateError' => 'RateEstimateError',
            'rateEstimateValidationError' => 'RateEstimateValidationError',
            'rateEstimateAccountSuspended' => 'RateEstimateAccountSuspended',
        ];
    }

    /**
     * A definitive status determines the end of a processing chain.
     * This may occur either with success or failure as a subset.
     */
    public function isDefinitive(): bool
    {
        return in_array($this, [
            static::rateEstimateSuccessful(),
            static::rateEstimateReduced(),
            static::rateEstimateDeclined(),
            static::rateEstimateExpired(),
            static::rateEstimateNoRecord(),
            static::rateEstimateInValid(),
            static::rateEstimateError(),
            static::rateEstimateValidationError(),
            static::rateEstimateAccountSuspended(),
        ]);
    }

    public function isNotDefinitive(): bool
    {
        return ! $this->isDefinitive();
    }

    public function isSuccess(): bool
    {
        return in_array($this, [
            static::rateEstimateSuccessful(),
            static::rateEstimateReduced(),
            static::rateEstimateNoRecord(),
        ]);
    }

    public function isFailure(): bool
    {
        return in_array($this, [
            static::rateEstimateDeclined(),
            static::rateEstimateExpired(),
            static::rateEstimateInValid(),
            static::rateEstimateError(),
            static::rateEstimateValidationError(),
            static::rateEstimateAccountSuspended(),
        ]);
    }
}
