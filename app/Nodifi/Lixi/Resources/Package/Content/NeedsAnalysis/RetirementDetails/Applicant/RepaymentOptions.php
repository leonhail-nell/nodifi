<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\CoApplicantIncomeDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\IncomeFromOtherInvestmentsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\LenderAcceptableAssetsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\RecurringIncomeFromSuperannuationDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\RefinanceDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\SaleOfAssetsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\SavingsDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\SuperannuationLumpSumFollowingRetirementDetails;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\WorkPastStatutoryRetirementAgeDetails;

class RepaymentOptions extends LixiDataTransferObject
{
    public ?YesNo $allRepaymentStrategiesConsidered;

    public ?string $allRepaymentStrategiesConsideredDescription;

    public ?YesNo $coApplicantIncome;

    public ?CoApplicantIncomeDetails $coApplicantIncomeDetails;

    public ?string $description;

    public ?YesNo $downsizingHome;

    public ?DownsizingHomeDetails $downsizingHomeDetails;

    public ?YesNo $incomeFromOtherInvestments;

    public ?IncomeFromOtherInvestmentsDetails $incomeFromOtherInvestmentsDetails;

    public ?YesNo $lenderAcceptableAssets;

    public ?LenderAcceptableAssetsDetails $lenderAcceptableAssetsDetails;

    public ?YesNo $other;

    public ?YesNo $recurringIncomeFromSuperannuation;

    public ?RecurringIncomeFromSuperannuationDetails $recurringIncomeFromSuperannuationDetails;

    public ?YesNo $refinance;

    public ?RefinanceDetails $refinanceDetails;

    public ?YesNo $repaymentOfLoanPriorToRetirement;

    public ?YesNo $saleOfAssets;

    public ?SaleOfAssetsDetails $saleOfAssetsDetails;

    public ?YesNo $savings;

    public ?SavingsDetails $savingsDetails;

    public ?YesNo $superannuationLumpSumFollowingRetirement;

    public ?SuperannuationLumpSumFollowingRetirementDetails $superannuationLumpSumFollowingRetirementDetails;

    /** @var float|int|null */
    public $totalLiability;

    public ?YesNo $workPastStatutoryRetirementAge;

    public ?WorkPastStatutoryRetirementAgeDetails $workPastStatutoryRetirementAgeDetails;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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
