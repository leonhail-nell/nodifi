<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\PrimaryPurposeLoanPurpose;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\BenefitToApplicants;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\ClientMandateDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\CoApplicantInterview;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\FutureCircumstances;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Interview;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RefinancingAndConsolidation;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails;
use App\Nodifi\Lixi\Resources\Types\Duration;

class NeedsAnalysis extends LixiDataTransferObject
{
    use UniquelyIdentified;

    public ?BenefitToApplicants $benefitToApplicants;

    public ?YesNo $clientMandate;

    public ?ClientMandateDetails $clientMandateDetails;

    public ?CoApplicantInterview $coApplicantInterview;

    public ?FutureCircumstances $futureCircumstances;

    public ?Interview $interview;

    /** @var float|int|null */
    public $loanAmountSought;

    public ?Duration $loanTermSought;

    public ?string $loanTermSoughtDescription;

    public ?Preferences $preferences;

    public ?PrimaryPurposeLoanPurpose $primaryApplicationPurpose;

    public ?string $productSelection;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\PurposeOfApplication[]|null */
    public ?array $purposeOfApplication;

    public ?string $purposeSummary;

    public ?RefinancingAndConsolidation $refinancingAndConsolidation;

    public ?RetirementDetails $retirementDetails;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'clientMandate' => YesNo::tryFrom(data_get($parameters, 'clientMandate')),
            'primaryApplicationPurpose' => PrimaryPurposeLoanPurpose::tryFrom(data_get($parameters, 'primaryApplicationPurpose')),
        ]));
    }
}
