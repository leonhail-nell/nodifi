<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;

class Finance1 extends Calculator
{
    public function applicableHems(): Money
    {
        return $this->minimumGeneralLivingApplicable();
    }

    public function dependantAddition(): Money
    {
        return Money::make(230);
    }

    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::finance1();
    }

    public function minimumGeneralLivingApplicable(): Money
    {
        if ($this->input->relationshipStatus->isSingle()) {
            $base = $this->minimumGeneralLivingIndividual();
        } elseif ($this->input->hasNonBorrowingSpouse()) {
            $base = $this->minimumGeneralLivingJoint()->multiply(0.5);
        } else {
            $base = $this->minimumGeneralLivingJoint();
        }

        return $base->add(
            $this->applicableDependantAddition()
        );
    }

    public function minimumGeneralLivingIndividual(): Money
    {
        return Money::make(1465);
    }

    public function minimumGeneralLivingJoint(): Money
    {
        return Money::make(2650);
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(0);
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(0);
    }

    public function uncommittedMonthlyIncomePrimary(): Money
    {
        $generalLiving = Money::max(
            ($this->input->relationshipStatus->isSingle()
                ? $this->minimumGeneralLivingIndividual()
                : $this->minimumGeneralLivingJoint())->add($this->applicableDependantAddition()),
            $this->input->generalLivingDeclared
        );

        return $this
            ->input->netMonthlyTotalIncomePrimaryApplicant
            ->subtract(
                $this
                    ->input->newCommitmentMonthlyPayment
                    ->add($this->applicableAccommodationExpense())
                    ->add(Money::max($generalLiving, $this->input->generalLivingDeclared))
                    ->add($this->input->creditCardExpense())
                    ->add($this->input->otherLiabilityExpenses)
            );
    }

    public function uncommittedMonthlyIncomeWithJoint(): Money
    {
        return $this
            ->input->netMonthlyTotalIncomePrimaryApplicant
            ->add($this->input->netMonthlyTotalIncomeSecondaryApplicant)
            ->subtract(
                $this
                    ->input->newCommitmentMonthlyPayment
                    ->add($this->applicableAccommodationExpense())
                    ->add(Money::max(
                        $this->minimumGeneralLivingJoint()->add($this->applicableDependantAddition()),
                        $this->input->generalLivingDeclared
                    ))
                    ->add($this->input->creditCardExpense())
                    ->add($this->input->otherLiabilityExpenses)
            );
    }

    public function uncommittedMonthlyIncomeWithNonBorrowingSpouse(): Money
    {
        return $this
            ->input->netMonthlyTotalIncomePrimaryApplicant
            ->subtract(
                $this
                    ->input->newCommitmentMonthlyPayment
                    ->add($this->applicableAccommodationExpense())
                    ->add(Money::max($this->minimumGeneralLivingApplicable(), $this->input->generalLivingDeclared))
                    ->add($this->input->creditCardExpense())
                    ->add($this->input->otherLiabilityExpenses)
            );
    }
}
