<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\PaymentTiming;
use App\Nodifi\Lixi\Enum\ProposedRepaymentMethod;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\CreditCard;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\StructuredPayments;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProposedRepayment extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_Account;

    /** @var float|int|null */
    public $perDiemPaymentAmount;

    /** @var float|int|null */
    public $perDiemPaymentGSTAmount;

    /** @var float|int|null */
    public $perDiemPaymentStampDutyAmount;

    public ?CreditCard $creditCard;

    public ?DateTimeImmutable $anniversaryDate;

    public ?DateTimeImmutable $perDiemPaymentDate;

    public ?FinancialAccount $fromAccount;

    public ?PaymentTiming $paymentTiming;

    public ?ProposedRepaymentMethod $method;

    public ?StructuredPayments $structuredPayments;

    public ?YesNo $regular;

    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\Authoriser[]|null */
    public ?array $authoriser;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\RegularRepayment[]|null */
    public ?array $regularRepayment;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'anniversaryDate' => $this->parseDate(data_get($parameters, 'anniversaryDate')),
            'method' => ProposedRepaymentMethod::tryFrom(data_get($parameters, 'method')),
            'paymentTiming' => PaymentTiming::tryFrom(data_get($parameters, 'paymentTiming')),
            'perDiemPaymentDate' => $this->parseDate(data_get($parameters, 'perDiemPaymentDate')),
            'regular' => YesNo::tryFrom(data_get($parameters, 'regular')),
        ]));
    }
}
