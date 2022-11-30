<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;

class Liberty extends Calculator
{
    public function applicableHems(): Money
    {
        return $this->minimumGeneralLivingApplicable();
    }

    public function dependantAddition(): Money
    {
        return Money::make(450);
    }

    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::liberty();
    }

    public function minimumGeneralLivingApplicable(): Money
    {
        if ($this->input->relationshipStatus->isSingle()) {
            return $this->minimumGeneralLivingIndividual()->add(
                $this->applicableDependantAddition()
            );
        }

        if ($this->input->hasNonBorrowingSpouse()) {
            return $this->minimumGeneralLivingJoint()->add(
                $this->applicableDependantAddition()
            )->multiply(0.5);
        }

        return $this->minimumGeneralLivingJoint()->add(
            $this->applicableDependantAddition()
        );
    }

    public function minimumGeneralLivingIndividual(): Money
    {
        return Money::make(1217);
    }

    public function minimumGeneralLivingJoint(): Money
    {
        return Money::make(2409);
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(750);
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(650);
    }

    public function mortgageMultiplier(): string
    {
        return '0.0725';
    }

    public function uncommittedMonthlyIncomePrimary(): Money
    {
        $generalLiving = $this->input->relationshipStatus->isSingle()
            ? $this->minimumGeneralLivingIndividual()
            : $this->minimumGeneralLivingJoint();

        return $this
            ->input->netMonthlyTotalIncomePrimaryApplicant
            ->subtract(
                $this
                    ->input->newCommitmentMonthlyPayment
                    ->add($this->applicableAccommodationExpense())
                    ->add(Money::max(
                        $generalLiving->add($this->applicableDependantAddition()),
                        $this->input->generalLivingDeclared
                    ))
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
