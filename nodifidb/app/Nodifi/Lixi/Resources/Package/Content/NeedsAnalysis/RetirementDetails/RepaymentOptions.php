<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions\RecurringIncomeFromSuperannuationDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions\SaleOfAssetsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions\SavingsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions\SuperannuationLumpSumFollowingRetirementDetails;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RepaymentOptions extends FlexibleDataTransferObject
{
    public ?RecurringIncomeFromSuperannuationDetails $recurringIncomeFromSuperannuationDetails;

    public ?SaleOfAssetsDetails $saleOfAssetsDetails;

    public ?SavingsDetails $savingsDetails;

    public ?SuperannuationLumpSumFollowingRetirementDetails $superannuationLumpSumFollowingRetirementDetails;

    public ?YesNo $coApplicantIncome;

    public ?YesNo $downsizingHome;

    public ?YesNo $incomeFromOtherInvestments;

    public ?YesNo $other;

    public ?YesNo $recurringIncomeFromSuperannuation;

    public ?YesNo $repaymentOfLoanPriorToRetirement;

    public ?YesNo $saleOfAssets;

    public ?YesNo $savings;

    public ?YesNo $superannuationLumpSumFollowingRetirement;

    public ?YesNo $workPastStatutoryRetirementAge;

    public ?string $description;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'coApplicantIncome' => YesNo::tryFrom(data_get($parameters, 'coApplicantIncome')),
            'downsizingHome' => YesNo::tryFrom(data_get($parameters, 'downsizingHome')),
            'incomeFromOtherInvestments' => YesNo::tryFrom(data_get($parameters, 'incomeFromOtherInvestments')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
            'recurringIncomeFromSuperannuation' => YesNo::tryFrom(data_get($parameters, 'recurringIncomeFromSuperannuation')),
            'repaymentOfLoanPriorToRetirement' => YesNo::tryFrom(data_get($parameters, 'repaymentOfLoanPriorToRetirement')),
            'saleOfAssets' => YesNo::tryFrom(data_get($parameters, 'saleOfAssets')),
            'savings' => YesNo::tryFrom(data_get($parameters, 'savings')),
            'superannuationLumpSumFollowingRetirement' => YesNo::tryFrom(data_get($parameters, 'superannuationLumpSumFollowingRetirement')),
            'workPastStatutoryRetirementAge' => YesNo::tryFrom(data_get($parameters, 'workPastStatutoryRetirementAge')),
        ]));
    }
}
