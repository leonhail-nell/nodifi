<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\PaymentTiming;
use App\Nodifi\Lixi\Enum\ProposedRepaymentMethod;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\CreditCard;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\StructuredPayments;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use Carbon\CarbonInterface;

class ProposedRepayment extends LixiDataTransferObject
{
    use ParsesDates;

    public ?CarbonInterface $anniversaryDate;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\Authoriser[]|null */
    public ?array $authoriser;

    public ?CreditCard $creditCard;

    public ?string $description;

    public ?FinancialAccount $fromAccount;

    public ?ProposedRepaymentMethod $method;

    public ?PaymentTiming $paymentTiming;

    /** @var float|int|null */
    public $perDiemPaymentAmount;

    public ?CarbonInterface $perDiemPaymentDate;

    /** @var float|int|null */
    public $perDiemPaymentGSTAmount;

    /** @var float|int|null */
    public $perDiemPaymentStampDutyAmount;

    public ?YesNo $regular;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\RegularRepayment[]|null */
    public ?array $regularRepayment;

    public ?StructuredPayments $structuredPayments;

    public ?string $x_Account;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'anniversaryDate' => $this->parseDate(data_get($parameters, 'anniversaryDate')),
            'method' => ProposedRepaymentMethod::tryFrom(data_get($parameters, 'method')),
            'paymentTiming' => PaymentTiming::tryFrom(data_get($parameters, 'paymentTiming')),
            'perDiemPaymentDate' => $this->parseDate(data_get($parameters, 'perDiemPaymentDate')),
            'regular' => YesNo::tryFrom(data_get($parameters, 'regular')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Account',
        ];
    }
}
