<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\EmployerType;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Enum\ForeignEmployedBasis;
use App\Nodifi\Lixi\Enum\IncomeStatusOnOrBeforeSettlement;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\ForeignEmployed\Income;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\ForeignEmployed\RelatedEmployer;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Carbon\CarbonInterface;

class ForeignEmployed extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $averageHoursPerWeek;

    public ?ForeignEmployedBasis $basis;

    public ?YesNo $companyCar;

    public ?string $customIndustryCode;

    public ?string $customOccupationCode;

    public ?Duration $duration;

    public ?EmployerType $employerType;

    public ?CarbonInterface $endDate;

    public ?string $GICSCode;

    public ?Income $income;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?string $industry;

    public ?string $mainBusinessActivity;

    public ?string $occupation;

    public ?YesNo $onProbation;

    public ?string $positionTitle;

    public ?CarbonInterface $probationDateEnds;

    public ?CarbonInterface $probationDateStarts;

    public ?RelatedEmployer $relatedEmployer;

    public ?CarbonInterface $startDate;

    public ?EmploymentStatus $status;

    public ?string $x_Employer;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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

    public function references(): array
    {
        return [
            'x_Employer',
        ];
    }
}
