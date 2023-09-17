<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Concerns\Enum\ResolvesEnum;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Application;
use Carbon\CarbonInterface;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

final class ApplicationType extends DataTransferObject
{
    use ResolvesEnum;

    public ?string $XmlAppVersion;

    public ?Enum\Application\LenderName $lenderName;

    public ?string $ownerType;

    public ?string $primaryApplicantType;

    public ?PersonApplicantsType $personApplicants;

    public ?CompanyApplicantsType $companyApplicants;

    public ?TrustApplicantsType $trustApplicants;

    public ?EntityApplicantsType $entityApplicants;

    public ?YesNo $hasAggregateFinancialAnalysis;

    public ?FinancialAnalysisType $aggregateFinancialAnalysis;

    public ?AssetsType $assets;

    public ?LiabilitiesType $liabilities;

    public ?FinancedGoodsType $financedGoods;

    public ?PartnershipsType $partnerships;

    public ?ExistLoanDetailType $existLoanDetail;

    public ?LoanDetailType $loanDetail;

    public ?string $CALAprovalLevel;

    public ?Enum\DealType $dealType;

    public ?YesNo $contractType;

    public ?AnnexeType $annexe;

    public ?GuarantorType $guarantor;

    public ?FinalisationType $finalisation;

    public ?string $lenderApplicationId;

    public ?string $brokerApplicationId;

    public ?YesNo $drawdownAproved;

    public ?CarbonInterface $dateOfAssetFacility;

    public ?YesNo $referral;

    public ?YesNo $isVariationExistingContract;

    public ?string $referrersNumber;

    public ?YesNo $printDocument;

    public ?CodeOfBankingPracticeType $codeOfBankingPractice;

    public ?string $source;

    public ?ApplicationWarningMessageType $applicationWarningMessages;

    public ?string $commonDirectors;

    public ?QuoteApplicantInformationType $quoteApplicantInformation;

    public ?YesNo $isVendorProgram;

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

    public ?YesNo $withdrawnUsingCancelApp;

    public ?YesNo $businessUse;

    public function __construct(array $parameters = [])
    {
        $lenderName = $this->toEnum(data_get($parameters, 'lenderName'), Enum\Application\LenderName::class);

        parent::__construct(array_merge($parameters, [
            'lenderName' => $lenderName,
            'dealType' => $parameters['dealType'] ?? ($lenderName === Enum\Application\LenderName::Westpac
                ? Enum\DealType::DriveXpress
                : Enum\DealType::RapidDecisioningMotorVehicle),
            'ownerType' => 'Broker', // hardcoded; there is no enum but we always set it to Broker
            'isVariationExistingContract' => YesNo::No,
            'printDocument' => YesNo::No,
        ]));
    }

    public static function fromApplication(Application $application): static
    {
        return new self([
            'UniqueID' => $application->guid,
            'brokerApplicationId' => $application->guid,
            'dealType' => $application->loan->lender?->westpac->dealType,
            'lenderName' => Enum\Application\LenderName::fromLoan($application->loan),
            'drawdownAproved' => YesNo::No,
            'personApplicants' => PersonApplicantsType::fromApplication($application),
            'companyApplicants' => CompanyApplicantsType::fromApplication($application),
            'trustApplicants' => TrustApplicantsType::fromApplication($application),
            'partnerships' => PartnershipsType::fromApplication($application),
            'assets' => AssetsType::fromApplication($application),
            'liabilities' => LiabilitiesType::fromApplication($application),
            'financedGoods' => FinancedGoodsType::fromPurchases($application->purchases),
            'loanDetail' => LoanDetailType::fromApplication($application),
            'businessUse' => YesNo::fromBooleanValue($application->loan->finance_for_business_purposes),
        ]);
    }

    public function messages(): array
    {
        return [
            'lenderName' => sprintf('lenderName must be one of `%s`', Arr::join([
                Enum\Application\LenderName::Westpac->value,
                Enum\Application\LenderName::CapitalFinance->value,
            ], '`, `', ', or `')),
        ];
    }

    public function rules(): array
    {
        return [
            'nullable',
            'lenderName' => [
                Rule::in([
                    Enum\Application\LenderName::Westpac->value,
                    Enum\Application\LenderName::CapitalFinance->value,
                ]),
            ],
        ];
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(array_merge(parent::toArray(), [
            'DateOfAssetFacility' => $this->dateOfAssetFacility?->format('d/m/Y'),
        ])));
    }
}
