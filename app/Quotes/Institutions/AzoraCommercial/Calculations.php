<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AzoraCommercial;

use App\Enums\LoanTerm;
use App\Enums\Quote\AssetTypeHeavyVehicle;
use App\Quotes\Data\Input;
use App\Quotes\Enums\EmploymentType;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Institutions\AzoraCommercial\Enums\AgeRange;
use App\Quotes\Institutions\AzoraCommercial\Enums\AssetType;
use App\Quotes\Institutions\AzoraCommercial\Enums\ProductType;
use App\Quotes\Institutions\AzoraCommercial\Enums\ResidenceType;
use App\Quotes\Models\Rates\AzoraBaseRate;
use Illuminate\Support\Collection;

class Calculations implements Definitions
{
    protected Collection $brokerageLoadingTable;

    public function __construct(protected Input $input)
    {
        $this->brokerageLoadingTable = $this->getBrokerageLoadingTable();
    }

    public function getProductType(): ProductType
    {
        return $this->input->gstRegisteredTerm < 2
            ? ProductType::Accelerate
            : ProductType::Streamline;
    }

    public function getActualBrokerFee(): float
    {
        return $this->input->requestedBrokerFee > static::STANDARD_ACTUAL_BROKER_FEE
            ? static::ACTUAL_BROKER_FEE
            : $this->input->requestedBrokerFee;
    }

    public function getChattelMortgageLenderFee(): int
    {
        if ($this->getProductType() === ProductType::Streamline) {
            return (! $this->input->vendorType?->isDealer())
                ? static::NON_DEALER_FEE_STREAMLINE
                : static::DEALER_FEE_STREAMLINE;
        }

        return static::STANDARD_FEE;
    }

    public function getTotalActualFees(): int
    {
        return $this->getChattelMortgageLenderFee() + static::PPSR_FEE;
    }

    public function getMonthlyAccountFee(): int
    {
        return $this->getProductType() === ProductType::Streamline
            ? static::STREAMLINE_MONTHLY_FEE
            : static::ACCELERATE_MONTHLY_FEE;
    }

    public function getMaxTerm(): int
    {
        if ($this->getProductType() !== ProductType::Streamline) {
            return 0;
        }

        $naf = $this->getNaf();

        if ($naf <= self::STREAMLINE_TERM_NAF_THRESHOLD || $this->input->subAssetType === AssetTypeHeavyVehicle::TrailerTruck->value) {
            return LoanTerm::TERM_60_MONTHS->value;
        }

        if ($naf >= self::STREAMLINE_TERM_NAF_THRESHOLD || $this->input->subAssetType !== AssetTypeHeavyVehicle::TrailerTruck->value) {
            return $this->matchTermByAssetAge();
        }

        $age = $this->input->securityAge();

        return match (true) {
            $age <= 25 => LoanTerm::TERM_60_MONTHS->value,
            $age <= 26 => LoanTerm::TERM_48_MONTHS->value,
            $age <= 27 => LoanTerm::TERM_36_MONTHS->value,
            $age <= 28 => LoanTerm::TERM_24_MONTHS->value,
            $age <= 29 => LoanTerm::TERM_12_MONTHS->value,
            default => 0
        };
    }

    public function getActualTerm(): int
    {
        return min(
            max(static::MINIMUM_TERM, $this->input->termRequested),
            $this->getMaxTerm()
        );
    }

    public function getMaxAllowableResidual(): float
    {
        if (! $this->isBalloonAllowable()) {
            return 0.0;
        }

        return $this->input->amountRequired * ($this->getMaxBalloonPercentage() / 100);
    }

    public function getActualResidualAmount(): float
    {
        return min($this->input->balloonRequested, $this->getMaxAllowableResidual());
    }

    public function getNaf(): float
    {
        return $this->input->amountRequired + $this->getActualBrokerFee() + $this->getChattelMortgageLenderFee();
    }

    public function getRetailValue(): float
    {
        return $this->input->vehicleCondition?->isNew()
            ? $this->input->dealerRetail
            : $this->input->retailValue;
    }

    public function getLtvOffRetail(): float
    {
        if ($this->getRetailValue() < 1000) {
            return 0;
        }

        return $this->getNaf() / $this->getRetailValue();
    }

    public function getActualAgeAtEot(): float
    {
        return $this->input->securityAge() + ($this->getActualTerm() / 12);
    }

    public function isBalloonAllowable(): bool
    {
        return $this->input->vehicleCondition?->isNew() ?: false;
    }

    public function getMaxBalloonPercentage(): float
    {
        return in_array($this->getActualTerm(), [
            LoanTerm::TERM_48_MONTHS->value,
            LoanTerm::TERM_36_MONTHS->value,
        ]) ? 40 : 30;
    }

    public function getDepositPercentage(): float
    {
        if ($this->input->vehiclePurchasePrice === 0.0) {
            return static::DEPOSIT_PERCENTAGE;
        }

        return (($this->input->deposit + $this->input->tradeInAmount - $this->input->payoutAmount) / $this->input->vehiclePurchasePrice) * 100;
    }

    public function getAssetType(): AssetType
    {
        return match ($this->sumAssetSelection()) {
            1 => AssetType::MotorVehicles,
            2 => AssetType::AAssets,
            3 => AssetType::BAssets,
            default => AssetType::Unacceptable,
        };
    }

    public function getMinCreditScore(): int
    {
        if ($this->getProductType() !== ProductType::Streamline) {
            return self::MINIMUM_CREDIT_SCORE_STREAMLINE;
        }

        return $this->input->amountRequired > self::STREAMLINE_CREDIT_SCORE_NAF_THRESHOLD
            ? self::MINIMUM_CREDIT_SCORE_STANDARD
            : self::MINIMUM_CREDIT_SCORE_STREAMLINE;
    }

    public function getMaxLoanAmount(): int
    {
        if ($this->getProductType() === ProductType::Accelerate) {
            return $this->input->isPropertyOwner()
                ? static::ACCELERATE_PROPERTY_OWNER_LIMIT
                : static::ACCELERATE_NON_PROPERTY_OWNER_LIMIT;
        }

        return $this->hasReducedMaxLoanCriteria()
            ? static::REDUCED_MAX_LOAN_AMOUNT
            : static::STANDARD_MAX_LOAN_AMOUNT;
    }

    public function getRateLookupTable(): AssetType
    {
        return $this->isAccelerateMotorOrAAsset()
            ? AssetType::Accelerate
            : $this->getAssetType();
    }

    public function getRateRow(): ResidenceType
    {
        return ResidenceType::fromPropertyOwnership($this->input->isPropertyOwner());
    }

    public function getRateColumn(): AgeRange
    {
        $actualAgeAtEot = $this->getActualAgeAtEot();

        return match (true) {
            $this->getProductType() === ProductType::Accelerate || $actualAgeAtEot <= 10 => AgeRange::ZeroToTenYears,
            $actualAgeAtEot <= 15 => AgeRange::TenToFifteenYears,
            $actualAgeAtEot <= 20 => AgeRange::FifteenToTwentyYears,
            default => AgeRange::TwentyPlusYears,
        };
    }

    public function getBaseRate(): float
    {
        $rate = AzoraBaseRate::where([
            'asset_type' => $this->getRateLookupTable(),
            'residence_type' => $this->getRateRow(),
            'age_range' => $this->getRateColumn(),
        ])->value('rate') ?: 0.0;

        if ($rate > 0) {
            $rate + $this->getRateLoadings();
        }

        return $rate;
    }

    public function getRateLoadings(): float
    {
        return $this->privateSaleLoading() + $this->trailerDiscount();
    }

    public function getAsPercentageA(): array
    {
        $brokerageAmount = $this->input->brokerageAmount ?? 0;
        $nafBeforeFees = $this->input->amountRequired;

        $maxPercentage = $nafBeforeFees < static::NAF_THRESHOLD_FOR_BROKERAGE_PERCENT
            ? static::HIGH_BROKERAGE_PERCENT
            : static::LOW_BROKERAGE_PERCENT;
        $requestedPercentage = $nafBeforeFees > 0 ? $brokerageAmount / $nafBeforeFees : 0;
        $appliedPercentage = min($maxPercentage, $requestedPercentage);
        $calculatedBrokerage = $nafBeforeFees * $appliedPercentage;

        return [
            'max_brokerage_percentage_of_NAF' => $maxPercentage * 100,
            'requested' => $requestedPercentage * 100,
            'actual' => $appliedPercentage * 100,
            'brokerage' => $calculatedBrokerage,
            'rate_add_ons' => $this->getRateAddOns($appliedPercentage),
        ];
    }

    public function getAsPercentageB(): array
    {
        $percentage = $this->getAsPercentageA();
        $actualTerm = $this->getActualTerm();
        $naf = $this->getNaf();
        $residualAmount = $this->getActualResidualAmount();
        $paymentTerms = static::PAYMENT_TERMS;

        $lenderRate = $this->getBaseRate() + $percentage['rate_add_ons'];
        $nafIncBrokerage = $naf + $percentage['brokerage'];
        $payment = CommonHelper::pmt($lenderRate / 12, $actualTerm, $nafIncBrokerage, $residualAmount, $paymentTerms);
        $customerRate = CommonHelper::rate($actualTerm, $payment, $naf, $residualAmount, $paymentTerms) * 12;

        return [
            'lender_rate' => $lenderRate,
            'naf_inc_brokerage' => $nafIncBrokerage,
            'payment' => $payment,
            'customer_rate' => $customerRate,
        ];
    }

    public function getPaymentIncludingUnclaimableGst(): float
    {
        $percentageTable = $this->getAsPercentageB();

        return CommonHelper::pmt(
            $percentageTable['lender_rate'] / 12,
            $this->getActualTerm(),
            $percentageTable['naf_inc_brokerage'],
            $this->getUnclaimableGst($this->getAsPercentageA()['brokerage']),
            static::PAYMENT_TERMS
        );
    }

    public function getUnclaimableGst(float $amount): float
    {
        return (($this->getActualBrokerFee() / 1.1) + $amount) * static::GST_PERCENTAGE;
    }

    public function getBrokerageLoadingTable(): Collection
    {
        $baseRate = $this->getBaseRate();
        $nafBeforeFees = $this->input->amountRequired;
        $naf = $this->getNaf();
        $paymentTerms = static::PAYMENT_TERMS;
        $actualTerm = $this->getActualTerm();
        $residualAmount = $this->getActualResidualAmount();

        return collect(static::BROKERAGE_LOADING_TABLE)
            ->mapWithKeys(fn (float $rateOffset, string $earnRateStr) => [
                $earnRateStr => $this->calculateLoadingRow(
                    baseRate: $baseRate,
                    earnRate: (float) $earnRateStr,
                    rateOffset: $rateOffset,
                    nafBeforeFees: $nafBeforeFees,
                    naf: $naf,
                    paymentTerms: $paymentTerms,
                    actualTerm: $actualTerm,
                    residualAmount: $residualAmount,
                ),
            ]);
    }

    public function getWritingRate(): float
    {
        $naf = $this->getNaf();
        $earnRates = $this->brokerageLoadingTable
            ->pluck('max_rate_to_customer')
            ->reverse();

        $ratesToCheck = $naf < static::NAF_THRESHOLD_FOR_BROKERAGE_PERCENT ? $earnRates : $earnRates->slice(4);

        return $ratesToCheck->first(
            fn (float $rate) => $this->input->requestedWritingRate >= $rate
        ) ?: $this->getBaseRate();
    }

    public function getLenderRate(): float
    {
        return $this->getBrokerageLoadingTableData('lender_rate');
    }

    public function getRepayment(): float
    {
        return $this->getBrokerageLoadingTableData('max_earn_payment');
    }

    public function getActualBrokerageExGST(): float
    {
        return $this->getBrokerageLoadingTableData('max_earn_net_gst');
    }

    public function getRates(): array
    {
        $brokerageLoadingTable = $this->brokerageLoadingTable->reverse();
        $asPercentage = $this->getAsPercentageB();
        $naf = $this->getNaf();

        $maxEntry = $naf < 80_000
            ? $brokerageLoadingTable->first()
            : $brokerageLoadingTable->slice(4)->first();

        $maxLenderRate = $maxEntry['lender_rate'] ?? 0.0;
        $maxCustomerRate = $maxEntry['max_rate_to_customer'] ?? 0.0;

        return [
            'actual' => [
                'base_rate' => $this->input->hasRequestedWritingRate()
                    ? $this->getLenderRate()
                    : $asPercentage['lender_rate'],
                'customer_rate' => $this->input->hasRequestedWritingRate()
                    ? $this->getWritingRate()
                    : $asPercentage['customer_rate'],
            ],
            'base' => [
                'base_rate' => $this->getBaseRate(),
                'customer_rate' => $this->getBaseRate(),
            ],
            'max' => [
                'base_rate' => $maxLenderRate,
                'customer_rate' => $maxCustomerRate,
            ],
        ];
    }

    public function getMonthlyPayment(): array
    {
        $actualTerm = $this->getActualTerm();
        $paymentTerms = static::PAYMENT_TERMS;
        $residualAmount = $this->getActualResidualAmount();
        $naf = $this->getNaf();
        $rates = $this->getRates();
        $commissions = $this->getCommissionIncGst();
        $asPercentageB = $this->getAsPercentageB();

        return [
            'actual' => ($this->input->hasRequestedWritingRate()
                ? CommonHelper::pmt(
                    $rates['actual']['base_rate'] / 12,
                    $actualTerm,
                    $naf + $commissions['actual'],
                    $residualAmount,
                    $paymentTerms
                )
                : $asPercentageB['payment']) + $this->getMonthlyAccountFee(),
            'base' => CommonHelper::pmt(
                $rates['base']['base_rate'] / 12,
                $actualTerm,
                $this->input->amountRequired,
                $residualAmount,
                $paymentTerms
            ) + $this->getMonthlyAccountFee(),
            'max' => CommonHelper::pmt(
                $rates['max']['base_rate'] / 12,
                $actualTerm,
                $naf + $commissions['max'],
                $residualAmount,
                $paymentTerms
            ) + $this->getMonthlyAccountFee(),
        ];
    }

    public function getCommissionIncGst(): array
    {
        $brokerageLoadingTable = $this->brokerageLoadingTable->reverse();
        $asPercentage = $this->getAsPercentageA();

        $maxEntry = $this->getNaf() < 80_000
            ? $brokerageLoadingTable->first()
            : $brokerageLoadingTable->slice(4)->first();

        return [
            'actual' => $this->input->hasRequestedWritingRate() ? $this->getActualBrokerageExGST() : $asPercentage['brokerage'],
            'base' => 0.0,
            'max' => $maxEntry['max_earn_net_gst'] ?? 0.0,
        ];
    }

    private function privateSaleLoading(): float
    {
        return ! $this->input->vendorType?->isDealer()
            ? static::PRIVATE_SALE_LOADINGS
            : 0.0;
    }

    private function trailerDiscount(): float
    {
        if ($this->getProductType() === ProductType::Accelerate) {
            return 0.0;
        }

        if ($this->input->subAssetType === AssetTypeHeavyVehicle::TrailerTruck->value && $this->input->securityAge() > 20) {
            return $this->input->isPropertyOwner()
                ? self::TRAILER_DISCOUNT_PROPERTY_OWNER
                : self::TRAILER_DISCOUNT_NON_PROPERTY_OWNER;
        }

        return 0.0;
    }

    private function hasReducedMaxLoanCriteria(): bool
    {
        return $this->getAssetType() !== AssetType::AAssets ||
            $this->input->gstRegisteredTerm < 4 ||
            $this->input->employmentType === EmploymentType::SelfEmployedSoleTrader->value;
    }

    private function isAccelerateMotorOrAAsset(): bool
    {
        return $this->getProductType() === ProductType::Accelerate &&
            ($this->getAssetType() === AssetType::MotorVehicles || $this->getAssetType() === AssetType::AAssets);
    }

    private function sumAssetSelection(): int
    {
        $assetTypeSelection = static::ASSET_TYPE_LOOKUP[$this->input->assetType] ?? 0;
        $assetSubTypeSelection = static::SUB_ASSET_TYPE_LOOKUP[$this->input->subAssetType] ?? 0;

        return $assetTypeSelection + $assetSubTypeSelection;
    }

    private function matchTermByAssetAge(): int
    {
        $age = $this->input->securityAge();

        return match (true) {
            $age <= 20 => LoanTerm::TERM_60_MONTHS->value,
            $age <= 21 => LoanTerm::TERM_48_MONTHS->value,
            $age <= 22 => LoanTerm::TERM_36_MONTHS->value,
            $age <= 23 => LoanTerm::TERM_24_MONTHS->value,
            $age <= 24 => LoanTerm::TERM_12_MONTHS->value,
            default => 0
        };
    }

    private function getRateAddOns(float $actualRate): float
    {
        return match (true) {
            $actualRate > 9 => 3,
            $actualRate > 8 => 2.5,
            $actualRate > 7 => 2,
            $actualRate > 6 => 1.5,
            $actualRate > 5 => 1,
            $actualRate > 4 => 0.5,
            default => 0.0
        };
    }

    private function calculateLoadingRow(
        float $baseRate,
        float $earnRate,
        float $rateOffset,
        float $nafBeforeFees,
        float $naf,
        int $paymentTerms,
        int $actualTerm,
        float $residualAmount,
    ): array {
        $lenderRate = $baseRate + $rateOffset;
        $maxEarnNetGst = $nafBeforeFees * $earnRate / 100;
        $maxEarnNaf = $naf + $maxEarnNetGst;

        $payment = CommonHelper::pmt(
            $lenderRate / 12,
            $actualTerm,
            $maxEarnNaf,
            $residualAmount,
            $paymentTerms
        );

        $customerRate = floor((CommonHelper::rate(
            $actualTerm,
            $payment,
            $naf,
            $residualAmount,
            $paymentTerms
        ) * 12) * 100) / 100;

        return [
            'lender_rate' => $lenderRate,
            'max_earn_net_gst' => $maxEarnNetGst,
            'max_earn_naf' => $maxEarnNaf,
            'max_earn_payment' => $payment,
            'max_rate_to_customer' => $customerRate,
        ];
    }

    private function getBrokerageLoadingTableData(string $key): float
    {
        $brokerageLoadingTable = $this->brokerageLoadingTable
            ->firstWhere('max_rate_to_customer', $this->getWritingRate());

        return $brokerageLoadingTable[$key] ?? 0.0;
    }
}
