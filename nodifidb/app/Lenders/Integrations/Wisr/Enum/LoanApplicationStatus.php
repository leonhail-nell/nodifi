<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self notSubmitted()
 * @method static self saving()
 * @method static self saved()
 * @method static self pending()
 * @method static self preSubmitNsrFailed()
 * @method static self awaitingAssessment()
 * @method static self creditAssessment()
 * @method static self verifications()
 * @method static self approved()
 * @method static self readyToSettle()
 * @method static self settled()
 * @method static self withdrawn()
 * @method static self declined()
 * @method static bool isNotSubmitted(int|string $value = null)
 * @method static bool isSaving(int|string $value = null)
 * @method static bool isSaved(int|string $value = null)
 * @method static bool isPending(int|string $value = null)
 * @method static bool isPreSubmitNsrFailed(int|string $value = null)
 * @method static bool isAwaitingAssessment(int|string $value = null)
 * @method static bool isCreditAssessment(int|string $value = null)
 * @method static bool isVerifications(int|string $value = null)
 * @method static bool isApproved(int|string $value = null)
 * @method static bool isReadyToSettle(int|string $value = null)
 * @method static bool isSettled(int|string $value = null)
 * @method static bool isWithdrawn(int|string $value = null)
 * @method static bool isDeclined(int|string $value = null)
 */
class LoanApplicationStatus extends Enum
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
            'notSubmitted' => 'NotSubmitted',
            'saving' => 'Saving',
            'saved' => 'Saved',
            'pending' => 'Pending',
            'preSubmitNsrFailed' => 'PreSubmitNsrFailed',
            'awaitingAssessment' => 'AwaitingAssessment',
            'creditAssessment' => 'CreditAssessment',
            'verifications' => 'Verifications',
            'approved' => 'Approved',
            'readyToSettle' => 'ReadyToSettle',
            'settled' => 'Settled',
            'withdrawn' => 'Withdrawn',
            'declined' => 'Declined',
        ];
    }

    /**
     * A definitive status determines the end of a processing chain.
     * This may occur either with success or failure as a subset.
     */
    public function isDefinitive(): bool
    {
        return in_array($this, [
            static::notSubmitted(),
            static::saved(),
            static::preSubmitNsrFailed(),
            static::awaitingAssessment(),
            static::creditAssessment(),
            static::verifications(),
            static::approved(),
            static::readyToSettle(),
            static::settled(),
            static::withdrawn(),
            static::declined(),
        ]);
    }

    public function isNotDefinitive(): bool
    {
        return ! $this->isDefinitive();
    }

    public function isSuccess(): bool
    {
        return ! $this->isFailure();
    }

    public function requiresBackoff(): bool
    {
        return in_array($this, [
            static::awaitingAssessment(),
            static::creditAssessment(),
            static::verifications(),
            static::approved(),
            static::readyToSettle(),
        ]);
    }

    public function isFailure(): bool
    {
        return in_array($this, [
            static::preSubmitNsrFailed(),
            static::declined(),
        ]);
    }
}
