<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\LineOfCredit;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class RepaymentPlan extends LixiDataTransferObject
{
    public ?YesNo $coApplicantIncome;

    public ?string $description;

    public ?YesNo $downsizing;

    public ?YesNo $incomeFromOtherInvestments;

    public ?YesNo $other;

    public ?YesNo $repaymentOfLoanPriorToEndOfTerm;

    public ?YesNo $saleOfAssets;

    public ?YesNo $savings;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'coApplicantIncome' => YesNo::tryFrom(data_get($parameters, 'coApplicantIncome')),
            'downsizing' => YesNo::tryFrom(data_get($parameters, 'downsizing')),
            'incomeFromOtherInvestments' => YesNo::tryFrom(data_get($parameters, 'incomeFromOtherInvestments')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
            'repaymentOfLoanPriorToEndOfTerm' => YesNo::tryFrom(data_get($parameters, 'repaymentOfLoanPriorToEndOfTerm')),
            'saleOfAssets' => YesNo::tryFrom(data_get($parameters, 'saleOfAssets')),
            'savings' => YesNo::tryFrom(data_get($parameters, 'savings')),
        ]));
    }
}
