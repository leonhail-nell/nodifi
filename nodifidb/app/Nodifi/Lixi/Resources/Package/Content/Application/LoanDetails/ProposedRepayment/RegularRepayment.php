<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\DayOfWeek;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\LoanPaymentScheduleType;
use App\Nodifi\Lixi\Enum\Week;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RegularRepayment extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $GSTAmount;

    /** @var float|int|null */
    public $amount;

    /** @var float|int|null */
    public $capitalisedInterestAmount;

    /** @var float|int|null */
    public $minimumAmount;

    /** @var float|int|null */
    public $stampDutyAmount;

    public ?DateTimeImmutable $firstRepaymentDate;

    public ?DateTimeImmutable $lastRepaymentDate;

    public ?DayOfWeek $dayOfWeek;

    public ?FrequencyFull $frequency;

    public ?LoanPaymentScheduleType $loanPaymentScheduleType;

    public ?Week $week;

    public ?YesNo $endOfPeriod;

    public ?YesNo $interestPayment;

    public ?YesNo $principalPayment;

    public ?int $frequencyInterval;

    public ?int $totalRepayments;

    public ?string $dayOfMonth;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dayOfWeek' => DayOfWeek::tryFrom(data_get($parameters, 'dayOfWeek')),
            'endOfPeriod' => YesNo::tryFrom(data_get($parameters, 'endOfPeriod')),
            'firstRepaymentDate' => $this->parseDate(data_get($parameters, 'firstRepaymentDate')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'interestPayment' => YesNo::tryFrom(data_get($parameters, 'interestPayment')),
            'lastRepaymentDate' => $this->parseDate(data_get($parameters, 'lastRepaymentDate')),
            'loanPaymentScheduleType' => LoanPaymentScheduleType::tryFrom(data_get($parameters, 'loanPaymentScheduleType')),
            'principalPayment' => YesNo::tryFrom(data_get($parameters, 'principalPayment')),
            'week' => Week::tryFrom(data_get($parameters, 'week')),
        ]));
    }
}
