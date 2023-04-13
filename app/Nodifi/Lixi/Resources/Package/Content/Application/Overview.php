<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\ApplicationDocType;
use App\Nodifi\Lixi\Enum\ApplicationType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\BranchDomicile;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\BranchSign;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\BranchStamp;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\BridgingFinance;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\PricingDetails;
use Carbon\CarbonInterface;

class Overview extends LixiDataTransferObject
{
    use ParsesDates;

    public ?ApplicationType $applicationType;

    public ?BranchDomicile $branchDomicile;

    public ?BranchSign $branchSign;

    public ?BranchStamp $branchStamp;

    public ?BridgingFinance $bridgingFinance;

    public ?string $brokerApplicationReferenceNumber;

    public ?int $brokerApplicationSequenceNumber;

    public ?YesNo $combinationLoan;

    public ?string $creditDecisionEngineReferenceNumber;

    public ?int $creditDecisionEngineSequenceNumber;

    public ?ApplicationDocType $docType;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\ExistingCustomer[]|null */
    public ?array $existingCustomer;

    public ?YesNo $exitStrategySpecified;

    public ?CarbonInterface $expectedSettlementDate;

    public ?YesNo $fastRefinance;

    public ?YesNo $hasSpecialCircumstances;

    public ?YesNo $isBridgingFinance;

    public ?string $lenderApplicationReferenceNumber;

    public ?string $lenderPreapprovalReferenceNumber;

    public ?YesNo $linkedApplication;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\LinkedApplicationDetails[]|null */
    public ?array $linkedApplicationDetails;

    public ?YesNo $linkedCommercialApplication;

    public ?string $lodgementReferenceNumber;

    public ?int $lodgementSequenceNumber;

    public ?CarbonInterface $policyAssessmentEffectiveDate;

    public ?PricingDetails $pricingDetails;

    public ?YesNo $privateBanking;

    public ?YesNo $proPack;

    public ?string $quoteApprovalCode;

    /** @var \App\Nodifi\Lixi\Resources\Types\Signature[]|null */
    public ?array $signature;

    public ?YesNo $simpleRefinance;

    public ?YesNo $SMSFLoan;

    public ?YesNo $urgent;

    public ?string $urgentDetails;

    public ?string $x_MainContactPoint;

    public ?string $x_Solicitor;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'SMSFLoan' => YesNo::tryFrom(data_get($parameters, 'SMSFLoan')),
            'applicationType' => ApplicationType::tryFrom(data_get($parameters, 'applicationType')),
            'combinationLoan' => YesNo::tryFrom(data_get($parameters, 'combinationLoan')),
            'docType' => ApplicationDocType::tryFrom(data_get($parameters, 'docType')),
            'exitStrategySpecified' => YesNo::tryFrom(data_get($parameters, 'exitStrategySpecified')),
            'expectedSettlementDate' => $this->parseDate(data_get($parameters, 'expectedSettlementDate')),
            'fastRefinance' => YesNo::tryFrom(data_get($parameters, 'fastRefinance')),
            'hasSpecialCircumstances' => YesNo::tryFrom(data_get($parameters, 'hasSpecialCircumstances')),
            'isBridgingFinance' => YesNo::tryFrom(data_get($parameters, 'isBridgingFinance')),
            'linkedApplication' => YesNo::tryFrom(data_get($parameters, 'linkedApplication')),
            'linkedCommercialApplication' => YesNo::tryFrom(data_get($parameters, 'linkedCommercialApplication')),
            'policyAssessmentEffectiveDate' => $this->parseDate(data_get($parameters, 'policyAssessmentEffectiveDate')),
            'privateBanking' => YesNo::tryFrom(data_get($parameters, 'privateBanking')),
            'proPack' => YesNo::tryFrom(data_get($parameters, 'proPack')),
            'simpleRefinance' => YesNo::tryFrom(data_get($parameters, 'simpleRefinance')),
            'urgent' => YesNo::tryFrom(data_get($parameters, 'urgent')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_MainContactPoint',
            'x_Solicitor',
        ];
    }
}
