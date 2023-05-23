<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\MoneyPlace\Enum\AddressStatus;
use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Channel;
use App\Lenders\Integrations\MoneyPlace\Enum\Employment;
use App\Lenders\Integrations\MoneyPlace\Enum\MaritalStatus;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Spatie\DataTransferObject\DataTransferObject;

class SubmitQuote extends DataTransferObject
{
    public AddressStatus $addressStatus;

    public Money $amount;

    public ?AssetPurchaseType $assetPurchaseType;

    public ?int $assetYear;

    public Money $brokerFee;

    public Channel $channel;

    public Money $creditCardBalance;

    public int $dependants;

    public CarbonInterface $dob;

    public ?string $email;

    public Employment $employment;

    public int $employmentMonths;

    public int $equifaxScore;

    public MaritalStatus $maritalStatus;

    public ?Stringable $mobile;

    public Money $netAnnualIncome;

    /**
     * Partner Code may be instantiated as `null` and set later using `withPartnerCode`
     */
    public ?string $partnerCode;

    public Money $personalLoanBalance;

    public Product $product;

    public Purpose $purpose;

    public Money $savings;

    public int $term;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'addressStatus' => AddressStatus::from($parameters['addressStatus']),
            'amount' => Money::make($parameters['amount'] ?? null),
            'assetPurchaseType' => AssetPurchaseType::from($parameters['assetPurchaseType']),
            'brokerFee' => Money::make($parameters['brokerFee'] ?? null),
            'channel' => Channel::from($parameters['channel']),
            'creditCardBalance' => Money::make($parameters['creditCardBalance'] ?? null),
            'dob' => Date::parse($parameters['dob']),
            'employment' => Employment::from($parameters['employment']),
            'maritalStatus' => MaritalStatus::from($parameters['maritalStatus']),
            'mobile' => Str::of($parameters['mobile'])->toMobileNumber(),
            'netAnnualIncome' => Money::make($parameters['netAnnualIncome'] ?? null),
            'personalLoanBalance' => Money::make($parameters['personalLoanBalance'] ?? null),
            'product' => Product::from($parameters['product']),
            'purpose' => Purpose::from($parameters['purpose']),
            'savings' => Money::make($parameters['savings'] ?? null),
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
            'dob' => $person->date_of_birth,
            'mobile' => $person->mobile_phone,
            'email' => $person->email,
            'maritalStatus' => MaritalStatus::fromNodifi($person->marital_status),
            'dependants' => $person->number_of_dependants,
            'employment' => Employment::fromNodifi($personIncome->employment_job_status),
            'employmentMonths' => $personIncome->months,
            'netAnnualIncome' => $personIncome->net_income,
            'savings' => $person->assets->filter->isSavings()->sum('asset_value'),
            'creditCardBalance' => $person->liabilities->filter->isCardsCredit()->sum('amount_owing'),
            'personalLoanBalance' => $person->liabilities->filter->isUnsecuredPersonalLoan()->sum('amount_owing'),
            'addressStatus' => AddressStatus::fromNodifi($person->current_occupancy->residential_situation),
            'brokerFee' => $loan->lender_submission_fields->brokerFee->toInteger(),
            'assetPurchaseType' => $loan->isSecured()
                ? AssetPurchaseType::fromNodifi($loan->sale_type)
                : null,
            'assetYear' => $loan->isSecured()
                ? min(2021, max(2000, $purchase->year_of_manufacture))
                : null,
            'equifaxScore' => $person->comprehensive_credit_score,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(
            array_merge(
                array_of_strings(parent::toArray(), except: [
                    'amount',
                    'assetYear',
                    'brokerFee',
                    'creditCardBalance',
                    'dob',
                    'dependants',
                    'employmentMonths',
                    'equifaxScore',
                    'netAnnualIncome',
                    'personalLoanBalance',
                    'savings',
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
                ]
            ), 'snake');
    }

    public function withPartnerCode(string $partnerCode): static
    {
        $this->partnerCode = $partnerCode;

        return $this;
    }

    private function term(int $years): int
    {
        return DataHelpers::getTheNearestNumber([3, 5, 7], $years);
    }
}
