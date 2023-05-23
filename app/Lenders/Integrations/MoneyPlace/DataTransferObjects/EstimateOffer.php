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
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Spatie\DataTransferObject\DataTransferObject;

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

    public string $licenceNumber;

    public State $licenceState;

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
            'assetPurchaseType' => AssetPurchaseType::from($parameters['assetPurchaseType']),
            'brokerFee' => Money::make($parameters['brokerFee'] ?? null),
            'channel' => Channel::from($parameters['channel']),
            'creditCardBalance' => Money::make($parameters['creditCardBalance'] ?? null),
            'creditCardPayments' => CreditCardPayment::tryFrom($parameters['creditCardPayments'] ?? null),
            'dob' => Date::parse($parameters['dob']),
            'employment' => Employment::from($parameters['employment']),
            'licenceState' => State::from($parameters['licenceState']),
            'maritalStatus' => MaritalStatus::from($parameters['maritalStatus']),
            'mobile' => Str::of($parameters['mobile'])->toMobileNumber(),
            'netAnnualIncome' => Money::make($parameters['netAnnualIncome'] ?? null),
            'personalLoanBalance' => Money::make($parameters['personalLoanBalance'] ?? null),
            'personalLoanPayments' => PersonalLoanPayment::tryFrom($parameters['personalLoanPayments'] ?? null),
            'product' => Product::from($parameters['product']),
            'purpose' => Purpose::from($parameters['purpose']),
            'savings' => Money::make($parameters['savings'] ?? null),
            'spouseAnnualIncome' => Money::make($parameters['spouseAnnualIncome'] ?? null),
            'term' => $this->term($parameters['term']),
        ]));
    }

    public static function fromApplication(Application $application): self
    {
        $loan = $application->loan;
        $person = $application->primaryApplicant();
        $personIncome = $person->current_employment;
        $purchase = $application->purchases->first();

        return new static([
            'channel' => Channel::broker(),
            'product' => $loan->isSecured()
                ? Product::secured()
                : Product::unsecured(),
            'amount' => $loan->lender_submission_fields->totalAmountFinanced->toInteger(),
            'term' => $loan->lender_submission_fields->termYears(),

            'purpose' => $loan->isSecured()
                ? Purpose::fromPurchaseKind($purchase->kind->id, $purchase->isNew())
                : Purpose::fromNodifi($loan->personal_loan_reason),

            'title' => $person->title,
            'firstName' => $person->first_name,
            'lastName' => $person->last_name,
            'title' => $person->title,
            'dob' => $person->date_of_birth,
            'mobile' => $person->mobile_phone,
            'email' => $person->email,
            'maritalStatus' => MaritalStatus::fromNodifi($person->marital_status),
            'dependants' => $person->number_of_dependants,
            'employment' => Employment::fromNodifi($personIncome->employment_job_status),
            'employmentMonths' => $personIncome->months,
            'netAnnualIncome' => $personIncome->net_income,
            'spouseAnnualIncome' => ($spouseIncome = $application->people->first->isNonPrimaryApplicant())
                ? $spouseIncome->net_income
                : null,
            'savings' => $person->assets->filter->isSavings()->sum('asset_value'),

            'hasCreditCard' => $hasCreditCard = ($creditCard = $person->liabilities->filter->isCardsCredit())->isNotEmpty(),
            'creditCardBalance' => $hasCreditCard
                ? $creditCard->sum('amount_owing')
                : null,
            'creditCardPayments' => CreditCardPayment::completely(),

            'hasPersonalLoan' => $hasPersonalLoan = ($personalLoan = $person->liabilities->filter->isUnsecuredPersonalLoan())->isNotEmpty(),
            'personalLoanBalance' => $hasPersonalLoan
                ? $personalLoan->sum('amount_owing')
                : null,
            'personalLoanPayments' => PersonalLoanPayment::ahead(),
            'address' => $person->current_occupancy->address->complete,
            'addressMonths' => $person->current_occupancy->monthsActive,
            'addressStatus' => AddressStatus::fromNodifi($person->current_occupancy->residential_situation),
            'previousAddress' => $person->previous_occupancy->address?->complete,
            'previousAddressMonths' => $person->previous_occupancy?->monthsActive,

            'noDriversLicense' => $noDriversLicense = ! $person->hasDriversLicence(),
            'licenceNumber' => ! $noDriversLicense
                ? $person->drivers_licence_number
                : null,
            'licenceState' => ! $noDriversLicense
                ? State::fromNodifi($person->drivers_licence_state)
                : null,
            'licenceCardNumber' => $person->drivers_licence_card_number,
            'noDriversLicenceCardNumber' => ! Str::of($person->drivers_licence_card_number)->isNotEmpty(),

            'brokerFee' => $loan->lender_submission_fields->brokerFee->toInteger(),
            'assetPurchaseType' => $loan->isSecured()
                ? AssetPurchaseType::fromNodifi($loan->sale_type)
                : null,
            'assetYear' => $loan->isSecured()
                ? min(2021, max(2000, $purchase->year_of_manufacture))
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
