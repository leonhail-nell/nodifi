<?php

namespace App\Quotes\Institutions\Angle;

use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeHeavyVehicle;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\Angle\Enums\AssetCategory;

class KnockOuts
{
    protected $ageEOT = false;

    protected $commercialOnly = false;

    protected $previousBankrupt = false;

    protected $maxAssetPriceOrNaf = false;

    protected $ltv = false;

    protected $unacceptableAssets = false;

    protected $assessVendorType = false;

    protected $creditScore = false;

    protected $assetCategoryOk = false;

    protected $assesDepositNotAssetBacked = false;

    protected $assesDepositABNNeed = false;

    protected $assessCantDoUnderLowDoc = false;

    protected $assessStartUpRules = false;

    protected $assessMotorVehicleCost = false;

    protected $assessIncomeVerification = false;

    protected $assessPrimeMover = false;

    protected $assessTertiaryAge = false;

    public function __construct(protected Input $input, protected Calculations $calc) {}

    public function proceed()
    {
        if ($this->ageEOT && $this->commercialOnly && $this->previousBankrupt && $this->maxAssetPriceOrNaf
            && $this->ltv && $this->unacceptableAssets && $this->creditScore
            && $this->assetCategoryOk && $this->assesDepositNotAssetBacked && $this->assesDepositABNNeed
            && $this->assessCantDoUnderLowDoc
            && $this->assessStartUpRules
            && $this->assessMotorVehicleCost
            && $this->assessVendorType
            && $this->assessIncomeVerification
            && $this->assessPrimeMover
            && $this->assessTertiaryAge) {
            return true;
        }

        return false;
    }

    public function summary()
    {
        return [
            'ageEOT' => $this->ageEOT ? 'Pass' : 'Fail',
            'commercialOnly' => $this->commercialOnly ? 'Pass' : 'Fail',
            'previousBankrupt' => $this->previousBankrupt ? 'Pass' : 'Fail',
            'maxAssetPriceOrNaf' => $this->maxAssetPriceOrNaf ? 'Pass' : 'Fail',
            'ltv' => $this->ltv ? 'Pass' : 'Fail',
            'unacceptableAssets' => $this->unacceptableAssets ? 'Pass' : 'Fail',
            'assessVendorType' => $this->assessVendorType ? 'Pass' : 'Fail',
            'creditScore' => $this->creditScore ? 'Pass' : 'Fail',
            'assetCategoryOk' => $this->assetCategoryOk ? 'Pass' : 'Fail',
            'assesDepositNotAssetBacked' => $this->assesDepositNotAssetBacked ? 'Pass' : 'Fail',
            'assesDepositABNNeed' => $this->assesDepositABNNeed ? 'Pass' : 'Fail',
            'assessCantDoUnderLowDoc' => $this->assessCantDoUnderLowDoc ? 'Pass' : 'Fail',
            'assessMotorVehicleCost' => $this->assessMotorVehicleCost ? 'Pass' : 'Fail',
            'assessIncomeVerification' => $this->assessIncomeVerification ? 'Pass' : 'Fail',
            'assessStartUpRules' => $this->assessStartUpRules ? 'Pass' : 'Fail',
            'assessPrimeMover' => $this->assessPrimeMover ? 'Pass' : 'Fail',
            'assessTertiaryAge' => $this->assessTertiaryAge ? 'Pass' : 'Fail',
        ];
    }

    public function assessAgeEot($adjustedAgeEot, $maxAgeEot)
    {
        $this->ageEOT = ($adjustedAgeEot > $maxAgeEot) ? false : true;
    }

    public function assessPreviousBankrupt($isPreviousBankrupt)
    {
        $this->previousBankrupt = ($isPreviousBankrupt == 'Yes') ? false : true;
    }

    public function assessCommercialOnly($loanProduct)
    {
        $this->commercialOnly = ($loanProduct == 'Commercial Asset') ? true : false;
    }

    public function assessMaxAssetPriceOrNaf(): void
    {
        $this->maxAssetPriceOrNaf = ! ($this->calc->getNaf() > $this->calc->getMaxLend());
    }

    public function assessLtv($retailGlassesValue, $assetType, $ltvApplicable, $maxAllowableLtv)
    {
        if (! ($retailGlassesValue < 1000)) {
            if ($assetType == 'Motor Vehicle') {
                $this->ltv = ! (($maxAllowableLtv + .01) <= $ltvApplicable);
            }
        } else {
            $this->ltv = true;
        }
    }

    public function assessUnacceptableAssets($assetCategory)
    {
        $this->unacceptableAssets = ($assetCategory);
    }

    public function assessCreditScore($incomeVerification, $creditScoreRange, $minAllowableCreditScore, $minAllowableCreditScoreSelfDec)
    {
        if ($incomeVerification === 'Self Declaration') {
            $this->creditScore = (empty($creditScoreRange) || $creditScoreRange >= $minAllowableCreditScoreSelfDec);
        } else {
            $this->creditScore = (empty($creditScoreRange) || $creditScoreRange >= $minAllowableCreditScore);
        }
    }

    public function assesAssetCategoryOk($assetCategory, $abnZeroTwo)
    {
        $assets = ['Tertiary', 'Secondary'];
        $this->assetCategoryOk = (in_array($assetCategory, $assets) && $abnZeroTwo == 'Yes') ? false : true;
    }

    public function assesDepositNotAssetBacked($depositPercent, $residentialStatus, $propertyOwner)
    {
        if (! in_array($residentialStatus, [
            ResidentialSituation::mortgageOwnerOccupied(),
            ResidentialSituation::ownOutright(),
        ]) && $propertyOwner == 'No') {
            $this->assesDepositNotAssetBacked = ($depositPercent >= 0.2) ? true : false;
        } else {
            $this->assesDepositNotAssetBacked = true;
        }
    }

    public function assesDepositABNNeed($depositPercent, $abnRegisteredTerm)
    {
        $this->assesDepositABNNeed = ($abnRegisteredTerm < 2 && $depositPercent < 0.2) ? false : true;
    }

    public function assessCantDoUnderLowDoc($residentialStatus, $propertyOwner, $incomeVerification)
    {
        $this->assessCantDoUnderLowDoc = true;

        if ($propertyOwner != 'Yes') {
            if (in_array($residentialStatus, [
                ResidentialSituation::boarder(),
                ResidentialSituation::livingWithParents(),
            ]) && $incomeVerification == 'Self Declaration') {
                $this->assessCantDoUnderLowDoc = false;
            }
        }
    }

    public function assessMotorVehicleCost(): void
    {
        $this->assessMotorVehicleCost = ! ($this->input->assetType === AssetType::MotorVehicle->value && $this->input->vehiclePurchasePrice > 250_000);
    }

    public function assessVendorType($vendorType)
    {
        $this->assessVendorType = ($vendorType != 'Sale & Buyback');
    }

    public function assessIncomeVerification()
    {
        $this->assessIncomeVerification = $this->incomeVerificationRules();
    }

    public function assessStartUpRules()
    {
        $this->assessStartUpRules = match (true) {
            $this->input->abnRegisteredTerm < 2 => $this->startUpRules(),
            default => true,
        };
    }

    public function assessPrimeMover(): void
    {
        $this->assessPrimeMover = true;

        if ($this->input->subAssetType === AssetTypeHeavyVehicle::PrimeMover->value) {
            $this->assessPrimeMover = collect([
                $this->abnLengthPrimeMoverRule(),
                $this->propertyOwnerPrimeMoverRule(),
                $this->selfDeclarationPrimeMoverRule(),
                $this->ageEotPrimeMoverRule(),
            ])->every(fn ($value) => $value === true);
        }
    }

    public function assessTertiaryAge(): void
    {
        $this->assessTertiaryAge = true;

        if (in_array($this->calc->getAssetCategory(), [
            AssetCategory::TertiaryPropertyOwner,
            AssetCategory::TertiaryNonPropertyOwner,
        ])) {
            $this->assessTertiaryAge = $this->input->securityAge() <= 5;
        }
    }

    private function incomeVerificationRules(): bool
    {
        $incomeVerification = $this->input->businessIncomeVerificationMethod();

        if ($this->startUpRules()) {
            return true;
        }

        if ($incomeVerification?->isFullDocumentation()) {
            return $this->input->abnRegisteredTerm > 2;
        }

        if ($incomeVerification?->isLiteDocumentation()) {
            return $this->input->abnRegisteredTerm >= 2 && $this->input->gstRegisteredTerm >= 1 && $this->input->isPropertyOwner();
        }

        return match (true) {
            $this->input->abnRegisteredTerm <= 2 => false,
            $this->input->amountRequired < 100_000 => true,
            $this->input->isPropertyOwner() && $this->input->gstRegisteredTerm >= 1 => true,
            default => false,
        };
    }

    private function startUpRules(): bool
    {
        return match (true) {
            $this->input->abnRegisteredTerm >= 2 => false,
            $this->calc->getDepositPercent() >= 0.20
                && $this->input->amountRequired < 150_000
                && ! $this->input->businessIncomeVerificationMethod()?->isSelfDeclaration()
                && $this->input->creditScoreRange > 499 => true,
            default => false,
        };
    }

    private function abnLengthPrimeMoverRule(): bool
    {
        return $this->input->abnRegisteredTerm >= 5 && $this->input->gstRegisteredTerm >= 5;
    }

    private function propertyOwnerPrimeMoverRule(): bool
    {
        return $this->input->isPropertyOwner();
    }

    private function selfDeclarationPrimeMoverRule(): bool
    {
        return ! ($this->input->businessIncomeVerificationMethod()?->isSelfDeclaration());
    }

    private function ageEotPrimeMoverRule(): bool
    {
        return $this->calc->getAdjustedAgeEOT() <= 20;
    }
}
