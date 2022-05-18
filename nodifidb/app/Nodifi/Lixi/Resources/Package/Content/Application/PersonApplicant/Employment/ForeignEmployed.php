<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\EmployerType;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Enum\ForeignEmployedBasis;
use App\Nodifi\Lixi\Enum\IncomeStatusOnOrBeforeSettlement;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\ForeignEmployed\Income;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\ForeignEmployed\RelatedEmployer;
use App\Nodifi\Lixi\Resources\Types\Duration;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ForeignEmployed extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Employer;

    /** @var float|int|null */
    public $averageHoursPerWeek;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $probationDateEnds;

    public ?DateTimeImmutable $probationDateStarts;

    public ?DateTimeImmutable $startDate;

    public ?Duration $duration;

    public ?EmployerType $employerType;

    public ?EmploymentStatus $status;

    public ?ForeignEmployedBasis $basis;

    public ?Income $income;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?RelatedEmployer $relatedEmployer;

    public ?YesNo $companyCar;

    public ?YesNo $onProbation;

    public ?string $GICSCode;

    public ?string $customIndustryCode;

    public ?string $customOccupationCode;

    public ?string $industry;

    public ?string $mainBusinessActivity;

    public ?string $occupation;

    public ?string $positionTitle;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'basis' => ForeignEmployedBasis::tryFrom(data_get($parameters, 'basis')),
            'companyCar' => YesNo::tryFrom(data_get($parameters, 'companyCar')),
            'employerType' => EmployerType::tryFrom(data_get($parameters, 'employerType')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'incomeStatusOnOrBeforeSettlement' => IncomeStatusOnOrBeforeSettlement::tryFrom(data_get($parameters, 'incomeStatusOnOrBeforeSettlement')),
            'onProbation' => YesNo::tryFrom(data_get($parameters, 'onProbation')),
            'probationDateEnds' => $this->parseDate(data_get($parameters, 'probationDateEnds')),
            'probationDateStarts' => $this->parseDate(data_get($parameters, 'probationDateStarts')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'status' => EmploymentStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }
}
