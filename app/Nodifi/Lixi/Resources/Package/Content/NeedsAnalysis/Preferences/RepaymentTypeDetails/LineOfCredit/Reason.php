<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\LineOfCredit;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Reason extends LixiDataTransferObject
{
    public ?YesNo $allowsAccessToFundsAtAnyTime;

    public ?YesNo $anticipatedVariableCashFlows;

    public ?YesNo $assistsWithInvestmentPurchasesAndTaxPlanning;

    public ?string $description;

    public ?YesNo $flexibilityToManageRepayments;

    public ?YesNo $noNeedToApplyForFurtherLendingInFuture;

    public ?YesNo $ongoingNeedForFunds;

    public ?YesNo $other;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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
