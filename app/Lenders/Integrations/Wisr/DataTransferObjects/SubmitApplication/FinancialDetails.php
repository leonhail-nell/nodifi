<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\CreditCard;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\LivingExpensesMonthly;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\NonTaxableIncome;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\OtherIncome;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\PersonalLoan;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\Rent;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\TaxableIncome;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\DataTransferObject\DataTransferObject;

final class FinancialDetails extends DataTransferObject
{
    public ?AssetDetails $assetDetails;

    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\CreditCard[] */
    public ?array $creditCards;

    public ?LivingExpensesMonthly $livingExpensesMonthly;

    public ?NonTaxableIncome $nonTaxableIncome;

    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\OtherIncome[] */
    public ?array $otherIncome;

    public ?Money $partnerTotalAnnualIncome;

    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\PersonalLoan[]|null */
    public ?array $personalLoans;

    public ?Rent $rent;

    public ?TaxableIncome $taxableIncome;

    public ?Money $totalLiabilities;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'partnerTotalAnnualIncome' => Money::make($parameters['partnerTotalAnnualIncome']),
            'totalLiabilities' => Money::make($parameters['totalLiabilities']),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        $rentExpense = $person->current_occupancy->address?->expenses?->first->isRental();

        return new self([
            'assetDetails' => AssetDetails::fromModel($person),
            'creditCards' => self::mapCreditCards($person),
            'livingExpensesMonthly' => LivingExpensesMonthly::fromModel(
                $person->expenses->first->isLivingExpenses(),
            ),
            'nonTaxableIncome' => NonTaxableIncome::fromModel($person),
            'otherIncome' => self::mapOtherIncome($person),
            'partnerTotalAnnualIncome' => $person->isMarried()
                ? $person->application?->people?->first?->isSpouse()?->total_monthly_income?->normaliseFrequency(
                    current: Frequency::monthly(),
                    new: Frequency::annual()
                )
                : 0,
            'personalLoans' => self::mapPersonalLoans($person),
            'rent' => $rentExpense ? Rent::fromModel($rentExpense) : null,
            'taxableIncome' => TaxableIncome::fromModel($person),
            'totalLiabilities' => 0,
        ]);
    }

    private static function mapCreditCards(Person $person): array
    {
        return $person->liabilities
            ->filter(fn (Liability $liability) => $liability->liability_kind->isCreditCard())
            ->map(fn (Liability $liability) => CreditCard::fromModel($liability))
            ->values()
            ->toArray();
    }

    private static function mapOtherIncome(Person $person): array
    {
        return $person->incomes
            ->filter->isSecondary()
            ->reject->isEmployed()
            ->map(fn (Income $income) => OtherIncome::fromModel($income))
            ->values()
            ->toArray();
    }

    private static function mapPersonalLoans(Person $person): array
    {
        return $person->liabilities
            ->reject(fn (Liability $liability) => $liability->isCreditCard() || $liability->isRealEstate())
            ->filter->isToBePaidOut()
            ->map(fn (Liability $liability) => PersonalLoan::fromModel($liability))
            ->values()
            ->toArray();
    }

    public function toArray(): array
    {
        return collect(array_merge(parent::toArray(), [
            'partnerTotalAnnualIncome' => $this->partnerTotalAnnualIncome->toInteger(),
            'totalLiabilities' => $this->totalLiabilities->toInteger(),
        ]))
            ->when(empty($this->partnerTotalAnnualIncome?->toInteger()), fn (Collection $fields) => $fields->except('partnerTotalAnnualIncome'))
            ->toArray();
    }
}
