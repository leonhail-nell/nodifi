<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AbsOccupationCode;
use App\Nodifi\Lixi\Enum\AnzscoOccupationCode;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Enum\IncomeDocumentationType;
use App\Nodifi\Lixi\Enum\IncomeStatusOnOrBeforeSettlement;
use App\Nodifi\Lixi\Enum\SelfEmployedBasis;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomePrevious;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomePrior;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeRecent;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncomeYearToDate;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\DeclaredIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\FinancialAnalysis;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Carbon\CarbonImmutable;

class SelfEmployed extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?AnzscoOccupationCode $ANZSCOOccupationCode;

    /** @var float|int|null */
    public $averageHoursPerWeek;

    public ?SelfEmployedBasis $basis;

    public ?Business $business;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome[]|null */
    public ?array $businessIncome;

    public ?BusinessIncomePrevious $businessIncomePrevious;

    public ?BusinessIncomePrior $businessIncomePrior;

    public ?BusinessIncomeRecent $businessIncomeRecent;

    public ?BusinessIncomeYearToDate $businessIncomeYearToDate;

    public ?DeclaredIncome $declaredIncome;

    public ?Duration $duration;

    public ?CarbonImmutable $endDate;

    public ?FinancialAnalysis $financialAnalysis;

    public ?IncomeDocumentationType $incomeDocumentationType;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?string $occupation;

    public ?AbsOccupationCode $occupationCode;

    public ?CarbonImmutable $startDate;

    public ?EmploymentStatus $status;

    public ?string $x_Accountant;

    public ?string $x_Employer;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ANZSCOOccupationCode' => AnzscoOccupationCode::tryFrom(data_get($parameters, 'ANZSCOOccupationCode')),
            'basis' => SelfEmployedBasis::tryFrom(data_get($parameters, 'basis')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'incomeDocumentationType' => IncomeDocumentationType::tryFrom(data_get($parameters, 'incomeDocumentationType')),
            'incomeStatusOnOrBeforeSettlement' => IncomeStatusOnOrBeforeSettlement::tryFrom(data_get($parameters, 'incomeStatusOnOrBeforeSettlement')),
            'occupationCode' => AbsOccupationCode::tryFrom(data_get($parameters, 'occupationCode')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'status' => EmploymentStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Accountant',
            'x_Employer',
        ];
    }
}
