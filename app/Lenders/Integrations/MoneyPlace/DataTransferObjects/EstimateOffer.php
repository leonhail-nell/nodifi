<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\MoneyPlace\Enum\AddressStatus;
use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Channel;
use App\Lenders\Integrations\MoneyPlace\Enum\CreditCardPayment;
use App\Lenders\Integrations\MoneyPlace\Enum\Employment;
use App\Lenders\Integrations\MoneyPlace\Enum\MaritalStatus;
use App\Lenders\Integrations\MoneyPlace\Enum\PersonalLoanPayment;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Lenders\Integrations\MoneyPlace\Enum\State;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class EstimateOffer extends DataTransferObject
{
    public string $address;

    public int $addressMonths;

    public AddressStatus $addressStatus;

    public Money $amount;

    public ?AssetPurchaseType $assetPurchaseType;

    public ?int $assetYear;

    /**
     * Broker Code may be instantiated as `null` and set later using `withBrokerCode`
     */
    public ?string $brokerCode;

    public Money $brokerFee;

    public Channel $channel;

    public ?Money $creditCardBalance;

    public ?CreditCardPayment $creditCardPayments;

    public int $dependants;

    public CarbonInterface $dob;

    public ?string $email;

    public Employment $employment;

    public int $employmentMonths;

    public string $firstName;

    public bool $hasCreditCard;

    public bool $hasPersonalLoan;

    public string $lastName;

    public ?string $licenceCardNumber;

    public ?string $licenceNumber;

    public ?State $licenceState;

    public MaritalStatus $maritalStatus;

    public ?Stringable $mobile;

    public Money $netAnnualIncome;

    public bool $noDriversLicense;

    public bool $noDriversLicenceCardNumber;

    /**
     * Partner Code may be instantiated as `null` and set later using `withPartnerCode`
     */
    public ?string $partnerCode;

    public ?Money $personalLoanBalance;

    public ?PersonalLoanPayment $personalLoanPayments;

    public ?string $previousAddress;

    public ?int $previousAddressMonths;

    public Product $product;

    public Purpose $purpose;

    public Money $savings;

    public ?Money $spouseAnnualIncome;

    public int $term;

    public string $title;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'addressStatus' => AddressStatus::from($parameters['addressStatus']),
            'amount' => Money::make($parameters['amount'] ?? null),
            'assetPurchaseType' => AssetPurchaseType::tryFrom($parameters['assetPurchaseType']),
            'brokerFee' => Money::make($parameters['brokerFee'] ?? null),
            'channel' => Channel::from($parameters['channel']),
            'creditCardBalance' => Money::make($parameters['creditCardBalance'] ?? null),
            'dob' => Date::parse($parameters['dob']),
            'employment' => Employment::from($parameters['employment']),
            'licenceState' => State::tryFrom($parameters['licenceState'] ?? null),
            'maritalStatus' => MaritalStatus::from($parameters['maritalStatus']),
            'mobile' => Str::of($parameters['mobile'])->toMobileNumber(),
            'netAnnualIncome' => Money::make($parameters['netAnnualIncome'] ?? null),
            'personalLoanBalance' => Money::make($parameters['personalLoanBalance'] ?? null),
            'product' => Product::from($parameters['product']),
            'purpose' => Purpose::from($parameters['purpose']),
            'savings' => Money::make($parameters['savings'] ?? null),
            'spouseAnnualIncome' => Money::make($parameters['spouseAnnualIncome'] ?? null),
            'term' => $this->term($parameters['term']),
        ]));
    }

    public static function fromApplication(Application $application): self
    {
        return new static([
            'channel' => Channel::broker(),
            'product' => $application->loan->isSecured()
                ? Product::secured()
                : Product::unsecured(),
            'amount' => $application->loan->lender_submission_fields->totalAmountFinanced->toInteger(),
            'term' => $application->loan->lender_submission_fields->termYears(),
            'purpose' => $application->loan->isSecured()
                ? Purpose::fromPurchaseKind($application->purchases->first()->get_kind, $application->purchases->first()->isNew())
                : ($application->loan->isOtherPersonalLoanReason()
                    ? $application->loan->lender->moneyPlace->purpose
                    : Purpose::fromNodifi($application->loan->personal_loan_reason)),
            'title' => $application->primaryApplicant()->title,
            'firstName' => $application->primaryApplicant()->first_name,
            'lastName' => $application->primaryApplicant()->last_name,
            'dob' => $application->primaryApplicant()->date_of_birth,
            'mobile' => $application->primaryApplicant()->mobile_phone,
            'email' => $application->primaryApplicant()->email,
            'maritalStatus' => MaritalStatus::fromNodifi($application->primaryApplicant()->marital_status),
            'dependants' => $application->primaryApplicant()->number_of_dependants,
            'employment' => $application->primaryApplicant()->isUnemployed()
                ? Employment::unemployed()
                : Employment::fromNodifi($application->primaryApplicant()->current_income->employment_job_status),
            'employmentMonths' => $application->primaryApplicant()->current_income->months_active,
            'netAnnualIncome' => NormalisePaymentFrequency::make(
                Frequency::monthly(),
                $application->primaryApplicant()->current_income->net_monthly_amount
            )->toAnnual(),
            'spouseAnnualIncome' => ($spouse = $application->people->first->isSpouse())
                ? $spouse->incomes->filter->isCurrent()->bcsum(
                    fn (Income $income) => NormalisePaymentFrequency::make(
                        Frequency::monthly(),
                        $income->net_monthly_amount
                    )->toAnnual()
                )
                : null,
            'savings' => $application->primaryApplicant()->assets->filter->isSavings()->sum('asset_value'),
            'hasCreditCard' => $application->primaryApplicant()->hasCreditCard(),
            'creditCardBalance' => $application->primaryApplicant()->hasCreditCard()
                ? $application->primaryApplicant()->liabilities->filter->isCardsCredit()->sum('amount_owing')
                : null,
            'creditCardPayments' => $application->primaryApplicant()->liabilities->first->isCreditCard()?->lender->moneyPlace->creditCardPayments,
            'hasPersonalLoan' => $application->primaryApplicant()->hasPersonalLoan(),
            'personalLoanBalance' => $application->primaryApplicant()->hasPersonalLoan()
                ? $application->primaryApplicant()->liabilities->filter->isUnsecuredPersonalLoan()->sum('amount_owing')
                : null,
            'personalLoanPayments' => $application->primaryApplicant()->liabilities->first->isUnsecuredPersonalLoan()?->lender->moneyPlace->personalLoanPayments,
            'address' => $application->primaryApplicant()->current_occupancy->address->complete,
            'addressMonths' => $application->primaryApplicant()->current_occupancy->monthsActive,
            'addressStatus' => AddressStatus::fromNodifi($application->primaryApplicant()->current_occupancy->residential_situation),
            'previousAddress' => $application->primaryApplicant()->previous_occupancy->address?->complete,
            'previousAddressMonths' => $application->primaryApplicant()->previous_occupancy?->monthsActive,
            'noDriversLicense' => $noDriversLicense = ! $application->primaryApplicant()->hasDriversLicence(),
            'licenceNumber' => ! $noDriversLicense
                ? $application->primaryApplicant()->drivers_licence_number
                : null,
            'licenceState' => ! $noDriversLicense
                ? State::fromNodifi($application->primaryApplicant()->drivers_licence_state)
                : null,
            'licenceCardNumber' => $application->primaryApplicant()->drivers_licence_card_number,
            'noDriversLicenceCardNumber' => ! Str::of($application->primaryApplicant()->drivers_licence_card_number)->isNotEmpty(),
            'brokerFee' => $application->loan->lender_submission_fields->brokerFee->toInteger(),
            'assetPurchaseType' => $application->loan->isSecured()
                ? AssetPurchaseType::fromNodifi($application->loan->sale_type)
                : null,
            'assetYear' => $application->loan->isSecured()
                ? min(2021, max(2000, $application->purchases->first()->year_of_manufacture))
                : null,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(
            array_merge(
                array_of_strings(parent::toArray(), except: [
                    'amount',
                    'assetYear',
                    'addressMonths',
                    'brokerFee',
                    'creditCardBalance',
                    'dob',
                    'dependants',
                    'employmentMonths',
                    'hasCreditCard',
                    'hasPersonalLoan',
                    'netAnnualIncome',
                    'noDriversLicense',
                    'noDriversLicenceCardNumber',
                    'personalLoanBalance',
                    'previousAddressMonths',
                    'savings',
                    'spouseAnnualIncome',
                    'term',
                ]),
                [
                    'amount' => $this->amount->toInteger(),
                    'brokerFee' => $this->brokerFee->toInteger(),
                    'creditCardBalance' => $this->creditCardBalance->toInteger(),
                    'dob' => $this->dob->format('Y-m-d'),
                    'netAnnualIncome' => $this->netAnnualIncome->toInteger(),
                    'personalLoanBalance' => $this->personalLoanBalance->toInteger(),
                    'savings' => $this->savings->toInteger(),
                    'spouseAnnualIncome' => $this->spouseAnnualIncome->toInteger(),
                ]
            ), 'snake');
    }

    public function withPartnerCode(string $partnerCode): static
    {
        $this->partnerCode = $partnerCode;

        return $this;
    }

    public function withBrokerCode(string $brokerCode): static
    {
        $this->brokerCode = $brokerCode;

        return $this;
    }

    private function term(int $years): int
    {
        return DataHelpers::getTheNearestNumber([3, 5, 7], $years);
    }
}
