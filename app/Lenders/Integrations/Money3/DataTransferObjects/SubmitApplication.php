<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Lenders\Integrations\Money3\Credentials\Money3;
use App\Lenders\Integrations\Money3\Enum\ExpenseType;
use App\Lenders\Integrations\Money3\Enum\LoanType;
use App\Models\Application\Application;
use App\Models\Application\Asset as AssetModel;
use App\Models\Application\Expense as ExpenseModel;
use App\Models\Application\Income as IncomeModel;
use App\Models\Application\Liability as LiabilityModel;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\Money\Money;
use App\User;

final class SubmitApplication extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Applicant[] */
    public array $applicants;

    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Asset[] */
    public array $assets;

    /**
     * Broker may be instantiated as `null` and set later using `withBroker`
     */
    public ?Broker $broker;

    public ?string $brokerLoanReferenceId;

    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Expense[] */
    public array $expenses;

    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Income[] */
    public array $incomes;

    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Insurance[]|null */
    public ?array $insurances;

    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Liability[] */
    public array $liabilities;

    public Money $loanAmount;

    public ?int $loanDuration;

    public LoanType $loanType;

    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Note[] */
    public array $notes;

    public string $purpose;

    /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\ResidentialAsset[] */
    public array $residentialAssets;

    public ?SecurityVehicle $security;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'loanAmount' => Money::make($parameters['loanAmount']),
            'loanType' => LoanType::from($parameters['loanType']),
        ]));
    }

    public static function fromModel(Application $application): self
    {
        $purchase = $application->purchases->first();

        return new self([
            'brokerLoanReferenceId' => $application->id.'-'.$application->getActiveLenderSubmissionFromLender(
                $application->loan->actualLender
            )?->id,
            'loanType' => self::mapLoanType($application),
            'loanAmount' => $purchase->required_loan_amount,
            'purpose' => self::makePurpose($purchase),
            'applicants' => self::mapApplicants($application),
            'residentialAssets' => self::mapResidentialAssets($application),
            'assets' => self::mapAssets($application),
            'liabilities' => self::mapLiabilities($application),
            'incomes' => self::mapIncomes($application),
            'expenses' => self::mapLivingExpenses($application),
            'security' => ! $purchase->isOtherEquipment()
                ? SecurityVehicle::fromModel($purchase)
                : null,
            'notes' => [
                Note::fromModel($application->loan),
            ],
        ]);
    }

    /**
     * @return \App\Lenders\Integrations\Money3\DataTransferObjects\Applicant[]
     */
    private static function mapApplicants(Application $application)
    {
        return $application->people
            ->filter->isApplicant()
            ->map(fn (Person $person) => Applicant::fromModel($person))
            ->values()
            ->toArray();
    }

    private static function makePurpose(Purchase $purchase): string
    {
        return 'To purchase '.collect($purchase)->only(['make', 'model', 'year_of_manufacture'])->implode(', ');
    }

    /**
     * @return \App\Lenders\Integrations\Money3\DataTransferObjects\ResidentialAsset[]
     */
    private static function mapResidentialAssets(Application $application)
    {
        return $application->assets
            ->reject->isOutsideAustalia()
            ->filter->isOwnerOccupied()
            ->map(fn (AssetModel $asset) => ResidentialAsset::fromModel($asset))
            ->values()
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Money3\DataTransferObjects\Asset[]
     */
    private static function mapAssets(Application $application)
    {
        return $application->assets
            ->reject->isOwnerOccupied()
            ->map(fn (AssetModel $asset) => Asset::fromModel($asset))
            ->values()
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Money3\DataTransferObjects\Liability[]
     */
    private static function mapLiabilities(Application $application)
    {
        return $application->liabilities
            ->map(fn (LiabilityModel $liability) => Liability::fromModel($liability))
            ->values()
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Money3\DataTransferObjects\Income[]
     */
    private static function mapIncomes(Application $application)
    {
        return $application->incomes
            ->filter->isApplicantOwner()
            ->reject->isNoIncome()
            ->map(fn (IncomeModel $income) => Income::fromModel($income))
            ->values()
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Money3\DataTransferObjects\Expense[]
     */
    private static function mapExpenses(Application $application)
    {
        return $application->expenses
            ->reject->isLivingExpenses()
            ->reject->isOwnOutright()
            ->map(fn (ExpenseModel $expense) => Expense::fromModel($expense))
            ->values()
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Money3\DataTransferObjects\Expense[]
     */
    private static function mapLivingExpenses(Application $application)
    {
        $livingExpense = $application
            ->expenses
            ->first(fn (ExpenseModel $expense) => $expense->isLivingExpenses());

        // Even if living expenses are not found we still want to map all the other expenses
        // such as accomodation expenses.
        if (blank($livingExpense)) {
            return self::mapExpenses($application);
        }

        return collect(ExpenseType::mapToNodifiLivingExpenseTypes())
            ->map(function (array $livingExpenseTypes, string $type) use ($livingExpense) {
                $amount = $livingExpense->sumLivingExpenseTypes($livingExpenseTypes);

                return $amount->isPositive()
                    ? Expense::fromLivingExpense($livingExpense)
                        ->setId($livingExpense->id, $type)
                        ->setAmount($livingExpense->sumLivingExpenseTypes($livingExpenseTypes)->toFloat())
                        ->setExpenseType($type)
                    : null;
            })
            ->merge(self::mapExpenses($application))
            ->filter()
            ->values()
            ->toArray();
    }

    private static function mapLoanType(Application $application): LoanType
    {
        if ($loanType = $application->loan->lender->money3->loanType) {
            return LoanType::from($loanType);
        }

        return $application->loan->isSecured()
            ? LoanType::fromNodifi($application->purchases->first()->kind->id)
            : LoanType::fromNodifi($application->loan->personal_loan_reason);
    }

    public function withBroker(User $broker, Money3 $credentials): static
    {
        $this->broker = Broker::fromUser($broker)->withCredentials($credentials);

        return $this;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'loanAmount' => $this->loanAmount->toFloat(),
            'loanType' => (string) $this->loanType,
        ]);
    }
}
