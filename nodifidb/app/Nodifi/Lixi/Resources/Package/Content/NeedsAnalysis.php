<?php

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\PrimaryPurposeLoanPurpose;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\BenefitToApplicants;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\ClientMandateDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\CoApplicantInterview;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\FutureCircumstances;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Interview;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RefinancingAndConsolidation;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NeedsAnalysis extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    /** @var float|int|null */
    public $loanAmountSought;

    public ?BenefitToApplicants $benefitToApplicants;

    public ?ClientMandateDetails $clientMandateDetails;

    public ?CoApplicantInterview $coApplicantInterview;

    public ?Duration $loanTermSought;

    public ?FutureCircumstances $futureCircumstances;

    public ?Interview $interview;

    public ?Preferences $preferences;

    public ?PrimaryPurposeLoanPurpose $primaryApplicationPurpose;

    public ?RefinancingAndConsolidation $refinancingAndConsolidation;

    public ?RetirementDetails $retirementDetails;

    public ?YesNo $clientMandate;

    public ?string $loanTermSoughtDescription;

    public ?string $productSelection;

    public ?string $purposeSummary;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\PurposeOfApplication[]|null */
    public ?array $purposeOfApplication;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'clientMandate' => YesNo::tryFrom(data_get($parameters, 'clientMandate')),
            'primaryApplicationPurpose' => PrimaryPurposeLoanPurpose::tryFrom(data_get($parameters, 'primaryApplicationPurpose')),
        ]));
    }
}
