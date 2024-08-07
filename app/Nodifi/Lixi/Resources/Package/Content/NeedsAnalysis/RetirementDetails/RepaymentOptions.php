<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions\RecurringIncomeFromSuperannuationDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions\SaleOfAssetsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions\SavingsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions\SuperannuationLumpSumFollowingRetirementDetails;

class RepaymentOptions extends LixiDataTransferObject
{
    public ?YesNo $coApplicantIncome;

    public ?string $description;

    public ?YesNo $downsizingHome;

    public ?YesNo $incomeFromOtherInvestments;

    public ?YesNo $other;

    public ?YesNo $recurringIncomeFromSuperannuation;

    public ?RecurringIncomeFromSuperannuationDetails $recurringIncomeFromSuperannuationDetails;

    public ?YesNo $repaymentOfLoanPriorToRetirement;

    public ?YesNo $saleOfAssets;

    public ?SaleOfAssetsDetails $saleOfAssetsDetails;

    public ?YesNo $savings;

    public ?SavingsDetails $savingsDetails;

    public ?YesNo $superannuationLumpSumFollowingRetirement;

    public ?SuperannuationLumpSumFollowingRetirementDetails $superannuationLumpSumFollowingRetirementDetails;

    public ?YesNo $workPastStatutoryRetirementAge;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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
