<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\RepaymentFrequency;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\BalanceSheetAnalysis;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\NetDisposableIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\NetSurplusIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\ProfitAndLossAnalysis;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalAdditionalLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalAssessedCommitments;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalBasicLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalBorrowingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalGrossCasualIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalGrossIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalGrossOtherIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalNetIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalSystemCalculatedExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalSystemCalculatedLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalUserStatedLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\VerifiedNetDisposableIncome;

class ServiceabilityResults extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\Applicant[]|null */
    public ?array $applicant;

    public ?BalanceSheetAnalysis $balanceSheetAnalysis;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\CashFlow[]|null */
    public ?array $cashFlow;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\CategorisedAssessedCommitments[]|null */
    public ?array $categorisedAssessedCommitments;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\CategorisedLiabilities[]|null */
    public ?array $categorisedLiabilities;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\CompanyFinancials[]|null */
    public ?array $companyFinancials;

    /** @var float|int|null */
    public $DSR;

    /** @var float|int|null */
    public $DSRActualRate;

    /** @var float|int|null */
    public $DTI;

    /** @var float|int|null */
    public $equity;

    public ?string $groupIdentifier;

    public ?string $groupName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\HouseholdResults[]|null */
    public ?array $householdResults;

    /** @var float|int|null */
    public $ICRGrossIncome;

    /** @var float|int|null */
    public $ICRPassingIncome;

    /** @var float|int|null */
    public $incomeWALE;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\LoanDetail[]|null */
    public ?array $loanDetail;

    /** @var float|int|null */
    public $loanTermToWALE;

    /** @var float|int|null */
    public $LTI;

    /** @var float|int|null */
    public $LVR;

    /** @var float|int|null */
    public $maximumLoanAmount;

    /** @var float|int|null */
    public $maximumRepaymentAmount;

    public ?RepaymentFrequency $maximumRepaymentFrequency;

    /** @var float|int|null */
    public $MRIM;

    /** @var float|int|null */
    public $NDIRatio;

    public ?NetDisposableIncome $netDisposableIncome;

    /** @var float|int|null */
    public $netLettableAreaWALE;

    public ?NetSurplusIncome $netSurplusIncome;

    /** @var float|int|null */
    public $NSR;

    /** @var float|int|null */
    public $passingYield;

    public ?ProfitAndLossAnalysis $profitAndLossAnalysis;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\RealEstateAsset[]|null */
    public ?array $realEstateAsset;

    /** @var float|int|null */
    public $returnOnAssets;

    /** @var float|int|null */
    public $returnOnEquity;

    public ?YesNo $serviceable;

    public ?YesNo $serviceableActualRate;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\SMSFProfitAndLossAnalysis[]|null */
    public ?array $SMSFProfitAndLossAnalysis;

    public ?TotalAdditionalLivingExpenses $totalAdditionalLivingExpenses;

    public ?TotalAssessedCommitments $totalAssessedCommitments;

    public ?TotalBasicLivingExpenses $totalBasicLivingExpenses;

    public ?TotalBorrowingExpenses $totalBorrowingExpenses;

    public ?TotalGrossCasualIncome $totalGrossCasualIncome;

    public ?TotalGrossIncome $totalGrossIncome;

    public ?TotalGrossOtherIncome $totalGrossOtherIncome;

    public ?TotalNetIncome $totalNetIncome;

    public ?TotalSystemCalculatedExpenses $totalSystemCalculatedExpenses;

    public ?TotalSystemCalculatedLivingExpenses $totalSystemCalculatedLivingExpenses;

    public ?TotalUserStatedLivingExpenses $totalUserStatedLivingExpenses;

    public ?VerifiedNetDisposableIncome $verifiedNetDisposableIncome;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'maximumRepaymentFrequency' => RepaymentFrequency::tryFrom(data_get($parameters, 'maximumRepaymentFrequency')),
            'serviceable' => YesNo::tryFrom(data_get($parameters, 'serviceable')),
            'serviceableActualRate' => YesNo::tryFrom(data_get($parameters, 'serviceableActualRate')),
        ]));
    }
}
