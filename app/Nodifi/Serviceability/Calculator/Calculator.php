<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\Calculator\Concerns\HasAccommodationExpenses;
use App\Nodifi\Serviceability\Calculator\Concerns\HasDependants;
use App\Nodifi\Serviceability\Calculator\Concerns\HasLivingExpenses;
use App\Nodifi\Serviceability\Calculator\Concerns\HasServiceability;
use App\Nodifi\Serviceability\Calculator\Concerns\HasUncommittedMonthlyIncome;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;

abstract class Calculator implements Arrayable, Jsonable
{
    use HasAccommodationExpenses;
    use HasDependants;
    use HasLivingExpenses;
    use HasServiceability;
    use HasUncommittedMonthlyIncome;
    use Makeable;

    protected ServiceabilityInput $input;

    public function __construct(ServiceabilityInput $input)
    {
        $this->input = $input;
    }

    abstract public function applicableHems(): Money;

    abstract public function lender(): LenderIdentifier;

    public function applicableNbsHems(): Money
    {
        return $this->applicableHems()->multipliedBy(
            $this->input->hemsProportionateSplitApplicable()
        );
    }

    public function applicableCalculation(): ApplicableCalculation
    {
        if ($this->input->applicants > 1) {
            return ApplicableCalculation::joint();
        }

        if ($this->input->relationshipStatus->isSingle() || $this->servicesOnPrimaryAlone()) {
            return ApplicableCalculation::primary();
        }

        return ApplicableCalculation::NBS();
    }

    public function surplus(): Money
    {
        if ($this->applicableCalculation()->isPrimary()) {
            return $this->uncommittedMonthlyIncomePrimary();
        }

        if ($this->applicableCalculation()->isJoint()) {
            return $this->uncommittedMonthlyIncomeWithJoint();
        }

        return $this->uncommittedMonthlyIncomeWithNonBorrowingSpouse();
    }

    /**
     * @return string|bool
     */
    public function serviceabilityOutcome()
    {
        if ($this->uncommittedMonthlyIncomeBeforeNewCommitment()->isGreaterThan(
            $this->input->newCommitmentMonthlyPayment
        )) {
            return true;
        }

        if ($this->nonBorrowingSpouseWarning()) {
            return (string) __('serviceability.calculator.nbs_income_required');
        }

        return $this->serviceable();
    }

    public function toArray(): array
    {
        return [
            'lender' => $this->lender()->label,
            'logo' => $this->lender()->logo(),
            'serviceable' => $this->serviceabilityOutcome(),
            'surplus' => [
                'raw' => $this->surplus()->toDecimal(),
                'formatted' => $this->surplus()->toDollars(),
            ],
        ];
    }

    public function toJson($options = 0)
    {
        return json_encode($this->toArray(), $options);
    }
}
