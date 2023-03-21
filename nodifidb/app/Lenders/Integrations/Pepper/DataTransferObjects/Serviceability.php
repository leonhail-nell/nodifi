<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\ApplicantAsset;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\Income as PepperIncome;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\Liability as PepperLiability;
use App\Lenders\Integrations\Pepper\Enum\BasicExpenseType;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\OtherExpenseType;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use Illuminate\Support\Collection;

final class Serviceability extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\ApplicantAsset[] */
    public array $applicantAssets;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\BasicExpense[] */
    public array $basicExpenses;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\Income[] */
    public array $income;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\Liability[] */
    public array $liabilities;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\OtherExpense[] */
    public array $otherExpenses;

    public static function fromModel(Application $application): self
    {
        return new static([
            'applicantAssets' => static::getApplicantAssets($application),
            'basicExpenses' => static::basicExpenses($application),
            'income' => static::getIncomes($application),
            'liabilities' => static::getLiabilities($application),
            'otherExpenses' => static::otherExpenses($application),
        ]);
    }

    /**
     * @return array{type: string, amount: string, frequency: \App\Lenders\Integrations\Pepper\Enum\Frequency}
     */
    private static function basicExpenses(Application $application): array
    {
        $expense = $application->expenses->first->isLivingExpenses();

        return collect($expense->only([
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
            ->map(fn (Collection $amounts, string $type) => [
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

        return collect($expense->only([
            'lender_pepper_living_additional_vehicle',
            'lender_pepper_living_household',
            'lender_pepper_living_investment',
            'lender_pepper_living_life_insurance',
            'lender_pepper_living_medical',
            'lender_pepper_living_owner_occupied',
            'living_family_maintenance',
            'living_other_living_expenses',
        ]))
            ->groupBy(fn ($_, $field) => OtherExpenseType::fromFieldNamed($field)->value)
            ->map(fn (Collection $amounts, string $type) => [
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

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\Income[]
     */
    private static function getIncomes(Application $application): array
    {
        return $application
            ->incomes
            ->reject->isPrevious()
            ->map(fn (Income $income) => PepperIncome::fromModel($income))
            ->values()
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\ApplicantAsset[]
     */
    private static function getApplicantAssets(Application $application): array
    {
        return $application
            ->assets
            ->map(fn (Asset $asset) => ApplicantAsset::fromModel($asset))
            ->values()
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Serviceability\Liability[]
     */
    private static function getLiabilities(Application $application): array
    {
        return $application
            ->liabilities
            ->map(fn (Liability $liability) => PepperLiability::fromModel($liability))
            ->values()
            ->toArray();
    }
}
