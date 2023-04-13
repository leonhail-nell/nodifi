<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;

class Gla extends Calculator
{
    public function applicableHems(): Money
    {
        return $this->minimumGeneralLivingApplicable();
    }

    public function dependantAddition(): Money
    {
        return Money::make(250);
    }

    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::gla();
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
        return Money::make(1400);
    }

    public function minimumGeneralLivingJoint(): Money
    {
        return Money::make(2300);
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(650);
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(434);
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
                    ->add(Money::max(
                        $this->minimumGeneralLivingApplicable(),
                        $this->input->generalLivingDeclared
                    ))
                    ->add($this->input->creditCardExpense())
                    ->add($this->input->otherLiabilityExpenses)
            );
    }
}
