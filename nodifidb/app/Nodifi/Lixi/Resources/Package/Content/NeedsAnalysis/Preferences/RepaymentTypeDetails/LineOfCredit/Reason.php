<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\LineOfCredit;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Reason extends FlexibleDataTransferObject
{
    public ?YesNo $allowsAccessToFundsAtAnyTime;

    public ?YesNo $anticipatedVariableCashFlows;

    public ?YesNo $assistsWithInvestmentPurchasesAndTaxPlanning;

    public ?YesNo $flexibilityToManageRepayments;

    public ?YesNo $noNeedToApplyForFurtherLendingInFuture;

    public ?YesNo $ongoingNeedForFunds;

    public ?YesNo $other;

    public ?string $description;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'allowsAccessToFundsAtAnyTime' => YesNo::tryFrom(data_get($parameters, 'allowsAccessToFundsAtAnyTime')),
            'anticipatedVariableCashFlows' => YesNo::tryFrom(data_get($parameters, 'anticipatedVariableCashFlows')),
            'assistsWithInvestmentPurchasesAndTaxPlanning' => YesNo::tryFrom(data_get($parameters, 'assistsWithInvestmentPurchasesAndTaxPlanning')),
            'flexibilityToManageRepayments' => YesNo::tryFrom(data_get($parameters, 'flexibilityToManageRepayments')),
            'noNeedToApplyForFurtherLendingInFuture' => YesNo::tryFrom(data_get($parameters, 'noNeedToApplyForFurtherLendingInFuture')),
            'ongoingNeedForFunds' => YesNo::tryFrom(data_get($parameters, 'ongoingNeedForFunds')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
        ]));
    }
}
