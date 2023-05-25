<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class ApplicationType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $XmlAppVersion;

    public ?Enum\Application\LenderName $lenderName;

    public ?string $ownerType;

    public ?string $primaryApplicantType;

    public ?PersonApplicantsType $personApplicants;

    public ?CompanyApplicantsType $companyApplicants;

    public ?TrustApplicantsType $trustApplicants;

    public ?EntityApplicantsType $entityApplicants;

    public ?Enum\YesNo $hasAggregateFinancialAnalysis;

    public ?FinancialAnalysisType $aggregateFinancialAnalysis;

    public ?AssetsType $assets;

    public ?LiabilitiesType $liabilities;

    public ?FinancedGoodsType $financedGoods;

    public ?PartnershipsType $partnerships;

    public ?ExistLoanDetailType $existLoanDetail;

    public ?LoanDetailType $loanDetail;

    public ?string $CALAprovalLevel;

    public ?Enum\DealType $dealType;

    public ?Enum\YesNo $contractType;

    public ?AnnexeType $annexe;

    public ?GuarantorType $guarantor;

    public ?FinalisationType $finalisation;

    public ?string $lenderApplicationId;

    public ?string $brokerApplicationId;

    public ?Enum\YesNo $drawdownAproved;

    public ?CarbonInterface $dateOfAssetFacility;

    public ?Enum\YesNo $referral;

    public ?Enum\YesNo $isVariationExistingContract;

    public ?string $referrersNumber;

    public ?Enum\YesNo $printDocument;

    public ?CodeOfBankingPracticeType $codeOfBankingPractice;

    public ?string $source;

    public ?ApplicationWarningMessageType $applicationWarningMessages;

    public ?string $commonDirectors;

    public ?QuoteApplicantInformationType $quoteApplicantInformation;

    public ?Enum\YesNo $isVendorProgram;

    public ?string $vendorProgram;

    public ?string $transactionStatus;

    public ?string $DP3ProcessingStatus;

    public ?string $transactionStatusBeforeSubmit;

    public ?string $DP3ProcessingStatusBeforeSubmit;

    public ?string $transactionStatusAfterSubmit;

    public ?string $DP3ProcessingStatusAfterSubmit;

    public ?DocGenerationQuestionsType $docGenerationQuestions;

    public ?int $featureVersion;

    public ?VariationType $variation;

    public ?string $applicationOwnerBusinessUnit;

    public ?Enum\YesNo $withdrawnUsingCancelApp;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dealType' => ($parameters['lenderName'] ?? null) === Enum\Application\LenderName::Westpac
                ? Enum\DealType::DriveXpress
                : Enum\DealType::RapidDecisioningMotorVehicle,
        ]));
    }

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
