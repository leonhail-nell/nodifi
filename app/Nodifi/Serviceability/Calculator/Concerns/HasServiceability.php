<?php

namespace App\Nodifi\Serviceability\Calculator\Concerns;

use App\Nodifi\Money\Money;

trait HasServiceability
{
    abstract public function uncommittedMonthlyIncomePrimary(): Money;

    abstract public function uncommittedMonthlyIncomeWithJoint(): Money;

    abstract public function uncommittedMonthlyIncomeWithNonBorrowingSpouse(): Money;

    public function nonBorrowingSpouseWarning(): bool
    {
        return $this->input->nonBorrowingSpouseIncomeEntered() === false
            && $this->servicesOnPrimaryAlone() === false;
    }

    public function serviceable(): bool
    {
        return $this
            ->uncommittedMonthlyIncomeBeforeNewCommitment()
            ->greaterThan($this->input->newCommitmentMonthlyPayment);
    }

    public function servicesOnPrimaryAlone(): bool
    {
        return $this->uncommittedMonthlyIncomePrimary()->greaterThan(Money::make(0));
    }

    public function servicesWithJoint(): bool
    {
        return $this->uncommittedMonthlyIncomeWithJoint()->greaterThan(Money::make(0));
    }

    public function servicesWithNonBorrowingSpouse(): bool
    {
        return $this->uncommittedMonthlyIncomeWithNonBorrowingSpouse()->greaterThan(Money::make(0));
    }
}
