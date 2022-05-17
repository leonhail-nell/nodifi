<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SuperannuationLumpSumFollowingRetirementDetails extends FlexibleDataTransferObject
{
    public ?YesNo $financialPlannerDocumentation;

    public ?YesNo $superStatementShowingProjectedSuperannuationAmount;

    public ?string $financialPlannerDocumentationDescription;

    public ?string $superStatementShowingProjectedSuperannuationAmountDescription;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'financialPlannerDocumentation' => YesNo::tryFrom(data_get($parameters, 'financialPlannerDocumentation')),
            'superStatementShowingProjectedSuperannuationAmount' => YesNo::tryFrom(data_get($parameters, 'superStatementShowingProjectedSuperannuationAmount')),
        ]));
    }
}
