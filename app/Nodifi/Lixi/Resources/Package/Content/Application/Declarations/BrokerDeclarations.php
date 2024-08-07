<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Declarations;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class BrokerDeclarations extends LixiDataTransferObject
{
    use ParsesDates;

    public ?YesNo $applicantIsTheSamePersonShownInThePhotograph;

    public ?YesNo $assetIncomeLiabilityAndExpenseObtained;

    public ?string $assetIncomeLiabilityAndExpenseObtainedDescription;

    public ?YesNo $awareThatWilfulBreachOfIdentificationIsPunishable;

    public ?YesNo $beenShareholderOrOfficerOfACompanyInDifficulties;

    public ?YesNo $canManageLoanRepayment;

    public ?YesNo $completedOriginalDocumentsAndSightedInThePresenceOfApplicant;

    public ?string $conflictsOfInterestDescription;

    public ?YesNo $creditGuideProvided;

    public ?CarbonInterface $dateAndTimeOfDeclaration;

    public ?YesNo $detailsOfConflictsOfInterestProvided;

    public ?YesNo $haveNoConcernsAboutApplicantIdentity;

    public ?YesNo $interestOnlyMeetsRequirements;

    public ?string $interestOnlyMeetsRequirementsDescription;

    public ?YesNo $interestOnlyRisksExplained;

    public ?string $interestOnlyRisksExplainedDescription;

    public ?YesNo $lenderInformedAboutAdditionalRequirementAndInformation;

    public ?YesNo $LMIApplicableAndExplainedToTheApplicant;

    public ?YesNo $productMeetsApplicantRequirements;

    public ?string $productMeetsApplicantRequirementsDescription;

    public ?YesNo $refinancingAndDebtConsolidationMeetsObjectives;

    public ?YesNo $submittedSimilarApplicationToOtherLenders;

    public ?YesNo $unsatisfiedJudgmentAgainstAnyApplicantOrCompany;

    public ?YesNo $verifyThatTheDataCapturedIsCorrect;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'LMIApplicableAndExplainedToTheApplicant' => YesNo::tryFrom(data_get($parameters, 'LMIApplicableAndExplainedToTheApplicant')),
            'applicantIsTheSamePersonShownInThePhotograph' => YesNo::tryFrom(data_get($parameters, 'applicantIsTheSamePersonShownInThePhotograph')),
            'assetIncomeLiabilityAndExpenseObtained' => YesNo::tryFrom(data_get($parameters, 'assetIncomeLiabilityAndExpenseObtained')),
            'awareThatWilfulBreachOfIdentificationIsPunishable' => YesNo::tryFrom(data_get($parameters, 'awareThatWilfulBreachOfIdentificationIsPunishable')),
            'beenShareholderOrOfficerOfACompanyInDifficulties' => YesNo::tryFrom(data_get($parameters, 'beenShareholderOrOfficerOfACompanyInDifficulties')),
            'canManageLoanRepayment' => YesNo::tryFrom(data_get($parameters, 'canManageLoanRepayment')),
            'completedOriginalDocumentsAndSightedInThePresenceOfApplicant' => YesNo::tryFrom(data_get($parameters, 'completedOriginalDocumentsAndSightedInThePresenceOfApplicant')),
            'creditGuideProvided' => YesNo::tryFrom(data_get($parameters, 'creditGuideProvided')),
            'dateAndTimeOfDeclaration' => $this->parseDate(data_get($parameters, 'dateAndTimeOfDeclaration')),
            'detailsOfConflictsOfInterestProvided' => YesNo::tryFrom(data_get($parameters, 'detailsOfConflictsOfInterestProvided')),
            'haveNoConcernsAboutApplicantIdentity' => YesNo::tryFrom(data_get($parameters, 'haveNoConcernsAboutApplicantIdentity')),
            'interestOnlyMeetsRequirements' => YesNo::tryFrom(data_get($parameters, 'interestOnlyMeetsRequirements')),
            'interestOnlyRisksExplained' => YesNo::tryFrom(data_get($parameters, 'interestOnlyRisksExplained')),
            'lenderInformedAboutAdditionalRequirementAndInformation' => YesNo::tryFrom(data_get($parameters, 'lenderInformedAboutAdditionalRequirementAndInformation')),
            'productMeetsApplicantRequirements' => YesNo::tryFrom(data_get($parameters, 'productMeetsApplicantRequirements')),
            'refinancingAndDebtConsolidationMeetsObjectives' => YesNo::tryFrom(data_get($parameters, 'refinancingAndDebtConsolidationMeetsObjectives')),
            'submittedSimilarApplicationToOtherLenders' => YesNo::tryFrom(data_get($parameters, 'submittedSimilarApplicationToOtherLenders')),
            'unsatisfiedJudgmentAgainstAnyApplicantOrCompany' => YesNo::tryFrom(data_get($parameters, 'unsatisfiedJudgmentAgainstAnyApplicantOrCompany')),
            'verifyThatTheDataCapturedIsCorrect' => YesNo::tryFrom(data_get($parameters, 'verifyThatTheDataCapturedIsCorrect')),
        ]));
    }
}
