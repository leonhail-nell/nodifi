<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RefinancingAndConsolidation;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class RefinancingReason extends LixiDataTransferObject
{
    public ?YesNo $closeToEndOfCurrentLoanTerm;

    public ?string $closeToEndOfCurrentLoanTermDetails;

    public ?YesNo $debtConsolidation;

    public ?string $debtConsolidationDetails;

    public ?YesNo $dissatisfactionWithCurrentLender;

    public ?string $dissatisfactionWithCurrentLenderDetails;

    public ?YesNo $greaterFlexibility;

    public ?string $greaterFlexibilityDetails;

    public ?YesNo $increaseTotalLoanAmount;

    public ?string $increaseTotalLoanAmountDetails;

    public ?YesNo $lowerInterestRate;

    public ?string $lowerInterestRateDetails;

    public ?YesNo $other;

    public ?string $otherDetails;

    public ?YesNo $reducedRepayments;

    public ?string $reducedRepaymentsDetails;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'closeToEndOfCurrentLoanTerm' => YesNo::tryFrom(data_get($parameters, 'closeToEndOfCurrentLoanTerm')),
            'debtConsolidation' => YesNo::tryFrom(data_get($parameters, 'debtConsolidation')),
            'dissatisfactionWithCurrentLender' => YesNo::tryFrom(data_get($parameters, 'dissatisfactionWithCurrentLender')),
            'greaterFlexibility' => YesNo::tryFrom(data_get($parameters, 'greaterFlexibility')),
            'increaseTotalLoanAmount' => YesNo::tryFrom(data_get($parameters, 'increaseTotalLoanAmount')),
            'lowerInterestRate' => YesNo::tryFrom(data_get($parameters, 'lowerInterestRate')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
            'reducedRepayments' => YesNo::tryFrom(data_get($parameters, 'reducedRepayments')),
        ]));
    }
}
