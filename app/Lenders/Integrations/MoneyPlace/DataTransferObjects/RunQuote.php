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
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class RunQuote extends DataTransferObject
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
            'assetPurchaseType' => AssetPurchaseType::tryFrom($parameters['assetPurchaseType'] ?? null),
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
        return new static([
            'channel' => Channel::broker(),
            'product' => $application->loan->isSecured()
                ? Product::secured()
                : Product::unsecured(),
            'amount' => $application->loan->requested_required_loan_amount,
            'term' => $application->loan->requested_term_months,
            'purpose' => $application->loan->isSecured()
                ? Purpose::fromPurchaseKind($application->purchases->first()->get_kind, $application->purchases->first()->isNew())
                : Purpose::fromNodifi($application->loan->personal_loan_reason),
            'dob' => $application->primaryApplicant()->date_of_birth,
            'mobile' => $application->primaryApplicant()->mobile_phone,
            'email' => $application->primaryApplicant()->email,
            'maritalStatus' => MaritalStatus::fromNodifi($application->primaryApplicant()->marital_status),
            'dependants' => $application->primaryApplicant()->number_of_dependants,
            'employment' => $application->primaryApplicant()->isUnemployed()
                ? Employment::unemployed()
                : Employment::fromNodifi($application->primaryApplicant()->current_employment->employment_job_status),
            'employmentMonths' => $application->primaryApplicant()->isUnemployed()
                ? $application->primaryApplicant()->current_unemployed_income->months_active
                : $application->primaryApplicant()->current_employment->months_active,
            'netAnnualIncome' => $application->primaryApplicant()->isUnemployed()
                ? NormalisePaymentFrequency::make(
                    Frequency::monthly(),
                    $application->primaryApplicant()->current_unemployed_income->net_monthly_amount
                )->toAnnual()
                : NormalisePaymentFrequency::make(
                    Frequency::monthly(),
                    $application->primaryApplicant()->current_employment->net_monthly_amount
                )->toAnnual(),
            'savings' => $application->primaryApplicant()->assets->filter->isSavings()->sum('asset_value'),
            'creditCardBalance' => $application->primaryApplicant()->liabilities->filter->isCardsCredit()->sum('amount_owing'),
            'personalLoanBalance' => $application->primaryApplicant()->liabilities->filter->isUnsecuredPersonalLoan()->sum('amount_owing'),
            'addressStatus' => AddressStatus::fromNodifi($application->primaryApplicant()->current_occupancy->residential_situation),
            'brokerFee' => $application->loan->requested_broker_fee,
            'assetPurchaseType' => $application->loan->isSecured()
                ? AssetPurchaseType::fromNodifi($application->loan->sale_type)
                : null,
            'assetYear' => $application->loan->isSecured()
                ? min(2021, max(2000, (int) $application->purchases->first()->year_of_manufacture))
                : null,
            'equifaxScore' => $application->primaryApplicant()->comprehensive_credit_score,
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

    private function term(int $months): int
    {
        $years = (int) floor($months / 12);

        return DataHelpers::getTheNearestNumber([3, 5, 7], $years);
    }
}
