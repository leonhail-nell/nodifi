<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\InterestType;
use App\Nodifi\Lixi\Enum\PaymentType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Carbon\CarbonInterface;

class DistinctLoanPeriod extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?Duration $duration;

    public ?CarbonInterface $endDate;

    public ?InterestType $interestType;

    public ?PaymentType $paymentType;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term\DistinctLoanPeriod\Repayment[]|null */
    public ?array $repayment;

    public ?CarbonInterface $startDate;

    /** @var float|int|null */
    public $totalFeesAmount;

    /** @var float|int|null */
    public $totalInterestAmount;

    public ?int $totalRepayments;

    /** @var float|int|null */
    public $totalRepaymentsAmount;

    public ?string $x_RateComposition;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'interestType' => InterestType::tryFrom(data_get($parameters, 'interestType')),
            'paymentType' => PaymentType::tryFrom(data_get($parameters, 'paymentType')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_RateComposition',
        ];
    }
}
