<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\CoApplicantIncomeDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\LenderAcceptableAssetsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\RecurringIncomeFromSuperannuationDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\RefinanceDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\SaleOfAssetsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\SavingsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\SuperannuationLumpSumFollowingRetirementDetails;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RepaymentOptions extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $totalLiability;

    public ?CoApplicantIncomeDetails $coApplicantIncomeDetails;

    public ?DownsizingHomeDetails $downsizingHomeDetails;

    public ?LenderAcceptableAssetsDetails $lenderAcceptableAssetsDetails;

    public ?RecurringIncomeFromSuperannuationDetails $recurringIncomeFromSuperannuationDetails;

    public ?RefinanceDetails $refinanceDetails;

    public ?SaleOfAssetsDetails $saleOfAssetsDetails;

    public ?SavingsDetails $savingsDetails;

    public ?SuperannuationLumpSumFollowingRetirementDetails $superannuationLumpSumFollowingRetirementDetails;

    public ?YesNo $allRepaymentStrategiesConsidered;

    public ?YesNo $coApplicantIncome;

    public ?YesNo $downsizingHome;

    public ?YesNo $incomeFromOtherInvestments;

    public ?YesNo $lenderAcceptableAssets;

    public ?YesNo $other;

    public ?YesNo $recurringIncomeFromSuperannuation;

    public ?YesNo $refinance;

    public ?YesNo $repaymentOfLoanPriorToRetirement;

    public ?YesNo $saleOfAssets;

    public ?YesNo $savings;

    public ?YesNo $superannuationLumpSumFollowingRetirement;

    public ?YesNo $workPastStatutoryRetirementAge;

    public ?string $allRepaymentStrategiesConsideredDescription;

    public ?string $description;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'allRepaymentStrategiesConsidered' => YesNo::tryFrom(data_get($parameters, 'allRepaymentStrategiesConsidered')),
            'coApplicantIncome' => YesNo::tryFrom(data_get($parameters, 'coApplicantIncome')),
            'downsizingHome' => YesNo::tryFrom(data_get($parameters, 'downsizingHome')),
            'incomeFromOtherInvestments' => YesNo::tryFrom(data_get($parameters, 'incomeFromOtherInvestments')),
            'lenderAcceptableAssets' => YesNo::tryFrom(data_get($parameters, 'lenderAcceptableAssets')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
            'recurringIncomeFromSuperannuation' => YesNo::tryFrom(data_get($parameters, 'recurringIncomeFromSuperannuation')),
            'refinance' => YesNo::tryFrom(data_get($parameters, 'refinance')),
            'repaymentOfLoanPriorToRetirement' => YesNo::tryFrom(data_get($parameters, 'repaymentOfLoanPriorToRetirement')),
            'saleOfAssets' => YesNo::tryFrom(data_get($parameters, 'saleOfAssets')),
            'savings' => YesNo::tryFrom(data_get($parameters, 'savings')),
            'superannuationLumpSumFollowingRetirement' => YesNo::tryFrom(data_get($parameters, 'superannuationLumpSumFollowingRetirement')),
            'workPastStatutoryRetirementAge' => YesNo::tryFrom(data_get($parameters, 'workPastStatutoryRetirementAge')),
        ]));
    }
}
