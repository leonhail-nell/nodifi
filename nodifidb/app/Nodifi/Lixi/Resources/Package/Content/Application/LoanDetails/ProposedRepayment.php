<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\PaymentTiming;
use App\Nodifi\Lixi\Enum\ProposedRepaymentMethod;
use App\Nodifi\Lixi\Resources\FinancialAccount;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\StructuredPayments;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProposedRepayment extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $anniversaryDate;

    public ?string $description;

    public ?ProposedRepaymentMethod $method;

    public ?PaymentTiming $paymentTiming;

    public ?float $perDiemPaymentAmount;

    public ?DateTimeImmutable $perDiemPaymentDate;

    public ?float $perDiemPaymentGSTAmount;

    public ?float $perDiemPaymentStampDutyAmount;

    public ?Polar $regular;

    public ?FinancialAccount $fromAccount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\RegularyRepayment[]|null */
    public ?array $regularRepayment;

    public ?StructuredPayments $structuredPayments;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'anniversaryDate' => $this->parseDate(data_get($parameters, 'anniversaryDate')),
            'method' => ProposedRepaymentMethod::tryFrom(data_get($parameters, 'method')),
            'paymentTiming' => PaymentTiming::tryFrom(data_get($parameters, 'paymentTIming')),
            'perDiemPaymentDate' => $this->parseDate(data_get($parameters, 'perDiemPaymentDate')),
            'regular' => Polar::tryFrom(data_get($parameters, 'regular')),
        ]));
    }
}
