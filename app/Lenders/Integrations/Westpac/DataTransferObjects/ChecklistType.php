<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class ChecklistType extends DataTransferObject
{
    public string $UniqueID;

    public ?YesNo $replacementCheckPoint1;

    public ?YesNo $replacementCheckPoint2;

    public ?YesNo $replacementCheckPoint3;

    public ?YesNo $replacementCheckPoint4;

    public ?YesNo $replacementCheckPoint5;

    public ?YesNo $replacementCheckPoint6;

    public ?YesNo $replacementCheckPoint7;

    public ?YesNo $replacementCheckPoint8;

    public ?YesNo $replacementCheckPoint9;

    public ?YesNo $replacementCheckPoint10;

    public ?YesNo $replacementCheckPoint11;

    public ?string $replacementCheckPoint12;

    public ?YesNo $replacementNewPolicyCheckPoint1;

    public ?YesNo $replacementNewPolicyCheckPoint2;

    public ?string $replacementNewPolicyCheckPoint3;

    public ?YesNo $replacementNewPolicyCheckPoint4;

    public ?YesNo $replacementNewPolicyCheckPoint5;

    public ?YesNo $replacementNewPolicyCheckPoint6;

    public ?YesNo $replacementNewPolicyCheckPoint7;

    public ?YesNo $replacementNewPolicyCheckPoint8;

    public ?YesNo $replacementNewPolicyCheckPoint9;

    public ?YesNo $replacementNewPolicyCheckPoint10;

    public ?YesNo $replacementNewPolicyCheckPoint11;

    public ?YesNo $replacementNewPolicyCheckPoint12;

    public ?string $replacementNewPolicyCheckPoint13;

    public ?YesNo $rolloverCheckPoint1;

    public ?YesNo $rolloverCheckPoint2;

    public ?YesNo $rolloverCheckPoint3;

    public ?YesNo $rolloverCheckPoint4;

    public ?YesNo $rolloverCheckPoint5;

    public ?string $rolloverCheckPoint6;

    public ?YesNo $rolloverCheckPoint7;

    public ?YesNo $rolloverCheckPoint8;

    public ?YesNo $rolloverCheckPoint9;

    public ?YesNo $rolloverCheckPoint10;

    public ?YesNo $rolloverCheckPoint11;

    public ?YesNo $rolloverNewPolicyCheckPoint1;

    public ?YesNo $rolloverNewPolicyCheckPoint2;

    public ?YesNo $rolloverNewPolicyCheckPoint3;

    public ?YesNo $rolloverNewPolicyCheckPoint4;

    public ?YesNo $rolloverNewPolicyCheckPoint5;

    public ?string $rolloverNewPolicyCheckPoint6;

    public ?YesNo $rolloverNewPolicyCheckPoint7;

    public ?YesNo $rolloverNewPolicyCheckPoint8;

    public ?string $rolloverNewPolicyCheckPoint9;

    public ?YesNo $rolloverNewPolicyCheckPoint10;

    public ?YesNo $rolloverNewPolicyCheckPoint11;

    public ?YesNo $CALCheckPoint1;

    public ?YesNo $CALCheckPoint2;

    public ?YesNo $CALCheckPoint3;

    public ?YesNo $CALCheckPoint4;

    public ?YesNo $CALCheckPoint5;

    public ?YesNo $CALCheckPoint6;

    public ?YesNo $CALCheckPoint7;

    public ?YesNo $CALCheckPoint8;

    public ?YesNo $CALCheckPoint9;

    public ?YesNo $CALCheckPoint10;

    public ?YesNo $CALCheckPoint11;

    public ?YesNo $CALNewPolicyCheckPoint1;

    public ?YesNo $CALNewPolicyCheckPoint2;

    public ?YesNo $CALNewPolicyCheckPoint3;

    public ?YesNo $CALNewPolicyCheckPoint4;

    public ?YesNo $CALNewPolicyCheckPoint5;

    public ?YesNo $CALNewPolicyCheckPoint6;

    public ?YesNo $CALNewPolicyCheckPoint7;

    public ?string $CALNewPolicyCheckPoint8;

    public ?YesNo $CALNewPolicyCheckPoint9;

    public ?string $CALNewPolicyCheckPoint10;

    public ?YesNo $CALNewPolicyCheckPoint11;

    public ?YesNo $CALNewPolicyCheckPoint12;

    public ?CarbonInterface $CALNewPolicyCheckPoint12Q1;

    public ?YesNo $CALNewPolicyCheckPoint12Q2;

    public ?YesNo $CALNewPolicyCheckPoint12Q3;

    public ?YesNo $CALNewAnalysisInputPattern;

    public ?string $CALNewICR;

    public ?string $CALNewDSC;

    public ?YesNo $driveXpressCheckPoint1;

    public ?YesNo $driveXpressCheckPoint2;

    public ?string $driveXpressCheckPoint3;

    public ?YesNo $driveXpressCheckPoint4;

    public ?YesNo $driveXpressCheckPoint5;

    public ?YesNo $driveXpressCheckPoint6;

    public ?YesNo $driveXpressCheckPoint7;

    public ?string $driveXpressCheckPoint8;

    public ?string $driveXpressCheckPoint9;

    public ?string $driveXpressCheckPoint10;

    public ?string $driveXpressCheckPoint11;

    public ?string $driveXpressCheckPoint12;

    public ?float $driveXpressDSC;

    public ?CarbonInterface $driveXpressAdditionalCheckPoint1;

    public ?YesNo $driveXpressAdditionalCheckPoint2;

    public ?YesNo $driveXpressAdditionalCheckPoint3;

    public ?YesNo $creditApprovalHeldIsMemo;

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

    public ?YesNo $BLCheckPoint1;

    public ?YesNo $BLCheckPoint2;

    public ?YesNo $BLCheckPoint3;

    public ?YesNo $BLCheckPoint4;

    public ?YesNo $BLCheckPoint5;

    public ?YesNo $BLCheckPoint6;

    public ?YesNo $BLCheckPoint7;

    public ?YesNo $BLCheckPoint8;

    public ?YesNo $BLCheckPoint9;

    public ?YesNo $MBSCheckPoint1;

    public ?YesNo $MBSCheckPoint2;

    public ?YesNo $MBSCheckPoint3;

    public ?YesNo $MBSCheckPoint4;

    public ?YesNo $MBSCheckPoint5;

    public ?string $MBSCheckPoint6;

    public ?YesNo $MBSCheckPoint7;

    public ?YesNo $MBSCheckPoint8;

    public ?YesNo $MBSCheckPoint9;

    public ?string $MBSCheckPoint10;

    public ?YesNo $MBSCheckPoint11;

    public ?YesNo $MBSCheckPoint12;

    public ?YesNo $MBSCheckPoint13;

    public ?YesNo $MBSCheckPoint14;

    public ?string $MBSCheckPoint15;

    public ?YesNo $MBSCheckPoint16;

    public ?YesNo $MBSCheckPoint17;

    public ?YesNo $MBSCheckPoint18;

    public ?YesNo $MBSCheckPoint19;

    public ?YesNo $MBSCheckPoint20;

    public ?YesNo $MBSCheckPoint21;

    public ?Money $limitUsed;

    public ?Money $offerAmount;

    public ?string $businessCategoryCode;

    public ?string $promotionCode;

    public ?YesNo $IPFCheckPoint01;

    public ?string $IPFCheckPointPreviousContactNumber;

    public ?Money $IPFCheckPointPreviousPremiumAmount;

    public ?string $IPFCheckPointSupportingDocuments;

    public ?string $IPFCheckPointAnalysisType;

    public ?float $IPFCheckPointICR;

    public ?float $IPFCheckPointDSC;

    public ?YesNo $IPFCheckPoint02;

    public ?string $rapidDecisioningMotorVehicleCheckpoint1;

    public ?YesNo $rapidDecisioningMotorVehicleCheckpoint2;

    public ?YesNo $rapidDecisioningMotorVehicleCheckpoint3;

    public ?string $rapidDecisioningMotorVehicleCheckpoint4;

    public ?YesNo $rapidDecisioningMotorVehicleCheckpoint5;

    public ?YesNo $rapidDecisioningMotorVehicleCheckpoint6;

    public ?YesNo $rapidDecisioningMotorVehicleCheckpoint7;

    public ?YesNo $rapidDecisioningMotorVehicleCheckpoint8;

    public ?string $rapidDecisioningMotorVehicleCheckpoint9;

    public ?RapidDecisionSmallTicketType $rapidDecisionSmallTicket;

    public ?CFALReplacementType $CFALReplacement;

    public ?YesNo $policyMet;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
