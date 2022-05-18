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
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\Income;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\RelatedEmployer;
use App\Nodifi\Lixi\Resources\Types\Duration;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PAYG extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Employer;

    /** @var float|int|null */
    public $averageHoursPerWeek;

    public ?AbsOccupationCode $occupationCode;

    public ?AnzscoOccupationCode $ANZSCOOccupationCode;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $probationDateEnds;

    public ?DateTimeImmutable $probationDateStarts;

    public ?DateTimeImmutable $startDate;

    public ?Duration $duration;

    public ?EmployerType $employerType;

    public ?EmploymentStatus $status;

    public ?Income $income;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?PaygBasis $basis;

    public ?RelatedEmployer $relatedEmployer;

    public ?YesNo $FIFODIDO;

    public ?YesNo $companyCar;

    public ?YesNo $onProbation;

    public ?string $GICSCode;

    public ?string $australianBIC;

    public ?string $customIndustryCode;

    public ?string $industry;

    public ?string $industryCode;

    public ?string $mainBusinessActivity;

    public ?string $occupation;

    public ?string $positionTitle;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\ATOIncomeStatement[]|null */
    public ?array $ATOIncomeStatement;

    public function __construct(array $parameters = [])
    {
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
}
