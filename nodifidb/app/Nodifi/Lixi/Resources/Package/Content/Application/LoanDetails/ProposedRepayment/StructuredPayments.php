<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class StructuredPayments extends FlexibleDataTransferObject
{
    public string $baseFrequency;

    /** @var \App\Nodifi\Lixi\Resources\Payment[] */
    public $payment;
}
