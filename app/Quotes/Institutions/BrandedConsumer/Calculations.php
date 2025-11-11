<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedConsumer;

use App\Enums\LoanTerm;
use App\Enums\Quote\AssetTypeLeisure;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Institutions\BrandedConsumer\Enums\AssetCondition;
use App\Quotes\Institutions\BrandedConsumer\Enums\CategoryType;
use App\Quotes\Institutions\BrandedConsumer\Enums\EquifaxScoreRange;
use App\Quotes\Institutions\BrandedConsumer\Enums\RiskGrade;
use App\Quotes\Institutions\BrandedConsumer\Exceptions\BrandedConsumerQuoteException;
use App\Quotes\Models\Rates\BrandedConsumerBaseRate;

class Calculations implements Definitions
{
    public function __construct(protected Input $input) {}

    public function cardedRate(): float
    {
        $categoryType = $this->riskGrade()->isPrime()
            ? CategoryType::fromPropertyOwner($this->input->isPropertyOwner())
            : null;
        $assetCondition = $this->riskGrade()->isPrime()
            ? AssetCondition::fromVehicleConditionAndAge($this->input->vehicleCondition, $this->input->securityAge())
            : AssetCondition::New;
        $equifaxScoreRange = $this->riskGrade()->isPrime()
            ? EquifaxScoreRange::fromCreditScore($this->input->creditScoreRange)
            : EquifaxScoreRange::BfsPlus;

        $rate = BrandedConsumerBaseRate::where([
            'category_type' => $categoryType,
            'asset_condition' => $assetCondition,
            'equifax_score_range' => $equifaxScoreRange,
        ])->value('rate');

        if (empty($rate)) {
            throw BrandedConsumerQuoteException::noBaseRateFound($categoryType, $assetCondition, $equifaxScoreRange);
        }

        return $rate;
    }

    public function riskGrade(): RiskGrade
    {
        return collect([
            'Employment' => RiskGrade::fromEmployment($this->input->employmentType, $this->input->termCurrentEmployment),
            'Age' => RiskGrade::fromClientAge($this->input->applicantAge()),
            'Defaults' => RiskGrade::fromCreditHistory($this->input->creditHistory),
            'Bankrupt' => RiskGrade::fromBankruptcyStatus($this->input->wasPreviouslyBankrupt()),
            'Deposit' => RiskGrade::fromCreditScoreAndDeposit($this->input->creditScoreRange, $this->depositPercentage()),
        ])->contains(RiskGrade::Plus)
            ? RiskGrade::Plus
            : RiskGrade::Prime;
    }

    public function depositPercentage(): float
    {
        if ($this->input->vehiclePurchasePrice === 0.0) {
            return self::DEPOSIT_PERCENTAGE;
        }

        return (($this->input->deposit + $this->input->tradeInAmount - $this->input->payoutAmount) / $this->input->vehiclePurchasePrice) * 100.0;
    }

    public function maximumRate(): float
    {
        return $this->cardedRate() + $this->rateLoadings();
    }

    public function baseRate(): float
    {
        return $this->maximumRate() - self::RATE_PERCENTAGE;
    }

    public function rateLoadings(): float
    {
        return $this->privateSaleLoading() + $this->nonPropertyOwnerLoading();
    }

    public function requestedRate(): float
    {
        return $this->input->isAssetBroker()
            ? $this->maximumRate() - $this->input->customerDiscountRate
            : $this->maximumRate() - self::RATE_PERCENTAGE;
    }

    public function writingRate(): float
    {
        return match (true) {
            $this->requestedRate() > $this->maximumRate() => $this->maximumRate(),
            $this->requestedRate() < $this->baseRate() => $this->baseRate(),
            default => $this->requestedRate(),
        };
    }

    public function lenderEstablishmentFee(): float
    {
        return $this->input->vendorType?->isDealer()
            ? self::LENDER_ESTABLISHMENT_DEALER
            : self::LENDER_ESTABLISHMENT_NON_DEALER;
    }

    public function totalActualLenderFees(): float
    {
        return $this->lenderEstablishmentFee() + self::PPSR_FEE;
    }

    public function actualBrokerFee(): float
    {
        return min(self::MAXIMUM_BROKER_FEE, $this->input->requestedBrokerFee);
    }

    public function adjustedAcceptableAgeTerm(): int
    {
        if ($this->input->ageAtEndOfTerm() <= self::MAXIMUM_AGE_AT_EOT) {
            return $this->input->termRequested;
        }

        return (int) ($this->input->termInYears() - ($this->input->ageAtEndOfTerm() - self::MAXIMUM_AGE_AT_EOT)) * 12;
    }

    public function maximumTerm(): LoanTerm
    {
        return match (true) {
            $this->input->subAssetType === AssetTypeLeisure::MotorbikeRoadRegistered->value,
            $this->input->ageAtEndOfTerm() < 7,
            $this->riskGrade()->isPlus() => LoanTerm::TERM_60_MONTHS,
            default => LoanTerm::TERM_84_MONTHS,
        };
    }

    public function actualTerm(): int
    {
        return min($this->maximumTerm()->value, $this->adjustedAcceptableAgeTerm());
    }

    public function retailGlassesValue(): float
    {
        return $this->input->vehicleCondition?->isNew()
            ? $this->input->dealerRetail
            : $this->input->retailValue;
    }

    public function naf(): float
    {
        return $this->input->amountRequired + $this->actualBrokerFee() + $this->totalActualLenderFees();
    }

    public function ltv(): float
    {
        return ($retail = $this->retailGlassesValue()) > 0
            ? $this->naf() / $retail
            : 0;
    }

    public function maximumLoanSize(): float
    {
        return min([
            $this->productMaximumLoanSize(),
            $this->privateSalesMaximumLoanSize(),
            $this->highValueMaximumLoanSize(),
        ]);
    }

    public function comparisonRatePayment(): float
    {
        $naf = self::COMPARISON_NAF - $this->totalActualLenderFees();

        return CommonHelper::pmt(
            $this->writingRate() / 12,
            self::COMPARISON_TERM,
            $naf,
            self::RESIDUAL_AMOUNT,
            0
        ) + self::MONTHLY_ACCOUNT_FEE;
    }

    public function comparisonRate(): float
    {
        return round((CommonHelper::rate(
            self::COMPARISON_TERM,
            $this->comparisonRatePayment(),
            self::COMPARISON_NAF,
            self::RESIDUAL_AMOUNT,
            0
        ) * 12), 4);
    }

    public function estimatedActualOversCommission(): float
    {
        $actualTerm = $this->actualTerm();

        if ($actualTerm === 0) {
            return 0;
        }

        $paymentTerms = $this->paymentTerms();
        $residualAmount = self::RESIDUAL_AMOUNT;
        $naf = $this->naf();

        $fromWritingRate = CommonHelper::pmt(
            $this->writingRate() / 12,
            $actualTerm,
            $naf,
            $residualAmount,
            $paymentTerms
        );

        $fromBaseRate = CommonHelper::pmt(
            $this->baseRate() / 12,
            $actualTerm,
            $naf,
            $residualAmount,
            $paymentTerms
        );

        return ($fromWritingRate - $fromBaseRate) * $actualTerm;
    }

    public function maxRateCommission(): float
    {
        $actualTerm = $this->actualTerm();

        if ($actualTerm === 0) {
            return 0;
        }

        $paymentTerms = $this->paymentTerms();
        $residualAmount = self::RESIDUAL_AMOUNT;
        $naf = $this->naf();

        $fromMaximumRate = CommonHelper::pmt(
            $this->maximumRate() / 12,
            $actualTerm,
            $naf,
            $residualAmount,
            $paymentTerms
        );

        $fromBaseRate = CommonHelper::pmt(
            $this->baseRate() / 12,
            $actualTerm,
            $naf,
            $residualAmount,
            $paymentTerms
        );

        return ($fromMaximumRate - $fromBaseRate) * $actualTerm;
    }

    public function rates(): array
    {
        return [
            [
                'baseRate' => $this->baseRate(),
                'customerRate' => $this->writingRate(),
            ],
            [
                'baseRate' => $this->baseRate(),
                'customerRate' => $this->baseRate(),
            ],
            [
                'baseRate' => $this->baseRate(),
                'customerRate' => $this->input->isAssetBroker()
                    ? $this->maximumRate()
                    : $this->baseRate(),
            ],
        ];
    }

    public function monthlyPayment(float $rate): float
    {
        return CommonHelper::pmt(
            $rate / 12,
            $this->actualTerm(),
            $this->naf(),
            0,
            $this->paymentTerms()
        ) + self::MONTHLY_ACCOUNT_FEE;
    }

    public function actualCommissionIncGst(): float
    {
        return (match (true) {
            $this->actualTerm() === 0 => 0,
            $this->writingRate() < $this->baseRate() => $this->estimatedActualOversCommission(),
            default => $this->estimatedActualOversCommission() * (self::OVERS_RATE / 100),
        } * 1.1) * (self::APPLICABLE_COMMISSION_SCALE / 100);
    }

    public function maximumCommissionIncGst(): float
    {
        return (match (true) {
            $this->input->isAssetBroker(),
            $this->actualTerm() === 0 => 0,
            $this->maximumRate() < $this->baseRate() => $this->maxRateCommission(),
            default => $this->maxRateCommission() * (self::OVERS_RATE / 100),
        } * 1.1) * (self::APPLICABLE_COMMISSION_SCALE / 100);
    }

    private function privateSaleLoading(): float
    {
        if ($this->input->vendorType?->isDealer() || $this->riskGrade()->isPlus()) {
            return 0;
        }

        return self::PRIVATE_SALE_LOADING;
    }

    private function nonPropertyOwnerLoading(): float
    {
        if ($this->input->isPropertyOwner() || $this->riskGrade()->isPlus() || $this->input->creditScoreRange >= 990) {
            return 0;
        }

        return self::NON_PROPERTY_OWNER_LOADING;
    }

    private function productMaximumLoanSize(): float
    {
        return $this->riskGrade()->isPrime()
            ? self::MAXIMUM_LOAN_SIZE_PRIME_PRODUCT
            : self::MAXIMUM_LOAN_SIZE_PLUS_PRODUCT;
    }

    private function privateSalesMaximumLoanSize(): float
    {
        return $this->input->vendorType?->isPrivateSale()
            ? self::MAXIMUM_LOAN_SIZE_PRIVATE_SALE
            : self::MAXIMUM_LOAN_SIZE_NON_PRIVATE_SALE;
    }

    private function highValueMaximumLoanSize(): float
    {
        $hasSufficientDeposit = $this->depositPercentage() >= 20;
        $hasGoodCreditScore = $this->input->creditScoreRange >= 600;

        return match (true) {
            $this->input->isPropertyOwner(),
            $hasSufficientDeposit,
            $hasGoodCreditScore => self::MAXIMUM_LOAN_SIZE_PROPERTY_OWNER,
            default => self::MAXIMUM_LOAN_SIZE_NON_PROPERTY_OWNER
        };
    }

    private function paymentTerms(): int
    {
        return PaymentTerm::tryFrom($this->input->paymentTerms)?->isInArrears() ? 0 : 1;
    }
}
