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
use App\Lenders\Integrations\Pepper\Enum\LiabilityType;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;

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

    private static function basicExpenses(Application $application): array
    {
        $livingExpense = $application
            ->expenses
            ->first(fn (Expense $expense) => $expense->isLivingExpenses());

        return collect(BasicExpenseType::toLivingExpenseTypes())
            ->map(fn (array $livingExpenseTypes, string $type) => [
                'type' => BasicExpenseType::from($type),
                'amount' => $livingExpense && filled($livingExpenseTypes)
                    ? $livingExpense->sumLivingExpenseTypes($livingExpenseTypes)->toFloat()
                    : 0.0,
                'frequency' => Frequency::monthly()->value,
            ])
            ->values()
            ->toArray();
    }

    private static function otherExpenses(Application $application): array
    {
        $livingExpense = $application
            ->expenses
            ->first(fn (Expense $expense) => $expense->isLivingExpenses());

        return collect(OtherExpenseType::toLivingExpenseTypes())
            ->map(fn (array $livingExpenseTypes, string $type) => [
                'type' => OtherExpenseType::from($type),
                'amount' => $livingExpense && filled($livingExpenseTypes)
                    ? $livingExpense->sumLivingExpenseTypes($livingExpenseTypes)->toFloat()
                    : 0.0,
                'frequency' => Frequency::monthly(),
                'description' => $type === OtherExpenseType::other()->value ? 'Other general living expenses.' : null,
            ])
            ->push(self::housingExpenses($application))
            ->push(self::educationLoanExpenses($application))
            ->values()
            ->toArray();
    }

    /**
     * @return array{type: OtherExpenseType, amount: float, frequency: Frequency, description: null}
     */
    private static function housingExpenses(Application $application): array
    {
        $amount = self::sumExpenseKinds($application, [
            ExpenseKind::boarder(),
            ExpenseKind::employerProvided(),
            ExpenseKind::livingWithParents(),
            ExpenseKind::ownOutright(),
            ExpenseKind::renterAgent(),
            ExpenseKind::renterPrivate(),
        ]);

        return [
            'type' => OtherExpenseType::housing(),
            'amount' => $amount->toFloat(),
            'frequency' => Frequency::monthly(),
            'description' => null,
        ];
    }

    /**
     * @return array{type: OtherExpenseType, amount: float, frequency: Frequency, description: null}
     */
    private static function educationLoanExpenses(Application $application): array
    {
        $amount = self::sumExpenseKinds($application, [
            ExpenseKind::HECSHelp(),
        ]);

        return [
            'type' => OtherExpenseType::educationLoan(),
            'amount' => $amount->toFloat(),
            'frequency' => Frequency::monthly(),
            'description' => null,
        ];
    }

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Income[]
     */
    private static function getIncomes(Application $application): array
    {
        return $application
            ->peopleOnPartTree()
            ->filter->isApplicant()
            ->flatMap->incomes
            ->reject->isPrevious()
            ->unique->id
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
            ->peopleOnPartTree()
            ->filter->isApplicant()
            ->flatMap->assets
            ->unique->id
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
            ->peopleOnPartTree()
            ->filter->isApplicant()
            ->flatMap->liabilities
            ->reject(fn ($liability) => is_null(LiabilityType::fromNodifi($liability->liability_kind)))
            ->unique->id
            ->map(fn (Liability $liability) => PepperLiability::fromLiability($liability))
            ->values()
            ->toArray();
    }

    /**
     * @param  array<array-key, \App\Nodifi\Enum\Kinds\Expense>  $expenseKinds
     */
    private static function sumExpenseKinds(Application $application, array $expenseKinds): Money
    {
        return Money::make(
            collect($application->expenses)
                ->filter(fn (Expense $expense) => in_array($expense->kind_id, $expenseKinds))
                ->pluck('payment_amount', 'payment_frequency')
                ->map(fn ($amount, $frequency) => NormalisePaymentFrequency::make(
                    NodifiFrequency::from($frequency),
                    $amount
                )->toMonthly())
                ->values()
                ->sum()
        );
    }
}
