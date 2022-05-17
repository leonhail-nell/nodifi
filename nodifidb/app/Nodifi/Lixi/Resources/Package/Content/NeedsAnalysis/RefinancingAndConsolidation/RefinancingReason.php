<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RefinancingAndConsolidation;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RefinancingReason extends FlexibleDataTransferObject
{
    public ?YesNo $closeToEndOfCurrentLoanTerm;

    public ?YesNo $debtConsolidation;

    public ?YesNo $dissatisfactionWithCurrentLender;

    public ?YesNo $greaterFlexibility;

    public ?YesNo $increaseTotalLoanAmount;

    public ?YesNo $lowerInterestRate;

    public ?YesNo $other;

    public ?YesNo $reducedRepayments;

    public ?string $closeToEndOfCurrentLoanTermDetails;

    public ?string $debtConsolidationDetails;

    public ?string $dissatisfactionWithCurrentLenderDetails;

    public ?string $greaterFlexibilityDetails;

    public ?string $increaseTotalLoanAmountDetails;

    public ?string $lowerInterestRateDetails;

    public ?string $otherDetails;

    public ?string $reducedRepaymentsDetails;

    public function __construct(array $parameters = [])
    {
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
