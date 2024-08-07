<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self annuities()
 * @method static self childMaintenance()
 * @method static self dividends()
 * @method static self foreignSourced()
 * @method static self governmentBenefits()
 * @method static self interestIncome()
 * @method static self managedInvestment()
 * @method static self otherIncome()
 * @method static self privatePension()
 * @method static self rentalIncome()
 * @method static self salarySacrificeContribution()
 * @method static self superConcessionalContribution()
 * @method static self superExcessConcessionalContribution()
 * @method static self superNonConcessionalContribution()
 * @method static self superannuation()
 * @method static self workersCompensation()
 * @method static bool isAnnuities(int|string $value = null)
 * @method static bool isChildMaintenance(int|string $value = null)
 * @method static bool isDividends(int|string $value = null)
 * @method static bool isForeignSourced(int|string $value = null)
 * @method static bool isGovernmentBenefits(int|string $value = null)
 * @method static bool isInterestIncome(int|string $value = null)
 * @method static bool isManagedInvestment(int|string $value = null)
 * @method static bool isOtherIncome(int|string $value = null)
 * @method static bool isPrivatePension(int|string $value = null)
 * @method static bool isRentalIncome(int|string $value = null)
 * @method static bool isSalarySacrificeContribution(int|string $value = null)
 * @method static bool isSuperConcessionalContribution(int|string $value = null)
 * @method static bool isSuperExcessConcessionalContribution(int|string $value = null)
 * @method static bool isSuperNonConcessionalContribution(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isWorkersCompensation(int|string $value = null)
 */
class OtherIncomeType extends Enum
{
    protected static function values(): array
    {
        return [
            'annuities' => 'Annuities',
            'childMaintenance' => 'Child Maintenance',
            'dividends' => 'Dividends',
            'foreignSourced' => 'Foreign Sourced',
            'governmentBenefits' => 'Government Benefits',
            'interestIncome' => 'Interest Income',
            'managedInvestment' => 'Managed Investment',
            'otherIncome' => 'Other Income',
            'privatePension' => 'Private Pension',
            'rentalIncome' => 'Rental Income',
            'salarySacrificeContribution' => 'Salary Sacrifice Contribution',
            'superConcessionalContribution' => 'Super Concessional Contribution',
            'superExcessConcessionalContribution' => 'Super Excess Concessional Contribution',
            'superNonConcessionalContribution' => 'Super Non Concessional Contribution',
            'superannuation' => 'Superannuation',
            'workersCompensation' => 'Workers Compensation',
        ];
    }

    public function element(): ?string
    {
        return [
            'governmentBenefits' => 'governmentBenefits',
        ][$this->label] ?? null;
    }

    public function incomeKind(): ?string
    {
        return [
            'annuities' => '12-19',
            'childMaintenance' => '12-15',
            'dividends' => '12-18',
            'foreignSourced' => '12-26',
            'governmentBenefits' => '12-11',
            'interestIncome' => '12-19',
            'managedInvestment' => '12-19',
            'otherIncome' => '12-26',
            'privatePension' => '12-20',
            'rentalIncome' => '12-21',
            'salarySacrificeContribution' => '12-26',
            'superConcessionalContribution' => '12-22',
            'superExcessConcessionalContribution' => '12-22',
            'superNonConcessionalContribution' => '12-22',
            'superannuation' => '12-22',
            'workersCompensation' => '12-27',
        ][$this->label] ?? null;
    }
}
