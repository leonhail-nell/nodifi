<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AbsOccupationCode;
use App\Nodifi\Lixi\Enum\AnzscoOccupationCode;
use App\Nodifi\Lixi\Enum\EmployerType;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Enum\IncomeStatusOnOrBeforeSettlement;
use App\Nodifi\Lixi\Enum\PaygBasis;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\Income;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\RelatedEmployer;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Carbon\CarbonImmutable;

class PAYG extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?AnzscoOccupationCode $ANZSCOOccupationCode;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\ATOIncomeStatement[]|null */
    public ?array $ATOIncomeStatement;

    public ?string $australianBIC;

    /** @var float|int|null */
    public $averageHoursPerWeek;

    public ?PaygBasis $basis;

    public ?YesNo $companyCar;

    public ?string $customIndustryCode;

    public ?Duration $duration;

    public ?EmployerType $employerType;

    public ?CarbonImmutable $endDate;

    public ?YesNo $FIFODIDO;

    public ?string $GICSCode;

    public ?Income $income;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?string $industry;

    public ?string $industryCode;

    public ?string $mainBusinessActivity;

    public ?string $occupation;

    public ?AbsOccupationCode $occupationCode;

    public ?YesNo $onProbation;

    public ?string $positionTitle;

    public ?CarbonImmutable $probationDateEnds;

    public ?CarbonImmutable $probationDateStarts;

    public ?RelatedEmployer $relatedEmployer;

    public ?CarbonImmutable $startDate;

    public ?EmploymentStatus $status;

    public ?string $x_Employer;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ANZSCOOccupationCode' => AnzscoOccupationCode::tryFrom(data_get($parameters, 'ANZSCOOccupationCode')),
            'FIFODIDO' => YesNo::tryFrom(data_get($parameters, 'FIFODIDO')),
            'basis' => PaygBasis::tryFrom(data_get($parameters, 'basis')),
            'companyCar' => YesNo::tryFrom(data_get($parameters, 'companyCar')),
            'employerType' => EmployerType::tryFrom(data_get($parameters, 'employerType')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'incomeStatusOnOrBeforeSettlement' => IncomeStatusOnOrBeforeSettlement::tryFrom(data_get($parameters, 'incomeStatusOnOrBeforeSettlement')),
            'occupationCode' => AbsOccupationCode::tryFrom(data_get($parameters, 'occupationCode')),
            'onProbation' => YesNo::tryFrom(data_get($parameters, 'onProbation')),
            'probationDateEnds' => $this->parseDate(data_get($parameters, 'probationDateEnds')),
            'probationDateStarts' => $this->parseDate(data_get($parameters, 'probationDateStarts')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'status' => EmploymentStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }

    public function toNodifi(): array
    {
        return collect([
            'references' => [
                'employer_id' => $this->x_Employer,
            ],
            'employment_job_status' => optional($this->basis)->toNodifi(),
            'income_situation' => optional($this->status)->toNodifi(),
            'job_title' => $this->positionTitle,
            'start_date' => optional($this->startDate)->toDateString(),
            'end_date' => optional($this->endDate)->toDateString(),
        ])
            ->merge(optional($this->income)->toNodifi() ?? [])
            ->toArray();
    }

    public function references(): array
    {
        return [
            'x_Employer',
        ];
    }
}
