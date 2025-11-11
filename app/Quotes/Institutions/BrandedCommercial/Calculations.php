<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedCommercial;

use App\Enums\LoanTerm;
use App\Enums\Quote\AssetTypeLeisure;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Quotes\Data\Input;
use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Institutions\BrandedCommercial\Enums\AgeRange;
use App\Quotes\Institutions\BrandedCommercial\Enums\AllowableResidualYears;
use App\Quotes\Institutions\BrandedCommercial\Enums\CategoryType;
use App\Quotes\Institutions\BrandedCommercial\Enums\EquifaxScoreRange;
use App\Quotes\Institutions\BrandedCommercial\Enums\RiskGrade;
use App\Quotes\Institutions\BrandedCommercial\Exceptions\BrandedCommercialQuoteException;
use App\Quotes\Models\Rates\BrandedCommercialAllowableResidual;
use App\Quotes\Models\Rates\BrandedCommercialBaseRate;

class Calculations implements Definitions
{
    public function __construct(protected Input $input) {}

    public function ageRange(): ?AgeRange
    {
        return match (true) {
            $this->riskGrade()->isPlus() => null,
            $this->input->vehicleCondition?->isNew() => AgeRange::New,
            $this->input->securityAge() < 5 => AgeRange::UsedZeroToFourYears,
            $this->input->securityAge() < 10 => AgeRange::UsedFiveToNineYears,
            default => AgeRange::UsedMoreThanNineYears,
        };
    }

    public function equifaxScoreRange(): EquifaxScoreRange
    {
        return match (true) {
            $this->riskGrade()->isPlus() => EquifaxScoreRange::BfsPlus,
            $this->input->creditScoreRange > 989 => EquifaxScoreRange::UltraPrime,
            $this->input->creditScoreRange > 799 => EquifaxScoreRange::TierOne,
            $this->input->creditScoreRange === 0,
            $this->input->creditScoreRange > 599 => EquifaxScoreRange::TierTwo,
            $this->input->creditScoreRange > 549 => EquifaxScoreRange::TierThree,
            default => EquifaxScoreRange::TierFour,
        };
    }

    public function cardedRate(): float
    {
        $rate = BrandedCommercialBaseRate::where([
            'category_type' => CategoryType::AssetBacked,
            'age_range' => $this->ageRange(),
            'equifax_score_range' => $this->equifaxScoreRange(),
        ])->value('rate');

        if (empty($rate)) {
            throw BrandedCommercialQuoteException::noBaseRateFound($this->ageRange(), $this->equifaxScoreRange());
        }

        return $rate;
    }

    public function maximumRate(): float
    {
        return $this->cardedRate() + $this->rateLoadings() + self::RATE_PERCENTAGE;
    }

    public function baseRate(): float
    {
        return $this->maximumRate() - self::RATE_PERCENTAGE;
    }

    public function rateLoadings(): float
    {
        return $this->privateSaleLoading() + $this->nonPropertyOwnerLoading();
    }

    public function writingRate(): float
    {
        return match (true) {
            $this->input->requestedWritingRate > $this->maximumRate() => $this->maximumRate(),
            $this->input->requestedWritingRate < $this->baseRate() => $this->baseRate(),
            default => $this->input->requestedWritingRate,
        };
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

    public function totalActualLenderFees(): float
    {
        return self::LENDER_ESTABLISHMENT + self::PPSR_FEE;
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

    public function depositPercentage(): float
    {
        if ($this->input->vehiclePurchasePrice === 0.0) {
            return self::DEPOSIT_PERCENTAGE;
        }

        return (($this->input->deposit + $this->input->tradeInAmount - $this->input->payoutAmount) / $this->input->vehiclePurchasePrice) * 100.0;
    }

    public function maximumLoanSize(): float
    {
        return min([
            $this->productMaximumLoanSize(),
            $this->privateSalesMaximumLoanSize(),
            $this->abnMaximumLoanSize(),
            $this->highValueMaximumLoanSize(),
        ]);
    }

    public function maximumTerm(): LoanTerm
    {
        if ($this->input->subAssetType === AssetTypeLeisure::MotorbikeRoadRegistered->value) {
            return LoanTerm::TERM_60_MONTHS;
        }

        return $this->input->ageAtEndOfTerm() < 7 || $this->riskGrade()->isPlus()
            ? LoanTerm::TERM_60_MONTHS
            : LoanTerm::TERM_84_MONTHS;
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

    public function balloonPercentage(): float
    {
        $years = $this->input->securityAge() < 4
            ? AllowableResidualYears::UpToThreeYears
            : AllowableResidualYears::ThreeToFiveYears;

        $term = match ($this->actualTerm()) {
            36 => LoanTerm::TERM_36_MONTHS,
            48 => LoanTerm::TERM_48_MONTHS,
            default => LoanTerm::TERM_60_MONTHS,
        };

        $percentage = BrandedCommercialAllowableResidual::where([
            'years' => $years,
            'term' => $term,
        ])->value('rate');

        if (empty($percentage)) {
            throw BrandedCommercialQuoteException::noAllowableBalloonPercentageFound($years, $term);
        }

        return $percentage;
    }

    public function isBalloon(): bool
    {
        $isTermInRange = $this->actualTerm() > LoanTerm::TERM_24_MONTHS->value
            && $this->actualTerm() < LoanTerm::TERM_72_MONTHS->value;

        $isSecurityYoung = $this->input->securityAge() < 6;

        return $isTermInRange && $isSecurityYoung;
    }

    public function maximumAllowableResidual(): float
    {
        if ($this->input->subAssetType !== AssetTypeLeisure::MotorbikeRoadRegistered->value && $this->isBalloon()) {
            return $this->naf() * ($this->balloonPercentage() / 100);
        }

        return 0;
    }

    public function residualAmount(): float
    {
        return min($this->input->balloonRequested, $this->maximumAllowableResidual());
    }

    public function estimatedActualOversCommission(): float
    {
        $actualTerm = $this->actualTerm();

        if ($actualTerm === 0) {
            return 0;
        }

        $paymentTerms = $this->paymentTerms();
        $residualAmount = $this->residualAmount();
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

    public function baseRateCommission(): float
    {
        $actualTerm = $this->actualTerm();

        if ($actualTerm === 0) {
            return 0;
        }

        $paymentTerms = $this->paymentTerms();
        $residualAmount = $this->residualAmount();
        $naf = $this->naf();

        $fromBaseRate = CommonHelper::pmt(
            $this->baseRate() / 12,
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

        return ($fromBaseRate - $fromBaseRate) * $actualTerm;
    }

    public function maxRateCommission(): float
    {
        $actualTerm = $this->actualTerm();

        if ($actualTerm === 0) {
            return 0;
        }

        $paymentTerms = $this->paymentTerms();
        $residualAmount = $this->residualAmount();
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

    public function maximumCommission(): float
    {
        return $this->maxRateCommission() * (self::OVERS_RATE / 100);
    }

    public function actualRequestedCommissionExGst(): float
    {
        return min($this->input->brokerageAmount, $this->maximumCommission());
    }

    public function requestedFullCommissionExGst(): float
    {
        return ($this->actualRequestedCommissionExGst() > 0)
            ? $this->actualRequestedCommissionExGst() / (self::OVERS_RATE / 100)
            : 0;
    }

    public function baseTotalPayment(): float
    {
        $actualTerm = $this->actualTerm();
        $paymentTerms = $this->paymentTerms();
        $residualAmount = $this->residualAmount();
        $naf = $this->naf();

        return CommonHelper::pmt(
            $this->baseRate() / 12,
            $actualTerm,
            $naf,
            $residualAmount,
            $paymentTerms
        ) * $actualTerm;
    }

    public function baseTotalInterest(): float
    {
        return $this->baseTotalPayment() - $this->naf();
    }

    public function combinedTotalInterestPlusNaf(): float
    {
        return $this->naf() + $this->baseTotalInterest() + $this->requestedFullCommissionExGst();
    }

    public function combinedTotalInterestPlusNafPayment(): float
    {
        return $this->combinedTotalInterestPlusNaf() / $this->actualTerm();
    }

    public function combinedTotalInterestPlusNafPaymentRate(): float
    {
        $actualTerm = $this->actualTerm();
        $payment = $this->combinedTotalInterestPlusNafPayment();
        $residualAmount = $this->residualAmount();
        $naf = $this->naf();

        return round((CommonHelper::rate(
            $actualTerm,
            $payment,
            $naf,
            $residualAmount,
            0
        ) * 12), 4);
    }

    public function rates(): array
    {
        return [
            [
                'baseRate' => $this->baseRate(),
                'customerRate' => $this->input->hasRequestedWritingRate()
                    ? $this->writingRate()
                    : $this->combinedTotalInterestPlusNafPaymentRate(),
            ],
            [
                'baseRate' => $this->baseRate(),
                'customerRate' => $this->baseRate(),
            ],
            [
                'baseRate' => $this->baseRate(),
                'customerRate' => $this->maximumRate(),
            ],
        ];
    }

    public function monthlyPayment(float $rate): float
    {
        return CommonHelper::pmt(
            $rate / 12,
            $this->actualTerm(),
            $this->naf(),
            $this->residualAmount(),
            $this->paymentTerms()
        ) + self::MONTHLY_ACCOUNT_FEE;
    }

    public function actualCommisionIncGst(): float
    {
        if ($this->input->hasRequestedWritingRate() === false) {
            return $this->actualRequestedCommissionExGst() * 1.1;
        }

        return (match (true) {
            empty($this->actualTerm()) => 0,
            $this->writingRate() < $this->baseRate() => $this->estimatedActualOversCommission(),
            default => $this->estimatedActualOversCommission() * (self::OVERS_RATE / 100),
        } * 1.1) * (self::APPLICABLE_COMMISSION_SCALE / 100);
    }

    public function baseCommisionIncGst(): float
    {
        return (match (true) {
            empty($this->actualTerm()) => 0,
            $this->baseRate() < $this->baseRate() => $this->baseRateCommission(),
            default => $this->baseRateCommission() * (self::OVERS_RATE / 100),
        } * 1.1) * (self::APPLICABLE_COMMISSION_SCALE / 100);
    }

    public function maximumCommisionIncGst(): float
    {
        return (match (true) {
            empty($this->actualTerm()) => 0,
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

    private function abnMaximumLoanSize(): float
    {
        return $this->input->abnRegisteredTerm < 1
            ? self::MAXIMUM_LOAN_SIZE_NO_ABN
            : self::MAXIMUM_LOAN_SIZE_ABN;
    }

    private function highValueMaximumLoanSize(): float
    {
        $hasSufficientDeposit = $this->depositPercentage() >= 20;
        $hasGoodCreditScore = $this->input->creditScoreRange >= 600;

        if ($this->input->isPropertyOwner() && $hasSufficientDeposit && $hasGoodCreditScore) {
            return self::MAXIMUM_LOAN_SIZE_PROPERTY_OWNER;
        }

        return self::MAXIMUM_LOAN_SIZE_NON_PROPERTY_OWNER;
    }

    private function paymentTerms(): int
    {
        return PaymentTerm::tryFrom($this->input->paymentTerms)?->isInArrears() ? 0 : 1;
    }
}
