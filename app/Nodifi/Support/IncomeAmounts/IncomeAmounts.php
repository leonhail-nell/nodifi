<?php

declare(strict_types=1);

namespace App\Nodifi\Support\IncomeAmounts;

use App\Models\Application\Income;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;

final readonly class IncomeAmounts
{
    use Makeable;

    public const string COLUMN_BENEFIT_INCOME_AMOUNT = 'benefit_amount';

    public const string COLUMN_INVESTMENT_INCOME_AMOUNT = 'investment_income';

    public const string COLUMN_OTHER_INCOME_AMOUNT = 'net_income';

    public const string COLUMN_BUSINESS_INCOME_AMOUNT = 'revenue';

    public const string COLUMN_EMPLOYMENT_INCOME_AMOUNT = 'net_standard_pay';

    public function __construct(private Income $income) {}

    /**
     * @return \App\Nodifi\Money\Money The net income amount based on income kind.
     */
    public function amount(): Money
    {
        if (! $this->hasAmount()) {
            return Money::make(0);
        }

        if (filled($this->income->net_monthly_amount) && blank($this->rawAmount())) {
            return Money::make($this->income->net_monthly_amount);
        }

        return Money::make($this->rawAmount());
    }

    /**
     * @return \App\Nodifi\Enum\Values\Frequency The frequency/period/interval of the net income amount.
     */
    public function frequency(): ?Frequency
    {
        if (filled($this->income->income_period)) {
            return Frequency::from($this->income->income_period);
        }

        if (filled($this->income->net_monthly_amount) && $this->hasAmount() && blank($this->rawAmount())) {
            return Frequency::monthly();
        }

        return null;
    }

    /**
     * @return \App\Nodifi\Money\Money The net monthly income amount based on income kind.
     */
    public function monthlyAmount(): Money
    {
        if (filled($this->income->net_monthly_amount)) {
            return Money::make($this->income->net_monthly_amount);
        }

        if (filled($frequency = $this->frequency())) {
            return $this->amount()->normaliseFrequency(
                current: $frequency,
                new: Frequency::monthly()
            );
        }

        return Money::make(0);
    }

    /**
     * Each income kind saves the net income amount in a different column. This resolves what column the amount should
     * be saved in for this income.
     *
     * @return string The name of the column the net income amount is saved in.
     *
     * @throws \App\Nodifi\Support\IncomeAmounts\IncomeAmountsException If the income cannot have an amount.
     */
    public function column(): string
    {
        $kind = $this->income->income_kind;

        return match (true) {
            $kind->isCentrelink(),
            $kind->isAgePension(),
            $kind->isCarerAllowance(),
            $kind->isChildCareBenefit(),
            $kind->isDefenceServicePension(),
            $kind->isDisabilitySupportPension(),
            $kind->isFamilyAllowance(),
            $kind->isFamilyTaxBenefit(),
            $kind->isNewstart(),
            $kind->isOtherBenefits(),
            $kind->isParentingPayments(),
            $kind->isWidowsAllowance(),
            $kind->isYouthAllowance(),
            $kind->isChildSupport() => self::COLUMN_BENEFIT_INCOME_AMOUNT,
            $kind->isInvestmentIncome(),
            $kind->isDividends(),
            $kind->isOtherInvestment(),
            $kind->isPrivatePension(),
            $kind->isRentalIncome(),
            $kind->isSuperannuation() => self::COLUMN_INVESTMENT_INCOME_AMOUNT,
            $kind->isOtherIncome(),
            $kind->isIncomeProtectionPayment(),
            $kind->isWorkersCompensation() => self::COLUMN_OTHER_INCOME_AMOUNT,
            $kind->isSelfEmployed(),
            $kind->isBusinessIncome() => self::COLUMN_BUSINESS_INCOME_AMOUNT,
            $kind->isPAYGEmployment() => self::COLUMN_EMPLOYMENT_INCOME_AMOUNT,
            default => throw IncomeAmountsException::incomeCannotHaveAmount($this->income),
        };
    }

    public function hasAmount(): bool
    {
        return (bool) rescue(
            callback: fn () => $this->column(),
            rescue: false,
            report: false,
        );
    }

    private function rawAmount(): ?float
    {
        return $this->income->getAttribute($this->column());
    }
}
