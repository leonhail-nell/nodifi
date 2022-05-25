<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;

use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Enum\IncomeStatusOnOrBeforeSettlement;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed\Income;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Carbon\CarbonImmutable;

class NotEmployed extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?Duration $duration;

    public ?CarbonImmutable $endDate;

    public ?YesNo $homeDuties;

    public ?Income $income;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?YesNo $onBenefits;

    public ?YesNo $retired;

    public ?CarbonImmutable $startDate;

    public ?EmploymentStatus $status;

    public ?YesNo $student;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'homeDuties' => YesNo::tryFrom(data_get($parameters, 'homeDuties')),
            'incomeStatusOnOrBeforeSettlement' => IncomeStatusOnOrBeforeSettlement::tryFrom(data_get($parameters, 'incomeStatusOnOrBeforeSettlement')),
            'onBenefits' => YesNo::tryFrom(data_get($parameters, 'onBenefits')),
            'retired' => YesNo::tryFrom(data_get($parameters, 'retired')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'status' => EmploymentStatus::tryFrom(data_get($parameters, 'status')),
            'student' => YesNo::tryFrom(data_get($parameters, 'student')),
        ]));
    }

    public function toNodifi(): array
    {
        return array_merge([
            'start_date' => optional($this->startDate)->toDateString(),
            'end_date' => optional($this->endDate)->toDateString(),
            'income_situation' => optional($this->status)->toNodifi(),
            'income_period' => Frequency::monthly(),
        ], optional($this->income)->toNodifi() ?: []);
    }
}
