<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\StructuredPayments;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProposedRepayment extends FlexibleDataTransferObject
{
    public ?string $method;

    public ?string $paymentTiming;

    public ?float $perDiemPaymentAmount;

    public ?string $perDiemPaymentDate;

    public ?float $perDiemPaymentGSTAmount;

    public ?string $regular;

    public ?StructuredPayments $structuredPayments;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\RegularyRepayment[]|null */
    public ?array $regularRepayment;
}
