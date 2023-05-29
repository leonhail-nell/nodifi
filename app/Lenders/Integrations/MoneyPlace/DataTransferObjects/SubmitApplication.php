<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\MoneyPlace\Enum\Employment;
use App\Lenders\Integrations\MoneyPlace\Enum\Frequency;
use App\Lenders\Integrations\MoneyPlace\Enum\State;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Spatie\DataTransferObject\DataTransferObject;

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

    public ?string $primaryBusinesName;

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
        ]));
    }

    public static function fromApplication(Application $application): self
    {
        $loan = $application->loan;
        $person = $application->primaryApplicant();
        $personIncome = $person->current_employment;
        $purchase = $application->purchases->first();

        return new static([]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(
            array_merge(
                array_of_strings(parent::toArray(), except: [
                    'assetPrice',
                ]),
                [
                    'assetPrice' => $this->assetPrice->toInteger(),
                ]
            ), 'snake');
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
}
