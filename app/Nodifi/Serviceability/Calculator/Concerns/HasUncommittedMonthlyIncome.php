<?php

namespace App\Nodifi\Serviceability\Calculator\Concerns;

use App\Nodifi\Money\Money;
use RuntimeException;

trait HasUncommittedMonthlyIncome
{
    abstract public function uncommittedMonthlyIncomePrimary(): Money;

    abstract public function uncommittedMonthlyIncomeWithJoint(): Money;

    abstract public function uncommittedMonthlyIncomeWithNonBorrowingSpouse(): Money;

    /**
     * @throws \RuntimeException
     */
    public function uncommittedMonthlyIncomeBeforeNewCommitment(): Money
    {
        switch (true) {
            case $this->applicableCalculation()->isPrimary():
                $uncommittedMonthlyIncome = $this->uncommittedMonthlyIncomePrimary();

                break;

            case $this->applicableCalculation()->isJoint():
                $uncommittedMonthlyIncome = $this->uncommittedMonthlyIncomeWithJoint();

                break;

            case $this->applicableCalculation()->isNBS():
                $uncommittedMonthlyIncome = $this->uncommittedMonthlyIncomeWithNonBorrowingSpouse();

                break;

            default:
                throw new RuntimeException('Unable to determine uncommitted monthly income before new commitment.');
        }

        return $uncommittedMonthlyIncome->add($this->input->newCommitmentMonthlyPayment);
    }
}
