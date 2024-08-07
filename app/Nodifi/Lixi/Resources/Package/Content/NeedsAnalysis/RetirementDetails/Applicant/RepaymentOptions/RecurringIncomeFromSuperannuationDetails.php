<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class RecurringIncomeFromSuperannuationDetails extends LixiDataTransferObject
{
    public ?YesNo $financialPlannerDocumentation;

    public ?string $financialPlannerDocumentationDescription;

    public ?YesNo $superStatementShowingProjectedRecurringIncome;

    public ?string $superStatementShowingProjectedRecurringIncomeDescription;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'financialPlannerDocumentation' => YesNo::tryFrom(data_get($parameters, 'financialPlannerDocumentation')),
            'superStatementShowingProjectedRecurringIncome' => YesNo::tryFrom(data_get($parameters, 'superStatementShowingProjectedRecurringIncome')),
        ]));
    }
}
