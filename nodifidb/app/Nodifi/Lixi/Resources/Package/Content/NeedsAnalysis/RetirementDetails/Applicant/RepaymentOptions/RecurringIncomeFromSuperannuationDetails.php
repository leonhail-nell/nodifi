<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RecurringIncomeFromSuperannuationDetails extends FlexibleDataTransferObject
{
    public ?YesNo $financialPlannerDocumentation;

    public ?YesNo $superStatementShowingProjectedRecurringIncome;

    public ?string $financialPlannerDocumentationDescription;

    public ?string $superStatementShowingProjectedRecurringIncomeDescription;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'financialPlannerDocumentation' => YesNo::tryFrom(data_get($parameters, 'financialPlannerDocumentation')),
            'superStatementShowingProjectedRecurringIncome' => YesNo::tryFrom(data_get($parameters, 'superStatementShowingProjectedRecurringIncome')),
        ]));
    }
}
