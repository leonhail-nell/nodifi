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
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\State as NodifiState;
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
        ]));
    }

    public static function fromApplication(Application $application): self
    {
        /** @var \App\Models\Application\Person */
        $primaryApplicant = $application->primaryApplicant();

        /** @var \App\Models\Application\Purchase */
        $purchase = $application->purchases->first();

        $applicantHasDriversLicence = self::hasDriversLicence($primaryApplicant);

        $currentIncome = $primaryApplicant->currentIncome() ?: Income::make();

        return new static([
            'channel' => Channel::broker(),
            'product' => $application->loan->isSecured()
                ? Product::secured()
                : Product::unsecured(),
            'amount' => $application->loan->lender_submission_fields->totalAmountFinanced->toInteger(),
            'term' => $application->loan->lender->moneyPlace->term,
            'purpose' => $application->loan->isSecured()
                ? Purpose::fromPurchaseKind($purchase->get_kind, $purchase->isNew())
                : ($application->loan->isOtherPersonalLoanReason()
                    ? $application->loan->lender->moneyPlace->purpose
                    : Purpose::fromNodifi($application->loan->personal_loan_reason)),
            'title' => $primaryApplicant->title,
            'firstName' => $primaryApplicant->first_name,
            'lastName' => $primaryApplicant->last_name,
            'dob' => $primaryApplicant->date_of_birth,
            'mobile' => $primaryApplicant->mobile_phone,
            'email' => $primaryApplicant->email,
            'maritalStatus' => MaritalStatus::fromNodifi($primaryApplicant->marital_status),
            'dependants' => $primaryApplicant->number_of_dependants,
            'employment' => $primaryApplicant->isUnemployed()
                ? Employment::unemployed()
                : Employment::fromNodifi($currentIncome->employment_job_status),
            'employmentMonths' => $currentIncome->months_active,
            'netAnnualIncome' => NormalisePaymentFrequency::make(
                Frequency::monthly(),
                $currentIncome->net_monthly_amount
            )->toAnnual(),
            'spouseAnnualIncome' => ($spouse = $application->people->first->isSpouse())
                ? $spouse->incomes->filter->isCurrent()->bcsum(
                    fn (Income $income) => NormalisePaymentFrequency::make(
                        Frequency::monthly(),
                        $income->net_monthly_amount
                    )->toAnnual()
                )
                : null,
            'savings' => $primaryApplicant->assets->filter->isSavings()->sum('asset_value'),
            'hasCreditCard' => $primaryApplicant->hasCreditCard(),
            'creditCardBalance' => $primaryApplicant->hasCreditCard()
                ? $primaryApplicant->liabilities->filter->isCreditCard()->sum('amount_owing')
                : null,
            'creditCardPayments' => $primaryApplicant->liabilities->first->isCreditCard()?->lender->moneyPlace->creditCardPayments,
            'hasPersonalLoan' => $primaryApplicant->hasPersonalLoan(),
            'personalLoanBalance' => $primaryApplicant->hasPersonalLoan()
                ? $primaryApplicant->liabilities->filter->isUnsecuredPersonalLoan()->sum('amount_owing')
                : null,
            'personalLoanPayments' => $primaryApplicant->liabilities->first->isUnsecuredPersonalLoan()?->lender->moneyPlace->personalLoanPayments,
            'address' => $primaryApplicant->current_occupancy->address->complete,
            'addressMonths' => $primaryApplicant->current_occupancy->months_active,
            'addressStatus' => AddressStatus::fromNodifi($primaryApplicant->current_occupancy->residential_situation),
            'previousAddress' => $primaryApplicant->previous_occupancy->address?->complete,
            'previousAddressMonths' => $primaryApplicant->previous_occupancy?->months_active,
            'noDriversLicense' => $applicantHasDriversLicence === false,
            'licenceNumber' => $applicantHasDriversLicence
                ? $primaryApplicant->drivers_licence_number
                : null,
            'licenceState' => $applicantHasDriversLicence
                ? State::fromNodifi($primaryApplicant->drivers_licence_state)
                : null,
            'noDriversLicenceCardNumber' => $applicantHasDriversLicence === false,
            'licenceCardNumber' => $applicantHasDriversLicence
                ? $primaryApplicant->drivers_licence_card_number
                : null,
            'brokerFee' => $application->loan->lender_submission_fields->brokerFee->toInteger(),
            'assetPurchaseType' => $application->loan->isSecured()
                ? AssetPurchaseType::fromNodifi($application->loan->sale_type)
                : null,
            'assetYear' => $application->loan->isSecured()
                ? min(2021, max(2000, $purchase->year_of_manufacture))
                : null,
        ]);
    }

    private static function hasDriversLicence(Person $person): bool
    {
        if (! $person->hasDriversLicence()) {
            return false;
        }

        // MoneyPlace only considers a licence from Australia for applicants
        // so if the state is outside Australia, they consider this false.
        if (NodifiState::from($person->drivers_licence_state)->equals(NodifiState::outsideAustralia())) {
            return false;
        }

        return true;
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
}
