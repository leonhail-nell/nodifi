<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication\CreditCard;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication\Income;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication\Loan;
use App\Lenders\Integrations\MoneyPlace\Enum\CovidImpact;
use App\Lenders\Integrations\MoneyPlace\Enum\Employment;
use App\Lenders\Integrations\MoneyPlace\Enum\Frequency;
use App\Lenders\Integrations\MoneyPlace\Enum\Industry;
use App\Lenders\Integrations\MoneyPlace\Enum\State;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Income as NodifiIncome;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class SubmitApplication extends DataTransferObject
{
    public ?Money $assetPrice;

    public ?string $assetRegistrationNumber;

    public ?State $assetRegistrationState;

    public ?string $assetSellerCompany;

    public ?string $assetSellerEmail;

    public ?string $assetSellerName;

    public ?Stringable $assetSellerPhone;

    public ?Money $assetsHomeContents;

    public ?Money $assetsInvestments;

    public ?Money $assetsProperty;

    public ?Money $assetsSavings;

    public ?Money $assetsSuperannuation;

    public ?string $assetStoredAddress;

    public ?Money $assetsVehicles;

    public ?string $assetType;

    public ?string $assetYear;

    public ?string $bankStatementsDocId;

    /** @var \App\Lenders\Integrations\MoneyPlace\Enum\CovidImpact[] */
    public array $covidImpact;

    public ?bool $covidWfh;

    /** @var \App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication\CreditCard[]|null */
    public ?array $creditCards;

    public int $dependants;

    public bool $editApplication;

    public ?Money $expensesFixed;

    public ?Money $expensesGeneral;

    public ?bool $handover;

    /**
     * Id may be instantiated as `null` and set later using `withId`
     */
    public ?string $id;

    /** @var \App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication\Income[] */
    public array $incomes;

    /** @var \App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication\Loan[]|null */
    public ?array $loans;

    /**
     * Partner Code may be instantiated as `null` and set later using `withPartnerCode`
     */
    public ?string $partnerCode;

    public ?string $previousBusinessName;

    public ?int $previousEmployedMonths;

    public ?int $previousEmployedYears;

    public ?Employment $previousEmploymentStatus;

    public ?Industry $previousIndustry;

    public ?string $previousOccupation;

    public ?string $primaryBusinessName;

    public ?string $primaryContactName;

    public ?Stringable $primaryContactNumber;

    public ?int $primaryEmployedMonths;

    public ?int $primaryEmployedYears;

    public Employment $primaryEmploymentStatus;

    public ?bool $primaryHours;

    public Industry $primaryIndustry;

    public ?string $primaryOccupation;

    public ?bool $primaryPermanent;

    public ?Money $rent;

    public ?Frequency $rentFrequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'assetPrice' => Money::make($parameters['assetPrice'] ?? null),
            'assetRegistrationState' => State::tryFrom($parameters['assetRegistrationState'] ?? null),
            'assetSellerPhone' => Str::of($parameters['assetSellerPhone'] ?? null)?->toPhoneNumber(),
            'assetsHomeContents' => Money::make($parameters['assetsHomeContents'] ?? null),
            'assetsInvestments' => Money::make($parameters['assetsInvestments'] ?? null),
            'assetsProperty' => Money::make($parameters['assetsProperty'] ?? null),
            'assetsSavings' => Money::make($parameters['assetsSavings'] ?? null),
            'assetsSuperannuation' => Money::make($parameters['assetsSuperannuation'] ?? null),
            'assetsVehicles' => Money::make($parameters['assetsVehicles'] ?? null),
            'expensesFixed' => Money::make($parameters['expensesFixed'] ?? null),
            'previousEmploymentStatus' => Employment::tryFrom($parameters['previousEmploymentStatus'] ?? null),
            'primaryContactNumber' => Str::of($parameters['primaryContactNumber'] ?? null)?->toPhoneNumber(),
            'primaryEmploymentStatus' => Employment::tryFrom($parameters['primaryEmploymentStatus'] ?? null),
            'rent' => Money::make($parameters['rent'] ?? null),
            'rentFrequency' => Frequency::tryFrom($parameters['rentFrequency'] ?? null),
        ]));
    }

    public static function fromApplication(Application $application): self
    {
        return new static([
            'primaryEmploymentStatus' => $application->primaryApplicant()->isUnemployed()
                ? Employment::unemployed()
                : Employment::fromNodifi($application->primaryApplicant()->current_income->employment_job_status),
            'covidImpact' => [CovidImpact::noImpact()],
            'covidWfh' => $application->primaryApplicant()->current_income->lender->moneyPlace->covidWfh,
            'primaryPermanent' => $application->primaryApplicant()->current_income->lender->moneyPlace->primaryPermanent,
            'primaryHours' => $application->primaryApplicant()->current_income->lender->moneyPlace->primaryHours,
            'primaryIndustry' => $application->primaryApplicant()->current_income->lender->moneyPlace->primaryIndustry,
            'primaryOccupation' => $application->primaryApplicant()->current_income->occupation,
            'primaryBusinessName' => $application->primaryApplicant()->current_income->entityName(),
            'primaryContactName' => $application->primaryApplicant()->current_income->employment_contact_person,
            'primaryContactNumber' => $application->primaryApplicant()->current_income->employment_contact_phone,
            'primaryEmployedYears' => $application->primaryApplicant()->current_income->years,
            'primaryEmployedMonths' => $application->primaryApplicant()->current_income->months,
            'previousIndustry' => $application->primaryApplicant()->previous_employment?->lender->moneyPlace->previousIndustry,
            'previousOccupation' => $application->primaryApplicant()->previous_employment?->occupation,
            'previousEmploymentStatus' => Employment::fromNodifi($application->primaryApplicant()->previous_employment?->employment_job_status),
            'previousBusinessName' => $application->primaryApplicant()->previous_employment?->entityName(),
            'previousEmployedYears' => $application->primaryApplicant()->previous_employment?->years,
            'previousEmployedMonths' => $application->primaryApplicant()->previous_employment?->months,
            'incomes' => self::mapIncomes($application->primaryApplicant()),
            'assetsSavings' => $application->primaryApplicant()->assets->filter->isSavings()->sum('asset_value'),
            'assetsProperty' => $application->primaryApplicant()->assets->filter->isProperty()->sum('asset_value'),
            'assetsSuperannuation' => $application->primaryApplicant()->assets->filter->isSuperannuation()->sum('asset_value'),
            'assetsVehicles' => $application->primaryApplicant()->assets->filter->isVehicle()->sum('asset_value'),
            'assetsInvestments' => $application->primaryApplicant()->assets->filter->isOtherInvestment()->sum('asset_value'),
            'assetsHomeContents' => $application->primaryApplicant()->assets->filter->isHomeContents()->sum('asset_value'),
            'assetType' => $application->loan->isSecured() ? 'Car' : null,
            'assetYear' => (string) $application->purchases->first()?->year_of_manufacture,
            'assetRegistrationNumber' => $application->purchases->first()?->registration_number,
            'assetRegistrationState' => State::fromNodifi($application->purchases->first()?->registration_state),
            'assetPrice' => $application->purchases->first()?->purchase_price,
            'assetStoredAddress' => $application->primaryApplicant()->current_occupancy->address->complete,
            'assetSellerCompany' => $application->purchases->first()?->lender->moneyPlace->assetSellerCompany,
            'assetSellerName' => $application->purchases->first()?->isVendorKnown()
                ? $application->purchases->first()?->vendor_name
                : null,
            'assetSellerPhone' => $application->purchases->first()?->vendor_phone,
            'assetSellerEmail' => $application->purchases->first()?->isVendorKnown()
                ? $application->purchases->first()?->vendor_email
                : null,
            'dependants' => $application->primaryApplicant()->number_of_dependants,
            'expensesFixed' => self::sumLivingExpenses($application->primaryApplicant()->expenses->first->isLivingExpenses()),
            'rentFrequency' => Frequency::fromNodifi($application->primaryApplicant()->expenses->first->isRental()?->payment_frequency),
            'rent' => $application->primaryApplicant()->expenses->first->isRental()?->payment_amount,
            'loans' => self::mapLoans($application->primaryApplicant()),
            'creditCards' => self::mapCreditCards($application->primaryApplicant()),
            'bankStatementsDocId' => $application->lender->moneyPlace->bankStatementsDocId,
            'handover' => false,
            'editApplication' => false,
        ]);
    }

    private static function mapIncomes(Person $person): array
    {
        return $person->incomes
            ->filter->isCurrent()
            ->map(fn (NodifiIncome $income) => Income::fromIncome($income))
            ->values()
            ->toArray();
    }

    private static function sumLivingExpenses(Expense $expense): Money
    {
        return Money::make(
            collect($expense->toArray())
                ->filter(
                    fn ($value, $field) => Str::startsWith($field, 'living_') !== false && is_numeric($value)
                )->sum()
        );
    }

    private static function mapLoans(Person $person): array
    {
        return $person->liabilities
            ->reject->isCreditCard()
            ->map(fn (Liability $liability) => Loan::fromLiability($liability))
            ->values()
            ->toArray();
    }

    private static function mapCreditCards(Person $person): array
    {
        return $person->liabilities
            ->filter->isCreditCard()
            ->map(fn (Liability $liability) => CreditCard::fromLiability($liability))
            ->values()
            ->toArray();
    }

    public function withPartnerCode(string $partnerCode): static
    {
        $this->partnerCode = $partnerCode;

        return $this;
    }

    public function withId(string $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(
            array_merge(
                array_of_strings(parent::toArray(), only: [
                    'assetRegistrationNumber', 'assetRegistrationState', 'assetSellerCompany',
                    'assetSellerEmail', 'assetSellerName', 'assetSellerPhone', 'assetStoredAddress',
                    'assetType', 'assetYear', 'bankStatementsDocId', 'id', 'partnerCode',
                    'previousBusinessName', 'previousEmploymentStatus', 'previousIndustry',
                    'previousOccupation', 'primaryBusinesName', 'primaryContactName',
                    'primaryContactNumber', 'primaryEmploymentStatus', 'primaryIndustry',
                    'primaryOccupation', 'rentFrequency',
                ]),
                [
                    'assetPrice' => $this->assetPrice->toInteger(),
                    'assetsHomeContents' => $this->assetsHomeContents->toInteger(),
                    'assetsInvestments' => $this->assetsInvestments->toInteger(),
                    'assetsProperty' => $this->assetsProperty->toInteger(),
                    'assetsSavings' => $this->assetsSavings->toInteger(),
                    'assetsSuperannuation' => $this->assetsSuperannuation->toInteger(),
                    'assetsVehicles' => $this->assetsVehicles->toInteger(),
                    'expensesFixed' => $this->expensesFixed->toInteger(),
                    'rent' => $this->rent->toInteger(),
                ]
            ), 'snake');
    }
}
