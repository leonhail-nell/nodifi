<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\DayOfWeek;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\LoanPaymentScheduleType;
use App\Nodifi\Lixi\Enum\Week;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class RegularRepayment extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    /** @var float|int|null */
    public $capitalisedInterestAmount;

    public ?string $dayOfMonth;

    public ?DayOfWeek $dayOfWeek;

    public ?YesNo $endOfPeriod;

    public ?CarbonInterface $firstRepaymentDate;

    public ?FrequencyFull $frequency;

    public ?int $frequencyInterval;

    /** @var float|int|null */
    public $GSTAmount;

    public ?YesNo $interestPayment;

    public ?CarbonInterface $lastRepaymentDate;

    public ?LoanPaymentScheduleType $loanPaymentScheduleType;

    /** @var float|int|null */
    public $minimumAmount;

    public ?YesNo $principalPayment;

    /** @var float|int|null */
    public $stampDutyAmount;

    public ?int $totalRepayments;

    public ?Week $week;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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
