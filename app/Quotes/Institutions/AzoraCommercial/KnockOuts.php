<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AzoraCommercial;

use App\Enums\YesNo;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Quotes\Enums\CreditHistory;
use App\Quotes\Institutions\AzoraCommercial\Enums\AssetType;
use App\Quotes\Institutions\AzoraCommercial\Enums\ProductType;

class KnockOuts implements Definitions
{
    /** @var array<string, bool> */
    protected array $criteria = [
        'minimumLend' => false,
        'loanType' => false,
        'bankrupt' => false,
        'assetAge' => false,
        'creditHistory' => false,
        'creditScore' => false,
        'abn' => false,
        'maxLoanAmount' => false,
        'ltv' => false,
        'deposit' => false,
        'assetKnockouts' => false,
        'gst' => false,
        'ageOfBorrower' => false,
        'assetForAccelerate' => false,
    ];

    public function proceed(): bool
    {
        return collect($this->criteria)->every(fn ($value) => $value === true);
    }

    public function summary(): array
    {
        return collect($this->criteria)
            ->map(fn ($pass) => $pass ? 'Pass' : 'Fail')
            ->toArray();
    }

    public function assessMinimumLend(float $naf): void
    {
        $this->criteria['minimumLend'] = $naf >= static::MINIMUM_NAF;
    }

    public function assessLoanType(?LoanProduct $loanProduct): void
    {
        $this->criteria['loanType'] = $loanProduct?->isCommercialAsset() ?: false;
    }

    public function assessBankrupt(YesNo $bankrupt): void
    {
        $this->criteria['bankrupt'] = $bankrupt === YesNo::No;
    }

    public function assessAssetAge(int $actualTerm): void
    {
        $this->criteria['assetAge'] = $actualTerm > 0;
    }

    public function assessCreditHistory(?CreditHistory $creditHistory): void
    {
        $this->criteria['creditHistory'] = $creditHistory === CreditHistory::NoInfringements;
    }

    public function assessCreditScore(int $creditScore, int $minCreditScore): void
    {
        $this->criteria['creditScore'] = $creditScore >= $minCreditScore || empty($creditScore);
    }

    public function assessAbn(float $abnRegisteredTerm): void
    {
        $this->criteria['abn'] = $abnRegisteredTerm >= static::MINIMUM_ABN_TERM;
    }

    public function assessMaxLoanAmount(float $naf, float $maxLoanAmount): void
    {
        $this->criteria['maxLoanAmount'] = $naf <= $maxLoanAmount;
    }

    public function assessLtv(float $ltvRetail, float $maxAllowableLtv): void
    {
        $this->criteria['ltv'] = $ltvRetail <= $maxAllowableLtv;
    }

    public function assessDeposit(
        ProductType $productType,
        float $naf,
        bool $propertyOwner,
        float $depositPercentage,
    ): void {
        $requiresCheck = $productType === ProductType::Streamline
            && ! $propertyOwner
            && $naf > static::MINIMUM_NAF_DEPOSIT;

        $this->criteria['deposit'] = $requiresCheck
            ? $depositPercentage >= 20
            : true;
    }

    public function assessAssetKnockouts(AssetType $assetType): void
    {
        $this->criteria['assetKnockouts'] = $assetType !== AssetType::Unacceptable;
    }

    public function assessGst(
        ProductType $productType,
        bool $propertyOwner,
        float $gstRegisteredTerm,
    ): void {
        if ($productType === ProductType::Accelerate) {
            $this->criteria['gst'] = $propertyOwner ? true : $gstRegisteredTerm >= 0.5;
        } else {
            $this->criteria['gst'] = $gstRegisteredTerm >= 2;
        }
    }

    public function assessAgeOfBorrower(float $clientAge): void
    {
        $this->criteria['ageOfBorrower'] = $clientAge >= static::MINIMUM_BORROWER_AGE || $clientAge <= static::MAXIMUM_BORROWER_AGE;
    }

    public function assessAssetForAccelerate(ProductType $productType, AssetType $assetType): void
    {
        if ($productType === ProductType::Accelerate) {
            $this->criteria['assetForAccelerate'] = $assetType !== AssetType::BAssets;
        } else {
            $this->criteria['assetForAccelerate'] = true;
        }
    }
}
