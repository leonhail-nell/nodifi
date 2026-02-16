<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MoneyTechCommercial;

use App\Enums\Quote\AssetType as QuoteAssetType;
use App\Enums\Quote\AssetTypeHeavyVehicle;
use App\Enums\Quote\AssetTypeLeisure;
use App\Enums\Quote\AssetTypeOtherEquipment;
use App\Nodifi\Enum\Values\SaleType;
use App\Quotes\Data\Input;
use App\Quotes\Enums\PaymentRateType;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Institutions\MoneyTechCommercial\Data\BrokerageLoadingData;
use App\Quotes\Institutions\MoneyTechCommercial\Data\BrokeragePercentageSummaryData;
use App\Quotes\Institutions\MoneyTechCommercial\Data\PaymentDetailsData;
use App\Quotes\Institutions\MoneyTechCommercial\Data\PaymentRateData;
use App\Quotes\Institutions\MoneyTechCommercial\Data\RatePercentageSummaryData;
use App\Quotes\Institutions\MoneyTechCommercial\Enums\AssetType;
use App\Quotes\Institutions\MoneyTechCommercial\Exceptions\MoneyTechCommercialQuoteException;
use App\Quotes\Models\Rates\MoneyTechCommercialBaseRate;
use Illuminate\Support\Collection;

class Calculations implements Definitions
{
    protected Collection $brokerageLoadingTable;

    public function __construct(protected Input $input)
    {
        $this->brokerageLoadingTable = $this->brokerageLoadingTable();
    }

    public function totalFees(): float
    {
        if (in_array(
            $this->input->vendorType, [
                SaleType::privateSale(),
                SaleType::saleBuyback(),
            ])) {
            return self::PRIVATE_SALE_FEE + self::PPSR_FEE;
        }

        return self::LENDER_FEE + self::PPSR_FEE;
    }

    public function assetType(): ?AssetType
    {
        return match (true) {
            $this->isPrimary() => AssetType::Primary,
            $this->isSecondary() => AssetType::Secondary,
            $this->isTertiary() => AssetType::Tertiary,
            default => null,
        };
    }

    public function baseRate(): float
    {
        $rate = MoneyTechCommercialBaseRate::where([
            'asset_type' => $this->assetType(),
            'has_property' => $this->input->isPropertyOwner(),
        ])->value('rate');

        if (empty($rate)) {
            throw MoneyTechCommercialQuoteException::noBaseRateFound($this->assetType(), $this->input->isPropertyOwner());
        }

        return $rate + $this->rateLoadings();
    }

    public function rateLoadings(): float
    {
        return array_sum([
            $this->gstLoading(),
            $this->privateSaleLoading(),
            $this->assetUnderFifteenYearsLoading(),
            $this->assetOverFifteenYearsLoading(),
            $this->refinanceLoading(),
            $this->nafLoading(),
        ]);
    }

    public function writingRate(): float
    {
        $earnRates = $this->brokerageLoadingTable
            ->flatten()
            ->pluck('maxCustomerRate')
            ->reverse();

        return $earnRates->first(
            fn (float $rate) => $this->input->requestedWritingRate >= $rate
        ) ?: $this->baseRate();
    }

    public function lenderRate(): float
    {
        return BrokerageLoadingData::fromBrokerageLoadingTable(
            $this->brokerageLoadingTable(),
            $this->writingRate()
        )->lenderRate;
    }

    public function actualBrokerageExGST(): float
    {
        return BrokerageLoadingData::fromBrokerageLoadingTable(
            $this->brokerageLoadingTable(),
            $this->writingRate()
        )->maxEarnNetGst;
    }

    public function asPercentageA(): BrokeragePercentageSummaryData
    {
        $requestedPercentage = $this->input->amountRequired > 0
            ? $this->input->brokerageAmount / $this->input->amountRequired
            : 0;
        $actual = min(self::MAXIMUM_BROKERAGE_PERCENTAGE, $requestedPercentage);

        return new BrokeragePercentageSummaryData(
            maxBrokeragePercentage: self::MAXIMUM_BROKERAGE_PERCENTAGE,
            requestedPercentage: $requestedPercentage,
            actual: $actual,
            brokerageExGst: $this->input->amountRequired * $actual,
        );
    }

    public function asPercentageB(): RatePercentageSummaryData
    {
        $actualTerm = $this->actualTerm();
        $naf = $this->input->amountRequired;
        $residualAmount = $this->actualResidualAmount();
        $paymentTerms = self::PAYMENT_TERMS;

        $lenderRate = $this->baseRate();
        $nafIncBrokerage = $naf + $this->asPercentageA()->brokerageExGst;
        $payment = CommonHelper::pmt($lenderRate / 12, $actualTerm, $nafIncBrokerage, $residualAmount, $paymentTerms);
        $customerRate = CommonHelper::rate($actualTerm, $payment, $naf, $residualAmount, $paymentTerms) * 12;

        return new RatePercentageSummaryData(
            lenderRate: $lenderRate,
            nafIncBrokerage: $nafIncBrokerage,
            payment: $payment,
            customerRate: $customerRate,
        );
    }

    public function paymentDetails(PaymentRateType $rateType): PaymentDetailsData
    {
        return new PaymentDetailsData(
            baseRate: $this->paymentRate($rateType)->baseRate,
            customerRate: $this->paymentRate($rateType)->customerRate,
            termInMonths: (int) $this->actualTerm(),
            monthlyPayment: $this->monthlyPayment($rateType),
            commissionIncGst: $this->commissionIncGst($rateType),
            bankFees: $this->totalFees(),
            brokerFees: $this->actualBrokerFee(),
            naf: $this->input->amountRequired,
            balloon: $this->actualResidualAmount(),
            accountFee: self::MONTHLY_ACCOUNT_FEE,
            riskFee: self::RISK_FEE,
            ppsrFee: self::PPSR_FEE,
        );
    }

    public function adjustedAcceptableTerm(): float
    {
        if ($this->input->ageAtEndOfTerm() <= $this->maxAgeAtEndOfTerm()) {
            return $this->input->termRequested;
        }

        return $this->input->termRequested - ($this->input->ageAtEndOfTerm() - $this->maxAgeAtEndOfTerm()) * 12;
    }

    public function actualTerm(): float
    {
        return min($this->adjustedAcceptableTerm(), self::MAXIMUM_TERM);
    }

    public function depositPercentage(): float
    {
        if ($this->input->vehiclePurchasePrice === 0.0) {
            return self::DEPOSIT_PERCENTAGE;
        }

        return (($this->input->deposit + $this->input->tradeInAmount - $this->input->payoutAmount) / $this->input->vehiclePurchasePrice) * 100.0;
    }

    public function actualBrokerFee(): float
    {
        return min(self::MAXIMUM_BROKER_FEE, $this->input->requestedBrokerFee);
    }

    public function isDepositRequired(): bool
    {
        if ($this->input->abnRegisteredTerm < 2 || $this->isTertiary()) {
            return $this->input->isPropertyOwner() === false;
        }

        return false;
    }

    public function minCreditScoreGst(): int
    {
        return $this->input->gstRegisteredTerm < 2 ? self::GST_CREDIT_SCORE_HIGH : self::GST_CREDIT_SCORE_LOW;
    }

    public function minCreditScoreAsset(): int
    {
        return $this->assetType() === AssetType::Tertiary ? self::ASSET_CREDIT_SCORE_HIGH : self::ASSET_CREDIT_SCORE_LOW;
    }

    public function minimumCreditScore(): int
    {
        return max($this->minCreditScoreAsset(), $this->minCreditScoreGst());
    }

    public function actualAgeEot(): float
    {
        return ($this->actualTerm() / 12) + $this->input->securityAge();
    }

    public function isBalloonOk(): bool
    {
        return $this->actualAgeEot() < 11 && $this->assetType() !== AssetType::Tertiary && $this->input->termRequested === 60;
    }

    public function maxAllowableResidual(): float
    {
        if ($this->isBalloonOk()) {
            return match ($this->assetType()) {
                AssetType::Primary => $this->input->amountRequired * 0.40,
                AssetType::Secondary => $this->input->amountRequired * 0.20,
                default => 0.0,
            };
        }

        return 0.0;
    }

    public function actualResidualAmount(): float
    {
        return min($this->maxAllowableResidual(), $this->input->balloonRequested);
    }

    public function retailValue(): float
    {
        return $this->input->vehicleCondition?->isNew()
            ? $this->input->dealerRetail
            : $this->input->retailValue;
    }

    public function ltvOffRetail(): float
    {
        return $this->retailValue() < 1_000
            ? 0.0
            : $this->input->amountRequired / $this->retailValue();
    }

    public function isPrimary(): bool
    {
        return in_array($this->input->assetType, [
            QuoteAssetType::MotorVehicle->value,
            QuoteAssetType::YellowGoods->value,
        ]) || in_array($this->input->subAssetType, [
            AssetTypeHeavyVehicle::PrimeMover->value,
            AssetTypeHeavyVehicle::RigidTruck45t->value,
            AssetTypeHeavyVehicle::Bus->value,
            AssetTypeHeavyVehicle::TrailerTruck->value,
            AssetTypeOtherEquipment::MaterialHandlingForkLiftsEtc->value,
        ]);
    }

    public function isSecondary(): bool
    {
        return $this->input->assetType === QuoteAssetType::AgriculturalMachinery->value ||
            in_array($this->input->subAssetType, [
                AssetTypeHeavyVehicle::Crane->value,
                AssetTypeOtherEquipment::IndustrialPlantLathesEtc->value,
                AssetTypeOtherEquipment::MedicalEquipment->value,
            ]);
    }

    public function isTertiary(): bool
    {
        return in_array($this->input->subAssetType, [
            AssetTypeLeisure::MotorbikeRoadRegistered->value,
            AssetTypeLeisure::Caravan->value,
            AssetTypeLeisure::CamperTrailer->value,
        ]);
    }

    public function brokerageLoadingTable(): Collection
    {
        $baseRate = $this->baseRate();
        $paymentTerms = self::PAYMENT_TERMS;
        $actualTerm = $this->actualTerm();
        $residualAmount = $this->actualResidualAmount();

        return collect(self::BROKERAGE_LOADING_TABLE)
            ->mapWithKeys(fn (float $rateOffset, string $earnRateStr) => [
                $earnRateStr => $this->calculateLoadingRow(
                    baseRate: $baseRate,
                    earnRate: (float) $earnRateStr,
                    rateOffset: $rateOffset,
                    nafBeforeFees: $this->input->amountRequired,
                    paymentTerms: $paymentTerms,
                    actualTerm: (int) $actualTerm,
                    residualAmount: $residualAmount,
                ),
            ]);
    }

    private function commissionIncGst(PaymentRateType $rateType): float
    {
        $brokerageLoadingTable = $this->brokerageLoadingTable->reverse()->first();
        $asPercentage = $this->asPercentageA();

        return match ($rateType) {
            PaymentRateType::Actual => $this->input->hasRequestedWritingRate() ? $this->actualBrokerageExGST() * 1.1 : $asPercentage->brokerageExGst * 1.1,
            PaymentRateType::Max => $brokerageLoadingTable->maxEarnNetGst * 1.1,
            default => 0.0,
        };
    }

    private function paymentRate(PaymentRateType $rateType): PaymentRateData
    {
        $brokerageLoadingTable = $this->brokerageLoadingTable->reverse()->first();

        return match ($rateType) {
            PaymentRateType::Actual => new PaymentRateData(
                baseRate: $this->baseRate(),
                customerRate: $this->input->hasRequestedWritingRate()
                    ? $this->writingRate()
                    : $this->asPercentageB()->customerRate
            ),
            PaymentRateType::Max => new PaymentRateData(
                baseRate: $this->baseRate(),
                customerRate: $brokerageLoadingTable->maxCustomerRate
            ),
            default => new PaymentRateData(
                baseRate: $this->baseRate(),
                customerRate: $this->baseRate()
            ),
        };
    }

    private function monthlyPayment(PaymentRateType $rateType): float
    {
        $actualTerm = $this->actualTerm();
        $paymentTerms = static::PAYMENT_TERMS;
        $residualAmount = $this->actualResidualAmount();
        $naf = $this->input->amountRequired;

        return match ($rateType) {
            PaymentRateType::Actual,
            PaymentRateType::Max => CommonHelper::pmt(
                $this->paymentRate($rateType)->baseRate / 12,
                $actualTerm,
                $naf + ($this->commissionIncGst($rateType) / 1.1),
                $residualAmount,
                $paymentTerms
            ),
            default => CommonHelper::pmt(
                $this->paymentRate($rateType)->baseRate / 12,
                $actualTerm,
                $this->input->amountRequired,
                $residualAmount,
                $paymentTerms
            ),
        };
    }

    private function gstLoading(): float
    {
        return $this->input->gstRegisteredTerm < 2 ? self::RATE_LOADING_GST_UNDER_2_YEARS : 0.0;
    }

    private function privateSaleLoading(): float
    {
        return $this->input->vendorType?->isPrivateSale() ? self::RATE_LOADING_PRIVATE_SALE : 0.0;
    }

    private function assetUnderFifteenYearsLoading(): float
    {
        return $this->input->ageAtEndOfTerm() <= 15 && $this->input->ageAtEndOfTerm() >= 10
            ? self::RATE_LOADING_ASSET_10_TO_15_YEARS
            : 0.0;
    }

    private function assetOverFifteenYearsLoading(): float
    {
        return $this->input->ageAtEndOfTerm() > 15
            ? self::RATE_LOADING_ASSET_OVER_15_YEARS
            : 0.0;
    }

    private function refinanceLoading(): float
    {
        return $this->input->vendorType?->isRefinance() ? self::RATE_LOADING_REFINANCE : 0.0;
    }

    private function nafLoading(): float
    {
        return $this->input->amountRequired < 25_000 ? self::RATE_LOADING_NAF : 0.0;
    }

    private function maxAgeAtEndOfTerm(): int
    {
        return match ($this->assetType()) {
            AssetType::Primary, AssetType::Secondary => self::MAXIMUM_AGE_AT_END_OF_TERM_NON_TERTIARY,
            default => self::MAXIMUM_AGE_AT_END_OF_TERM_TERTIARY,
        };
    }

    private function calculateLoadingRow(
        float $baseRate,
        float $earnRate,
        float $rateOffset,
        float $nafBeforeFees,
        int $paymentTerms,
        int $actualTerm,
        float $residualAmount,
    ): BrokerageLoadingData {
        $lenderRate = $baseRate + $rateOffset;
        $maxEarnNetGst = $nafBeforeFees * $earnRate / 100;
        $maxEarnNaf = $nafBeforeFees + $maxEarnNetGst;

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
            $nafBeforeFees,
            $residualAmount,
            $paymentTerms
        ) * 12) * 100) / 100;

        return new BrokerageLoadingData(
            lenderRate: $lenderRate,
            maxEarnNetGst: $maxEarnNetGst,
            maxEarnNaf: $maxEarnNaf,
            maxEarnPayment: $payment,
            maxCustomerRate: $customerRate,
        );
    }
}
