<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class ChecklistType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\YesNo $replacementCheckPoint1;

    public ?Enum\YesNo $replacementCheckPoint2;

    public ?Enum\YesNo $replacementCheckPoint3;

    public ?Enum\YesNo $replacementCheckPoint4;

    public ?Enum\YesNo $replacementCheckPoint5;

    public ?Enum\YesNo $replacementCheckPoint6;

    public ?Enum\YesNo $replacementCheckPoint7;

    public ?Enum\YesNo $replacementCheckPoint8;

    public ?Enum\YesNo $replacementCheckPoint9;

    public ?Enum\YesNo $replacementCheckPoint10;

    public ?Enum\YesNo $replacementCheckPoint11;

    public ?string $replacementCheckPoint12;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint1;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint2;

    public ?string $replacementNewPolicyCheckPoint3;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint4;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint5;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint6;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint7;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint8;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint9;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint10;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint11;

    public ?Enum\YesNo $replacementNewPolicyCheckPoint12;

    public ?string $replacementNewPolicyCheckPoint13;

    public ?Enum\YesNo $rolloverCheckPoint1;

    public ?Enum\YesNo $rolloverCheckPoint2;

    public ?Enum\YesNo $rolloverCheckPoint3;

    public ?Enum\YesNo $rolloverCheckPoint4;

    public ?Enum\YesNo $rolloverCheckPoint5;

    public ?string $rolloverCheckPoint6;

    public ?Enum\YesNo $rolloverCheckPoint7;

    public ?Enum\YesNo $rolloverCheckPoint8;

    public ?Enum\YesNo $rolloverCheckPoint9;

    public ?Enum\YesNo $rolloverCheckPoint10;

    public ?Enum\YesNo $rolloverCheckPoint11;

    public ?Enum\YesNo $rolloverNewPolicyCheckPoint1;

    public ?Enum\YesNo $rolloverNewPolicyCheckPoint2;

    public ?Enum\YesNo $rolloverNewPolicyCheckPoint3;

    public ?Enum\YesNo $rolloverNewPolicyCheckPoint4;

    public ?Enum\YesNo $rolloverNewPolicyCheckPoint5;

    public ?string $rolloverNewPolicyCheckPoint6;

    public ?Enum\YesNo $rolloverNewPolicyCheckPoint7;

    public ?Enum\YesNo $rolloverNewPolicyCheckPoint8;

    public ?string $rolloverNewPolicyCheckPoint9;

    public ?Enum\YesNo $rolloverNewPolicyCheckPoint10;

    public ?Enum\YesNo $rolloverNewPolicyCheckPoint11;

    public ?Enum\YesNo $CALCheckPoint1;

    public ?Enum\YesNo $CALCheckPoint2;

    public ?Enum\YesNo $CALCheckPoint3;

    public ?Enum\YesNo $CALCheckPoint4;

    public ?Enum\YesNo $CALCheckPoint5;

    public ?Enum\YesNo $CALCheckPoint6;

    public ?Enum\YesNo $CALCheckPoint7;

    public ?Enum\YesNo $CALCheckPoint8;

    public ?Enum\YesNo $CALCheckPoint9;

    public ?Enum\YesNo $CALCheckPoint10;

    public ?Enum\YesNo $CALCheckPoint11;

    public ?Enum\YesNo $CALNewPolicyCheckPoint1;

    public ?Enum\YesNo $CALNewPolicyCheckPoint2;

    public ?Enum\YesNo $CALNewPolicyCheckPoint3;

    public ?Enum\YesNo $CALNewPolicyCheckPoint4;

    public ?Enum\YesNo $CALNewPolicyCheckPoint5;

    public ?Enum\YesNo $CALNewPolicyCheckPoint6;

    public ?Enum\YesNo $CALNewPolicyCheckPoint7;

    public ?string $CALNewPolicyCheckPoint8;

    public ?Enum\YesNo $CALNewPolicyCheckPoint9;

    public ?string $CALNewPolicyCheckPoint10;

    public ?Enum\YesNo $CALNewPolicyCheckPoint11;

    public ?Enum\YesNo $CALNewPolicyCheckPoint12;

    public ?CarbonInterface $CALNewPolicyCheckPoint12Q1;

    public ?Enum\YesNo $CALNewPolicyCheckPoint12Q2;

    public ?Enum\YesNo $CALNewPolicyCheckPoint12Q3;

    public ?Enum\YesNo $CALNewAnalysisInputPattern;

    public ?string $CALNewICR;

    public ?string $CALNewDSC;

    public ?Enum\YesNo $driveXpressCheckPoint1;

    public ?Enum\YesNo $driveXpressCheckPoint2;

    public ?string $driveXpressCheckPoint3;

    public ?Enum\YesNo $driveXpressCheckPoint4;

    public ?Enum\YesNo $driveXpressCheckPoint5;

    public ?Enum\YesNo $driveXpressCheckPoint6;

    public ?Enum\YesNo $driveXpressCheckPoint7;

    public ?string $driveXpressCheckPoint8;

    public ?string $driveXpressCheckPoint9;

    public ?string $driveXpressCheckPoint10;

    public ?string $driveXpressCheckPoint11;

    public ?string $driveXpressCheckPoint12;

    public ?float $driveXpressDSC;

    public ?CarbonInterface $driveXpressAdditionalCheckPoint1;

    public ?Enum\YesNo $driveXpressAdditionalCheckPoint2;

    public ?Enum\YesNo $driveXpressAdditionalCheckPoint3;

    public ?Enum\YesNo $creditApprovalHeldIsMemo;

    public ?string $creditApprovalHeldCreditManagerName;

    public ?CarbonInterface $creditApprovalHeldApprovalDate;

    public ?string $creditApprovalHeldDealNumber;

    public ?string $status;

    public ?string $statusBeforeSubmit;

    public ?string $description;

    public ?string $descriptionBeforeSubmit;

    public ?AppCreditBureauResultType $appCreditBureauResult;

    public ?AppCreditBureauResultBeforeSubmitType $appCreditBureauResultBeforeSubmit;

    public ?string $approvalConditions;

    public ?string $approvalConditionsBeforeSubmit;

    public ?string $printableApprovalConditions;

    public ?string $printableApprovalConditionsBeforeSubmit;

    public ?CIGSAccountType $CIGSAccount;

    public ?Enum\YesNo $BLCheckPoint1;

    public ?Enum\YesNo $BLCheckPoint2;

    public ?Enum\YesNo $BLCheckPoint3;

    public ?Enum\YesNo $BLCheckPoint4;

    public ?Enum\YesNo $BLCheckPoint5;

    public ?Enum\YesNo $BLCheckPoint6;

    public ?Enum\YesNo $BLCheckPoint7;

    public ?Enum\YesNo $BLCheckPoint8;

    public ?Enum\YesNo $BLCheckPoint9;

    public ?Enum\YesNo $MBSCheckPoint1;

    public ?Enum\YesNo $MBSCheckPoint2;

    public ?Enum\YesNo $MBSCheckPoint3;

    public ?Enum\YesNo $MBSCheckPoint4;

    public ?Enum\YesNo $MBSCheckPoint5;

    public ?string $MBSCheckPoint6;

    public ?Enum\YesNo $MBSCheckPoint7;

    public ?Enum\YesNo $MBSCheckPoint8;

    public ?Enum\YesNo $MBSCheckPoint9;

    public ?string $MBSCheckPoint10;

    public ?Enum\YesNo $MBSCheckPoint11;

    public ?Enum\YesNo $MBSCheckPoint12;

    public ?Enum\YesNo $MBSCheckPoint13;

    public ?Enum\YesNo $MBSCheckPoint14;

    public ?string $MBSCheckPoint15;

    public ?Enum\YesNo $MBSCheckPoint16;

    public ?Enum\YesNo $MBSCheckPoint17;

    public ?Enum\YesNo $MBSCheckPoint18;

    public ?Enum\YesNo $MBSCheckPoint19;

    public ?Enum\YesNo $MBSCheckPoint20;

    public ?Enum\YesNo $MBSCheckPoint21;

    public ?Money $limitUsed;

    public ?Money $offerAmount;

    public ?string $businessCategoryCode;

    public ?string $promotionCode;

    public ?Enum\YesNo $IPFCheckPoint01;

    public ?string $IPFCheckPointPreviousContactNumber;

    public ?Money $IPFCheckPointPreviousPremiumAmount;

    public ?string $IPFCheckPointSupportingDocuments;

    public ?string $IPFCheckPointAnalysisType;

    public ?float $IPFCheckPointICR;

    public ?float $IPFCheckPointDSC;

    public ?Enum\YesNo $IPFCheckPoint02;

    public ?string $rapidDecisioningMotorVehicleCheckpoint1;

    public ?Enum\YesNo $rapidDecisioningMotorVehicleCheckpoint2;

    public ?Enum\YesNo $rapidDecisioningMotorVehicleCheckpoint3;

    public ?string $rapidDecisioningMotorVehicleCheckpoint4;

    public ?Enum\YesNo $rapidDecisioningMotorVehicleCheckpoint5;

    public ?Enum\YesNo $rapidDecisioningMotorVehicleCheckpoint6;

    public ?Enum\YesNo $rapidDecisioningMotorVehicleCheckpoint7;

    public ?Enum\YesNo $rapidDecisioningMotorVehicleCheckpoint8;

    public ?string $rapidDecisioningMotorVehicleCheckpoint9;

    public ?RapidDecisionSmallTicketType $rapidDecisionSmallTicket;

    public ?CFALReplacementType $CFALReplacement;

    public ?Enum\YesNo $policyMet;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
