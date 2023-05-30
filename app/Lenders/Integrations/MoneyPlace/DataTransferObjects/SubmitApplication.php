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

    public ?int $assetsVehicles;

    public ?string $assetType;

    public ?string $assetYear;

    public ?string $bankStatementsDocId;

    /** @var \App\Lenders\Integrations\MoneyPlace\Enum\CovidImpact[] */
    public array $covidImpact;

    public ?bool $covidWfh;

    /** @var \App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication\CreditCard[] */
    public array $creditCards;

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

    /** @var \App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication\Loan[] */
    public array $loans;

    /**
     * Partner Code may be instantiated as `null` and set later using `withPartnerCode`
     */
    public ?string $partnerCode;

    public ?string $previousBusinessName;

    public ?int $previousEmployedMonths;

    public ?int $previousEmployedYears;

    public ?Employment $previousEmploymentStatus;

    public string $previousIndustry;

    public ?string $previousOccupation;

    public ?string $primaryBusinessName;

    public ?string $primaryContactName;

    public ?Stringable $primaryContactNumber;

    public ?int $primaryEmployedMonths;

    public ?int $primaryEmployedYears;

    public Employment $primaryEmploymentStatus;

    public ?bool $primaryHours;

    public string $primaryIndustry;

    public ?string $primaryOccupation;

    public ?bool $primaryPermanent;

    public ?Money $rent;

    public ?Frequency $rentFrequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'assetPrice' => Money::make($parameters['assetPrice'] ?? null),
            'assetRegistrationState' => State::tryFrom($parameters['assetRegistrationState'] ?? null),
            'assetSellerPhone' => Str::of($parameters['assetSellerPhone'] ?? null)?->toMobileNumber(),
            'assetsHomeContents' => Money::make($parameters['assetsHomeContents'] ?? null),
            'assetsInvestments' => Money::make($parameters['assetsInvestments'] ?? null),
            'assetsProperty' => Money::make($parameters['assetsProperty'] ?? null),
            'assetsSavings' => Money::make($parameters['assetsSavings'] ?? null),
            'assetsSuperannuation' => Money::make($parameters['assetsSuperannuation'] ?? null),
            'expensesFixed' => Money::make($parameters['expensesFixed'] ?? null),
            'previousEmploymentStatus' => Employment::tryFrom($parameters['previousEmploymentStatus'] ?? null),
            'primaryContactNumber' => Str::of($parameters['primaryContactNumber'] ?? null)?->toMobileNumber(),
            'primaryEmploymentStatus' => Employment::tryFrom($parameters['primaryEmploymentStatus'] ?? null),
            'rent' => Money::make($parameters['rent'] ?? null),
            'rentFrequency' => Frequency::tryFrom($parameters['rentFrequency'] ?? null),
        ]));
    }

    public static function fromApplication(Application $application): self
    {
        $person = $application->primaryApplicant();
        $personCurrentIncome = $person->current_employment;
        $personPreviousIncome = $person->previous_employment;
        $assets = $person->assets;
        $purchase = $application->purchases->first();

        return new static([
            'primaryEmploymentStatus' => Employment::fromNodifi($personCurrentIncome->employment_job_status),
            'covidImpact' => [CovidImpact::noImpact()],
            'covidWfh' => true,
            'primaryPermanent' => true,
            'primaryHours' => true,
            'primaryIndustry' => 'banking & financial services',
            'primaryOccupation' => $personCurrentIncome->job_title,
            'primaryBusinessName' => $personCurrentIncome->entityName(),
            'primaryContactName' => $personCurrentIncome->employment_contact_person,
            'primaryContactNumber' => $personCurrentIncome->employment_contact_phone,
            'primaryEmployedYears' => $personCurrentIncome->years,
            'primaryEmployedMonths' => $personCurrentIncome->months,
            'previousIndustry' => 'banking & financial services',
            'previousOccupation' => $personPreviousIncome?->job_title,
            'previousBusinessName' => $personPreviousIncome?->entityName(),
            'previousEmployedYears' => $personPreviousIncome?->years,
            'previousEmployedMonths' => $personPreviousIncome?->months,
            'incomes' => self::mapIncomes($person),
            'assetsSavings' => $assets->filter->isSavings()->sum('asset_value'),
            'assetsProperty' => $assets->filter->isProperty()->sum('asset_value'),
            'assetsSuperannuation' => $assets->filter->isSuperannuation()->sum('asset_value'),
            'assetsVehicles' => $assets->filter->isVehicle()->sum('asset_value'),
            'assetsInvestments' => $assets->filter->isOtherInvestment()->sum('asset_value'),
            'assetsHomeContents' => $assets->filter->isHomeContents()->sum('asset_value'),
            'assetType' => 'Car',
            'assetYear' => (string) $purchase?->year_of_manufacture,
            'assetRegistrationNumber' => $purchase?->registration_number,
            'assetRegistrationState' => State::fromNodifi($purchase?->registration_state),
            'assetPrice' => $purchase?->purchase_price,
            'assetStoredAddress' => $person->current_occupancy->address->complete,
            'assetSellerCompany' => 'Seller Company',
            'assetSellerName' => $purchase?->vendor_name,
            'assetSellerPhone' => $purchase?->vendor_phone,
            'assetSellerEmail' => $purchase?->vendor_email,
            'dependants' => $person->number_of_dependants,
            'expensesFixed' => self::sumLivingExpenses($person->expenses->first->isLivingExpenses()),
            'rentFrequency' => Frequency::fromNodifi($person->expenses->first->isRental()?->payment_frequency),
            'rent' => $person->expenses->first->isRental()?->payment_amount,
            'loans' => self::mapLoans($person),
            'creditCards' => self::mapCreditCards($person),
            'bankStatementsDocId' => '111111111',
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
                    'expensesFixed' => $this->expensesFixed->toInteger(),
                    'rent' => $this->rent->toInteger(),
                ]
            ), 'snake');
    }
}
