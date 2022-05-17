<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\CoApplicantInterview;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\BenefitEnquiries;
use App\Nodifi\Lixi\Enum\CoApplicantBenefit;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Applicant extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Applicant;

    public ?BenefitEnquiries $benefitEnquiries;

    public ?CoApplicantBenefit $coApplicantBenefit;

    public ?YesNo $otherBenefits;

    public ?YesNo $proportionateInterestInAssets;

    public ?YesNo $repayDebtsOrOtherObligations;

    public ?YesNo $suspectDifficultyUnderstandingObligations;

    public ?YesNo $suspectExperiencingFinancialAbuse;

    public ?YesNo $suspectUnderPressure;

    public ?YesNo $suspectUnfairConduct;

    public ?YesNo $understandsCoApplicantObligations;

    public ?string $benefitEnquiriesDescription;

    public ?string $coApplicantReason;

    public ?string $name;

    public ?string $number;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'benefitEnquiries' => BenefitEnquiries::tryFrom(data_get($parameters, 'benefitEnquiries')),
            'coApplicantBenefit' => CoApplicantBenefit::tryFrom(data_get($parameters, 'coApplicantBenefit')),
            'otherBenefits' => YesNo::tryFrom(data_get($parameters, 'otherBenefits')),
            'proportionateInterestInAssets' => YesNo::tryFrom(data_get($parameters, 'proportionateInterestInAssets')),
            'repayDebtsOrOtherObligations' => YesNo::tryFrom(data_get($parameters, 'repayDebtsOrOtherObligations')),
            'suspectDifficultyUnderstandingObligations' => YesNo::tryFrom(data_get($parameters, 'suspectDifficultyUnderstandingObligations')),
            'suspectExperiencingFinancialAbuse' => YesNo::tryFrom(data_get($parameters, 'suspectExperiencingFinancialAbuse')),
            'suspectUnderPressure' => YesNo::tryFrom(data_get($parameters, 'suspectUnderPressure')),
            'suspectUnfairConduct' => YesNo::tryFrom(data_get($parameters, 'suspectUnfairConduct')),
            'understandsCoApplicantObligations' => YesNo::tryFrom(data_get($parameters, 'understandsCoApplicantObligations')),
        ]));
    }
}
