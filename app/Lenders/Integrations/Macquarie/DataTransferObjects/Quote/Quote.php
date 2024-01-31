<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Quote;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\Basis;
use App\Lenders\Integrations\Macquarie\Enum\Condition;
use App\Lenders\Integrations\Macquarie\Enum\FinanceType;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\PaymentFrequency;
use App\Lenders\Integrations\Macquarie\Enum\ResidualType;
use App\Lenders\Integrations\Macquarie\Enum\SaleType;
use App\Lenders\Integrations\Macquarie\Enum\SolveFor;
use App\Lenders\Integrations\Macquarie\Enum\State;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Brick\Math\RoundingMode;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Quote extends DataTransferObject
{
    public Money $assetCost;

    public Money $assetCostGst;

    public AssetSubtype $assetSubtype;

    public Basis $basis;

    public Money $originationFee;

    public Money $cashDeposit;

    public YesNo $directDebit;

    public Money $applicationFee;

    public Money $effectiveRate;

    public FinanceType $financeType;

    public YesNo $finLodgeFee;

    public Condition $condition;

    public ?int $numOfAssets;

    public PaymentFrequency $paymentFrequency;

    public ResidualType $residualType;

    public SaleType $saleType;

    public SolveFor $solveFor;

    public State $state;

    public int $term;

    public Money $tradeIn;

    public YesNo $assetKnown;

    public YesNo $propertyOwnership;

    public ?LvrBand $lvrBand;

    public Money $payoutAmount;

    public Money $residualValue;

    public Money $customerRateDiscount;

    public int $bureauScore;

    /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Quote\Asset[] */
    public array $assets;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'assetCost' => Money::make($parameters['assetCost']),
            'assetCostGst' => Money::make($parameters['assetCostGst'], RoundingMode::DOWN),
            'originationFee' => Money::make($parameters['originationFee']),
            'cashDeposit' => Money::make($parameters['cashDeposit']),
            'effectiveRate' => Money::make($parameters['effectiveRate']),
            'applicationFee' => Money::make($parameters['applicationFee']),
            'tradeIn' => Money::make($parameters['tradeIn']),
            'financeType' => FinanceType::from($parameters['financeType']),
            'condition' => Condition::from($parameters['condition']),
            'paymentFrequency' => PaymentFrequency::from($parameters['paymentFrequency']),
            'residualType' => ResidualType::from($parameters['residualType']),
            'saleType' => SaleType::from($parameters['saleType']),
            'solveFor' => SolveFor::from($parameters['solveFor']),
            'state' => State::from($parameters['state']),
            'directDebit' => YesNo::from($parameters['directDebit']),
            'assetKnown' => YesNo::from($parameters['assetKnown']),
            'propertyOwnership' => YesNo::from($parameters['propertyOwnership']),
            'finLodgeFee' => YesNo::from($parameters['finLodgeFee']),
            'payoutAmount' => Money::make($parameters['payoutAmount']),
            'residualValue' => Money::make($parameters['residualValue']),
            'customerRateDiscount' => Money::make($parameters['customerRateDiscount']),
        ]));
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray(), except: [
            'assetCost',
            'assetCostGst',
            'originationFee',
            'cashDeposit',
            'effectiveRate',
            'applicationFee',
            'numOfAssets',
            'tradeIn',
            'residualValue',
            'payoutAmount',
            'customerRateDiscount',
            'bureauScore',
        ]), [

            'effectiveRate' => $this->effectiveRate->toDecimal(),
            'cashDeposit' => $this->cashDeposit->toDecimal(),
            'assetCost' => $this->assetCost->toDecimal(),
            'assetCostGst' => $this->assetCostGst->toDecimal(),
            'originationFee' => $this->originationFee->toDecimal(),
            'applicationFee' => $this->applicationFee->toDecimal(),
            'tradeIn' => $this->tradeIn->toDecimal(),
            'residualValue' => $this->residualValue->toDecimal(),
            'payoutAmount' => $this->payoutAmount->toDecimal(),
            'customerRateDiscount' => $this->customerRateDiscount->toDecimal(),

        ]), 'snake');
    }

    public static function hasPropertyOwnership(Application $application): bool
    {
        return $application->people()->has('parentParts')->get()
            ->filter(fn (Person $person) => $person?->assets->first->isProperty())->isNotEmpty();
    }
}
