<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\ApplicantAsset;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Income as PepperIncome;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Liability as PepperLiability;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Consumer\BasicExpenseType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\OtherExpenseType;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Illuminate\Support\Collection;

final class Serviceability extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\ApplicantAsset[] */
    public array $applicantAssets;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\BasicExpense[] */
    public array $basicExpenses;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Income[] */
    public array $income;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Liability[] */
    public array $liabilities;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\OtherExpense[] */
    public array $otherExpenses;

    public static function fromModel(Application $application): self
    {
        return new self([
            'applicantAssets' => self::getApplicantAssets($application),
            'basicExpenses' => self::basicExpenses($application),
            'income' => self::getIncomes($application),
            'liabilities' => self::getLiabilities($application),
            'otherExpenses' => self::otherExpenses($application),
        ]);
    }

    /**
     * @return array{type: string, amount: string, frequency: \App\Lenders\Integrations\Pepper\Enum\Frequency}
     */
    private static function basicExpenses(Application $application): array
    {
        $expense = $application->expenses->first->isLivingExpenses();

        return collect($expense?->only([
            'lender_pepper_living_basic',
            'lender_pepper_living_clothing',
            'lender_pepper_living_home_insurance',
            'lender_pepper_living_travel',
            'lender_pepper_living_utilities',
            'lender_pepper_living_vehicle_insurance',
            'living_child_care_fees',
            'living_education',
            'living_lifestyle',
            'living_tv_and_communications',
            'living_utilities_and_rates',
        ]))
            ->groupBy(fn ($_, $field) => BasicExpenseType::fromFieldNamed($field)->value)
            ->map(fn (Collection $amounts, int|string $type) => [
                'type' => $type,
                'amount' => $amounts->filter()->bcsum(),
                'frequency' => Frequency::monthly(),
            ])
            ->values()
            ->toArray();
    }

    /**
     * @return array{type: string, amount: string, frequency: \App\Lenders\Integrations\Pepper\Enum\Frequency, description: string|null}
     */
    private static function otherExpenses(Application $application): array
    {
        $expense = $application->expenses->first->isLivingExpenses();

        return collect($expense?->only([
            'lender_pepper_living_additional_vehicle',
            'lender_pepper_living_household',
            'lender_pepper_living_investment',
            'lender_pepper_living_life_insurance',
            'lender_pepper_living_medical',
            'lender_pepper_living_owner_occupied',
            'living_other_living_expenses',
            'living_family_maintenance',
        ]))
            ->groupBy(fn ($_, $field) => OtherExpenseType::fromFieldNamed($field)->value)
            ->merge(self::housingExpenses($application))
            ->merge(self::educationLoanExpenses($application))
            ->merge(self::privateSchoolFees($application))
            ->map(fn (Collection $amounts, int|string $type) => [
                'type' => $type,
                'amount' => $amounts->filter()->bcsum(),
                'frequency' => Frequency::monthly(),
                'description' => OtherExpenseType::from($type)->equals(OtherExpenseType::other())
                    ? ($expense->lender_pepper_living_description ?: $expense->kind->name)
                    : null,
            ])
            ->values()
            ->toArray();
    }

    private static function privateSchoolFees(Application $application): array
    {
        return [
            OtherExpenseType::privateSchoolFees()->value => collect($application->expenses)
                ->filter->isLivingExpenses()
                ->pluck('lender.pepper.privateSchoolFees', 'payment_frequency')
                ->map(fn ($amount, $frequency) => NormalisePaymentFrequency::make(
                    NodifiFrequency::from($frequency),
                    $amount
                )->toMonthly())
                ->values(),
        ];
    }

    private static function housingExpenses(Application $application): array
    {
        return [
            OtherExpenseType::housing()->value => collect($application->expenses)
                ->filter(fn (Expense $expense) => in_array($expense->kind_id, [
                    ExpenseKind::boarder(),
                    ExpenseKind::employerProvided(),
                    ExpenseKind::livingWithParents(),
                    ExpenseKind::ownOutright(),
                    ExpenseKind::renterAgent(),
                    ExpenseKind::renterPrivate(),
                ]))
                ->pluck('payment_amount', 'payment_frequency')
                ->map(fn ($amount, $frequency) => NormalisePaymentFrequency::make(
                    NodifiFrequency::from($frequency),
                    $amount
                )->toMonthly()
                )
                ->values(),
        ];
    }

    private static function educationLoanExpenses(Application $application): array
    {
        return [
            OtherExpenseType::educationLoan()->value => collect($application->expenses)
                ->filter(fn (Expense $expense) => $expense->kind_id === (string) ExpenseKind::HECSHelp())
                ->pluck('payment_amount', 'payment_frequency')
                ->map(fn ($amount, $frequency) => NormalisePaymentFrequency::make(
                    NodifiFrequency::from($frequency),
                    $amount
                )->toMonthly())
                ->values(),
        ];
    }

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Income[]
     */
    private static function getIncomes(Application $application): array
    {
        return $application
            ->incomes
            ->reject->isPrevious()
            ->when(
                $application->calculation->application_type->equals(ApplicationType::consumerIndividualNonBorrowingSpouse()),
                fn (Collection $incomes) => $incomes->filter(function (Income $income) {
                    return $income->people->first()->isPrimaryApplicant();
                })
            )
            ->map(fn (Income $income) => PepperIncome::fromModel($income))
            ->values()
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\ApplicantAsset[]
     */
    private static function getApplicantAssets(Application $application): array
    {
        return $application
            ->assets
            ->map(fn (Asset $asset) => ApplicantAsset::fromAsset($asset))
            ->values()
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Liability[]
     */
    private static function getLiabilities(Application $application): array
    {
        return $application
            ->liabilities
            ->map(fn (Liability $liability) => PepperLiability::fromLiability($liability))
            ->values()
            ->toArray();
    }
}
