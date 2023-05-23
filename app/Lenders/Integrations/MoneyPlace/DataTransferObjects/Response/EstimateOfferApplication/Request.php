<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateOfferApplication;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\MoneyPlace\Enum\AddressStatus;
use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Channel;
use App\Lenders\Integrations\MoneyPlace\Enum\Employment;
use App\Lenders\Integrations\MoneyPlace\Enum\MaritalStatus;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class Request extends FlexibleDataTransferObject
{
    public ?AddressStatus $addressStatus;

    public Money $amount;

    public ?AssetPurchaseType $assetPurchaseType;

    public ?int $assetYear;

    public Money $brokerFee;

    public Channel $channel;

    public Money $creditCardBalance;

    public int $dependants;

    public CarbonInterface $dob;

    public string $email;

    public Employment $employment;

    public ?int $employmentMonths;

    public ?int $equifaxScore;

    public ?MaritalStatus $maritalStatus;

    public Stringable $mobile;

    public Money $netAnnualIncome;

    public ?string $partnerCode;

    public Money $personalLoanBalance;

    public Product $product;

    public Purpose $purpose;

    public Money $savings;

    public int $term;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'addressStatus' => AddressStatus::tryFrom($parameters['addressStatus'] ?? null),
            'amount' => Money::make($parameters['amount'] ?? null),
            'assetPurchaseType' => AssetPurchaseType::tryFrom($parameters['assetPurchaseType'] ?? null),
            'brokerFee' => Money::make($parameters['brokerFee'] ?? null),
            'channel' => Channel::tryFrom($parameters['channel'] ?? null),
            'creditCardBalance' => Money::make($parameters['creditCardBalance'] ?? null),
            'dob' => Date::parse($parameters['dob']),
            'employment' => Employment::tryFrom($parameters['employment'] ?? null),
            'maritalStatus' => MaritalStatus::tryFrom($parameters['maritalStatus'] ?? null),
            'mobile' => Str::of($parameters['mobile'])->toMobileNumber(),
            'netAnnualIncome' => Money::make($parameters['netAnnualIncome'] ?? null),
            'personalLoanBalance' => Money::make($parameters['personalLoanBalance'] ?? null),
            'product' => Product::tryFrom($parameters['product'] ?? null),
            'purpose' => Purpose::tryFrom($parameters['purpose'] ?? null),
            'savings' => Money::make($parameters['savings'] ?? null),
        ]));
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
                    'amount' => $this->amount->toFloat(),
                    'brokerFee' => $this->brokerFee->toFloat(),
                    'creditCardBalance' => $this->creditCardBalance->toFloat(),
                    'dob' => $this->dob->format('Y-m-d'),
                    'netAnnualIncome' => $this->netAnnualIncome->toFloat(),
                    'personalLoanBalance' => $this->personalLoanBalance->toFloat(),
                    'savings' => $this->savings->toFloat(),
                ]
            ), 'snake');
    }

}
